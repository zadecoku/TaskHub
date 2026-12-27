<?php

require __DIR__ . '/../src/bootstrap.php';

[$scope, $scopeParams] = taskScope();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    requirePost();

    $id = taskId($_POST['id'] ?? null);

    [$title, $priority] = taskInput();

    $stmt = $pdo->prepare(
        "UPDATE tasks SET title = ?, priority = ? WHERE id = ? AND $scope"
    );

    $stmt->execute([$title, $priority, $id, ...$scopeParams]);

    redirectHome();
}

$id = taskId($_GET['id'] ?? null);

$stmt = $pdo->prepare(
    "SELECT * FROM tasks WHERE id = ? AND $scope"
);

$stmt->execute([$id, ...$scopeParams]);

$task = $stmt->fetch();

if (!$task) {
    http_response_code(404);
    exit('Task not found.');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Task | TaskHub</title>

    <link rel="icon" href="favicon.ico" sizes="32x32">
    <link rel="icon" href="favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<main class="container">

    <!-- Header -->

    <header>

        <p class="brand">TASKHUB</p>

        <h1>Edit Task</h1>

        <p class="muted">
            Update your task details.
        </p>

        <a href="index.php">← Back to Tasks</a>

    </header>

    <!-- Edit Form -->

    <section class="panel">

        <h2>Task Details</h2>

        <form action="edit.php" method="post" class="task-form">

            <input type="hidden" name="csrf"
                   value="<?= e($_SESSION['csrf']) ?>">

            <input type="hidden" name="id"
                   value="<?= (int) $task['id'] ?>">

            <input type="text" name="title"
                   aria-label="Task title"
                   value="<?= e($task['title']) ?>"
                   required maxlength="120">

            <select name="priority" aria-label="Priority">

                <?php foreach (['low', 'medium', 'high'] as $p): ?>

                    <option value="<?= e($p) ?>"
                        <?= $task['priority'] === $p ? 'selected' : '' ?>>

                        <?= e(ucfirst($p)) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">Save Changes</button>

            <a href="index.php" class="secondary">
                Cancel
            </a>

        </form>

    </section>

</main>

</body>

</html>