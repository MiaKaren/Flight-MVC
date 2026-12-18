<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Flight MVC</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="container">

    <h1>Bienvenue sur Flight MVC</h1>

    <p>Voici un aperçu de tes tâches.</p>

    <div class="dashboard-stats">

        <div class="stat-card">
            <h3>Total des tâches</h3>
            <p><?= $total ?></p>
        </div>

        <div class="stat-card">
            <h3>Tâches terminées</h3>
            <p><?= $completed ?></p>
        </div>

        <div class="stat-card">
            <h3>Tâches en attente</h3>
            <p><?= $pending ?></p>
        </div>

        <div class="stat-card">
            <h3>Tâches en cours</h3>
            <p><?= $inProgress ?></p>
        </div>

    </div>

    <div class="dashboard-links">
        <a href="/mvc/Flight-MVC/public/tasks">Mes tâches</a>
        <a href="/mvc/Flight-MVC/public/tasks/create">Ajouter une tâche</a>
        <a href="/mvc/Flight-MVC/public/tasks/trash">Corbeille</a>
        <a href="/mvc/Flight-MVC/public/profile">Mon profil</a>
<form action="/mvc/Flight-MVC/public/logout" method="POST" style="display: inline;">
    <?= Auth::csrfField() ?>
    <button type="submit" class="btn-logout">
        Déconnexion
    </button>
</form>    </div>

</div>

</body>
</html>