<?php
require_once __DIR__ . '/../../models/TaskHistory.php';

$historyModel = new TaskHistory();
$history = $historyModel->getByTask($task['id']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la tâche - Flight MVC</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="container">

    <header class="page-header">
        <h1>Détails de la tâche</h1>
        <a href="/mvc/Flight-MVC/public/tasks">Retour aux tâches</a>
    </header>

    <section class="task-card">

        <h2><?= htmlspecialchars($task['titre']) ?></h2>

        <p>
            <?= nl2br(htmlspecialchars($task['description'] ?? 'Aucune description')) ?>
        </p>

        <p>
            <strong>Priorité :</strong>
            <?= htmlspecialchars($task['priorite']) ?>
        </p>

        <p>
            <strong>Statut :</strong>
            <?= htmlspecialchars($task['statut']) ?>
        </p>

        <p>
            <strong>Date limite :</strong>
            <?= htmlspecialchars($task['date_limite'] ?? 'Non définie') ?>
        </p>

        <p>
            <strong>Créée le :</strong>
            <?= htmlspecialchars($task['created_at']) ?>
        </p>

        <a href="/mvc/Flight-MVC/public/tasks/edit?id=<?= (int) $task['id'] ?>"
           class="btn-primary">
            Modifier
        </a>

    </section>

    <section class="history-section">

        <h2>Historique de la tâche</h2>

        <?php if (empty($history)): ?>

            <p>Aucune action enregistrée.</p>

        <?php else: ?>

            <?php foreach ($history as $item): ?>

                <div class="history-item">
                    <p><?= htmlspecialchars($item['action']) ?></p>
                    <small><?= htmlspecialchars($item['date_action']) ?></small>
                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

</div>

</body>
</html>