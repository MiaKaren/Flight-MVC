<?php
$pageTitle = "Corbeille";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="container">
    <h1>Corbeille</h1>

    <a href="/mvc/Flight-MVC/public/tasks">← Retour aux tâches</a>

    <?php if (empty($tasks)): ?>
        <p>La corbeille est vide.</p>
    <?php else: ?>

        <?php foreach ($tasks as $task): ?>
            <div class="task-card">
                <h3><?= htmlspecialchars($task['titre']) ?></h3>

                <p>
                    <?= htmlspecialchars($task['description'] ?? '') ?>
                </p>

                <p>
                    Supprimée le :
                    <?= htmlspecialchars($task['deleted_at']) ?>
                </p>
            </div>
        <?php endforeach; ?>

    <?php endif; ?>
</div>

</body>
</html>