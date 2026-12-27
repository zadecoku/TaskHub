<?php

require __DIR__ . '/../src/bootstrap.php';

// Filter tasks

$status = $_GET['status'] ?? 'all';

if (!in_array($status, ['all', 'active', 'completed'], true)) {
    $status = 'all';
}

$filterSql = match ($status) {
    'active' => 'AND completed = FALSE',
    'completed' => 'AND completed = TRUE',
    default => '',
};

// Get tasks

[$scope, $scopeParams] = taskScope();

$stmt = $pdo->prepare(
    "SELECT id, title, priority,
        CASE WHEN completed THEN 1 ELSE 0 END AS is_completed
     FROM tasks WHERE $scope $filterSql ORDER BY id DESC"
);

$stmt->execute($scopeParams);

$tasks = $stmt->fetchAll();

// Get statistics

$stmt = $pdo->prepare(
    "SELECT COUNT(*) AS total,
        COUNT(*) FILTER (WHERE completed = FALSE) AS active,
        COUNT(*) FILTER (WHERE completed = TRUE) AS completed
     FROM tasks WHERE $scope"
);

$stmt->execute($scopeParams);

$stats = $stmt->fetch();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>TaskHub | My Tasks</title>

    <link rel="icon" href="favicon.ico" sizes="32x32">
    <link rel="icon" href="favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<main class="container">

    <!-- Header -->

    <header>
        <p class="brand">TASKHUB</p>

        <h1>My Tasks</h1>

        <p class="muted">
            Organise your day, one task at a time.
        </p>

        <?php if (isProduction()): ?>

            <p class="muted">
                Public demo: only you can see your tasks. They are deleted
                24 hours after your first visit. Please don't enter
                personal information.
            </p>

        <?php endif; ?>
    </header>


    <!-- Statistics -->

    <section class="stats">

        <article class="stat">
            <span>Total Tasks</span>
            <strong><?= (int) $stats['total'] ?></strong>
        </article>

        <article class="stat">
            <span>Active Tasks</span>
            <strong><?= (int) $stats['active'] ?></strong>
        </article>

        <article class="stat">
            <span>Completed Tasks</span>
            <strong><?= (int) $stats['completed'] ?></strong>
        </article>

    </section>


    <!-- Add Task -->

    <section class="panel">

        <h2>Add a Task</h2>

        <form action="add.php" method="post" class="task-form">

            <input type="hidden" name="csrf"
                   value="<?= e($_SESSION['csrf']) ?>">

            <input type="text" name="title"
                   aria-label="Task title"
                   placeholder="What do you need to do?"
                   required maxlength="120">

            <select name="priority" aria-label="Priority">
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
            </select>

            <button type="submit">Add Task</button>

        </form>

    </section>


    <!-- Task List -->

    <section class="panel">

        <div class="list-header">

            <h2>My Tasks</h2>

            <nav class="filters">

                <?php foreach (['all', 'active', 'completed'] as $filter): ?>

                    <a href="?status=<?= e($filter) ?>"
                       class="<?= $status === $filter ? 'selected' : '' ?>">

                        <?= e(ucfirst($filter)) ?>

                    </a>

                <?php endforeach; ?>

            </nav>

        </div>


        <?php if (!$tasks): ?>

            <p class="muted">No tasks to display.</p>

        <?php endif; ?>


        <?php foreach ($tasks as $task): ?>

            <?php $done = (int) $task['is_completed'] === 1; ?>

            <article class="task <?= $done ? 'done' : '' ?>">

                <div class="task-info">

                    <strong class="task-title">
                        <?= e($task['title']) ?>
                    </strong>

                    <span class="badge <?= e($task['priority']) ?>">
                        <?= e(ucfirst($task['priority'])) ?>
                    </span>

                    <small>
                        <?= $done ? 'Completed' : 'Active' ?>
                    </small>

                </div>


                <div class="actions">

                    <!-- Complete Task -->

                    <form action="complete.php" method="post">

                        <input type="hidden" name="csrf"
                               value="<?= e($_SESSION['csrf']) ?>">

                        <input type="hidden" name="id"
                               value="<?= (int) $task['id'] ?>">

                        <button class="secondary" type="submit">
                            <?= $done ? 'Reopen' : 'Complete' ?>
                        </button>

                    </form>


                    <!-- Edit Task -->

                    <a class="secondary"
                       href="edit.php?id=<?= (int) $task['id'] ?>">
                        Edit
                    </a>


                    <!-- Delete Task -->

                    <form action="delete.php" method="post"
                          onsubmit="return confirm('Delete this task?')">

                        <input type="hidden" name="csrf"
                               value="<?= e($_SESSION['csrf']) ?>">

                        <input type="hidden" name="id"
                               value="<?= (int) $task['id'] ?>">

                        <button class="danger" type="submit">
                            Delete
                        </button>

                    </form>

                </div>

            </article>

        <?php endforeach; ?>

    </section>

</main>

</body>
</html>