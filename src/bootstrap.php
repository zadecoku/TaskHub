<?php

declare(strict_types=1);

require __DIR__ . '/database.php';

ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'lifetime' => isProduction() ? DEMO_LIFETIME_SECONDS : 0,
    'path' => '/',
    'secure' => isProduction(),
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (isProduction()) {
    require __DIR__ . '/DemoSessionHandler.php';

    $demoSessions = new DemoSessionHandler($pdo);
    session_set_save_handler($demoSessions, true);
}

session_start();

if (!isset($_SESSION['csrf'])) {

    // New demo visitor: remove expired data, then check the overall limit

    if (isProduction()) {
        $demoSessions->gc(0);

        if ($demoSessions->isFull()) {
            session_abort();
            http_response_code(503);
            exit('The demo is busy. Please try again later.');
        }
    }

    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Save now, so the session exists before the page reaches the browser

session_write_close();

// SQL condition and parameters limiting queries to the visitor's own tasks

function taskScope(): array {
    return isProduction()
        ? ['session_id = ?', [DemoSessionHandler::key(session_id())]]
        : ['TRUE', []];
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirectHome(): never {
    header('Location: /', true, 303);
    exit;
}

function requirePost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed.');
    }

    $token = $_POST['csrf'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(403);
        exit('Invalid form token.');
    }
}

function taskId(mixed $value): int {
    $id = filter_var($value, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 2147483647],
    ]);

    if ($id === false) {
        http_response_code(400);
        exit('Invalid task ID.');
    }

    return $id;
}

function taskInput(): array {
    $raw = $_POST['title'] ?? '';
    $title = is_string($raw) ? trim($raw) : '';
    $priority = $_POST['priority'] ?? '';

    if (preg_match('/^.{1,120}$/u', $title) !== 1 ||
        !in_array($priority, ['low', 'medium', 'high'], true)) {
        http_response_code(400);
        exit('Enter a title (1-120 characters) and valid priority.');
    }

    return [$title, $priority];
}