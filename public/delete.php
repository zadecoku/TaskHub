<?php

require __DIR__ . '/../src/bootstrap.php';

requirePost();

$id = taskId($_POST['id'] ?? null);

$stmt = $pdo->prepare(
    'DELETE FROM tasks WHERE id = ?'
);

$stmt->execute([$id]);

redirectHome();