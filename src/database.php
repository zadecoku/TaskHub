<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

try {
    $pdo = connectDatabase();
} catch (PDOException | RuntimeException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Database connection failed.');
}
