<?php

require __DIR__ . '/../src/bootstrap.php';

requirePost();

$id = taskId($_POST['id'] ?? null);

[$scope, $scopeParams] = taskScope();

$stmt = $pdo->prepare(
    "UPDATE tasks SET completed = NOT completed WHERE id = ? AND $scope"
);

$stmt->execute([$id, ...$scopeParams]);

redirectHome();