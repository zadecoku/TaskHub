<?php

declare(strict_types=1);

// Creates the demo tables in a dedicated database. Runs on every production
// start: it is idempotent, never drops anything, and refuses to touch a
// database that contains tables belonging to another application.

require __DIR__ . '/../src/config.php';

const CONNECT_ATTEMPTS = 10;

function fail(string $message): never {
    fwrite(STDERR, "Database initialization failed: $message\n");
    exit(1);
}

if (PHP_SAPI !== 'cli' || !isProduction()) {
    fail('run this from the command line with APP_ENV=production.');
}

for ($attempt = 1; ; $attempt++) {
    try {
        $pdo = connectDatabase();
        break;
    } catch (PDOException $e) {
        if ($attempt === CONNECT_ATTEMPTS) {
            fail($e->getMessage());
        }
        sleep(3);
    } catch (RuntimeException $e) {
        fail($e->getMessage());
    }
}

try {
    $pdo->beginTransaction();

    // Only one instance initializes at a time; released on commit/rollback.
    $pdo->query('SELECT pg_advisory_xact_lock(7239001)');

    $foreign = $pdo->query(
        "SELECT COUNT(*) FROM pg_tables
         WHERE schemaname NOT IN ('pg_catalog', 'information_schema')
           AND NOT (schemaname = 'public'
                    AND tablename IN ('tasks', 'demo_sessions'))"
    )->fetchColumn();

    if ((int) $foreign > 0) {
        fail('this database contains tables from another application. '
            . 'Use a new database dedicated to TaskHub.');
    }

    foreach (['schema.sql', 'schema.demo.sql'] as $file) {
        $pdo->exec(file_get_contents(__DIR__ . "/../$file"));
    }

    $pdo->commit();
} catch (PDOException $e) {
    fail($e->getMessage());
}

echo "Database ready.\n";
