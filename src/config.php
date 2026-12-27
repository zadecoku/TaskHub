<?php

declare(strict_types=1);

const DEMO_LIFETIME_SECONDS = 86400;
const DEMO_MAX_TASKS = 20;
const DEMO_MAX_SESSIONS = 5000;

// Production is always the public demo: the app has no user accounts,
// so there is no safe way to run it publicly without visitor isolation.

function isProduction(): bool {
    return getenv('APP_ENV') === 'production';
}

// Reads DATABASE_URL (Render) or the separate DB_* variables (Compose).

function databaseSettings(): array {
    $url = getenv('DATABASE_URL') ?: '';

    if ($url === '') {
        return [
            'host' => getenv('DB_HOST') ?: '',
            'port' => (int) (getenv('DB_PORT') ?: 5432),
            'name' => getenv('DB_NAME') ?: '',
            'user' => getenv('DB_USER') ?: '',
            'password' => getenv('DB_PASSWORD') ?: '',
            'sslmode' => getenv('DB_SSLMODE') ?: 'prefer',
        ];
    }

    $parts = parse_url($url);

    if ($parts === false ||
        !in_array($parts['scheme'] ?? '', ['postgres', 'postgresql'], true) ||
        !isset($parts['host'], $parts['user'], $parts['path'])) {
        // Never include the URL itself: it contains the password.
        throw new RuntimeException('DATABASE_URL is not a valid PostgreSQL URL.');
    }

    parse_str($parts['query'] ?? '', $query);

    return [
        'host' => $parts['host'],
        'port' => $parts['port'] ?? 5432,
        'name' => rawurldecode(ltrim($parts['path'], '/')),
        'user' => rawurldecode($parts['user']),
        'password' => rawurldecode($parts['pass'] ?? ''),
        'sslmode' => $query['sslmode'] ?? (getenv('DB_SSLMODE') ?: 'prefer'),
    ];
}

function connectDatabase(): PDO {
    $db = databaseSettings();

    $dsn = "pgsql:host={$db['host']};port={$db['port']}"
        . ";dbname={$db['name']};sslmode={$db['sslmode']}";

    return new PDO($dsn, $db['user'], $db['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}
