<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes tâches - Flight MVC</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="container">

    <header class="page-header">
        <h1>Mes tâches</h1>
        <p>Bienvenue, <?= htmlspecialchars($_SESSION['user_name']) ?> !</p>

        <nav>
            <a href="/mvc/Flight-MVC/public/">Tableau de bord</a>
            <a href="/mvc/Flight-MVC/public/profile">Mon profil</a>
            <a href="/mvc/Flight-MVC/public/logout">Déconnexion</a>
        </nav>
    </header>

    <div class="page-actions">
        <a href="/mvc/Flight-MVC/public/tasks/create" class="btn-primary">
            + Ajouter une tâche
        </a>
    </div>

    <section class="tasks-section">

        <h2>Liste de mes tâches</h2>

        <?php if (empty($tasks)): ?>

            <p class="empty-message">
                Aucune tâche pour le moment. Ajoutez votre première tâche !
            </p>

        <?php else: ?>

            <div class="tasks-list">

                <?php foreach ($tasks as $task): ?>

                    <article class="task-card">

                        <div class="task-info">

                            <h3>
                                <?= htmlspecialchars($task['titre']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($task['description'] ?? '') ?>
                            </p>

                            <span class="badge">
                                Priorité : <?= htmlspecialchars($task['priorite']) ?>
                            </span>

                            <span class="badge">
                                Statut : <?= htmlspecialchars($task['statut']) ?>
                            </span>

                            <?php if (!empty($task['date_limite'])): ?>
                                <p>
                                    Échéance :
                                    <?= htmlspecialchars($task['date_limite']) ?>
                                </p>
                            <?php endif; ?>

                        </div>

                        <div class="task-actions">

                            <a href="/mvc/Flight-MVC/public/tasks/edit?id=<?= $task['id'] ?>">
                                Modifier
                            </a>

                            <form action="/mvc/Flight-MVC/public/tasks/delete"
                                  method="POST"
                                  onsubmit="return confirm('Mettre cette tâche à la corbeille ?');">

                                <input type="hidden" name="id"
                                       value="<?= $task['id'] ?>">

                                <button type="submit" class="btn-danger">
                                    Supprimer
                                </button>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

   <a href="/mvc/Flight-MVC/public/tasks/trash">Corbeille</a>

</div>

<script src="/mvc/Flight-MVC/public/js/forms.js"></script>
</body>
</html>