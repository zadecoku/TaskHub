<?php

require __DIR__ . '/../src/bootstrap.php';

requirePost();

$id = taskId($_POST['id'] ?? null);

$stmt = $pdo->prepare(
    'UPDATE tasks SET completed = NOT completed WHERE id = ?'
);

$stmt->execute([$id]);

redirectHome();