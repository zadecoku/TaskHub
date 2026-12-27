<?php

require __DIR__ . '/../src/bootstrap.php';

requirePost();

[$title, $priority] = taskInput();

$stmt = $pdo->prepare(
    'INSERT INTO tasks (title, priority) VALUES (?, ?)'
);

$stmt->execute([$title, $priority]);

redirectHome();