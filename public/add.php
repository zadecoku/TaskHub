<?php

require __DIR__ . '/../src/bootstrap.php';

requirePost();

[$title, $priority] = taskInput();

if (isProduction()) {

    // Lock the visitor's session so parallel requests cannot pass the limit

    $session = DemoSessionHandler::key(session_id());

    $pdo->beginTransaction();

    $pdo->prepare('SELECT 1 FROM demo_sessions WHERE id = ? FOR UPDATE')
        ->execute([$session]);

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM tasks WHERE session_id = ?');
    $stmt->execute([$session]);

    if ((int) $stmt->fetchColumn() >= DEMO_MAX_TASKS) {
        http_response_code(409);
        exit('Demo limit reached (' . DEMO_MAX_TASKS . ' tasks). '
            . 'Go back and delete a task first.');
    }

    $stmt = $pdo->prepare(
        'INSERT INTO tasks (title, priority, session_id) VALUES (?, ?, ?)'
    );

    $stmt->execute([$title, $priority, $session]);

    $pdo->commit();

} else {

    $stmt = $pdo->prepare(
        'INSERT INTO tasks (title, priority) VALUES (?, ?)'
    );

    $stmt->execute([$title, $priority]);
}

redirectHome();