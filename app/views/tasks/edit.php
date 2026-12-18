<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une tâche - Flight MVC</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="container">

    <header class="page-header">
        <h1>Modifier une tâche</h1>
        <a href="/mvc/Flight-MVC/public/tasks">Retour aux tâches</a>
    </header>

    <?php if (!empty($error)): ?>
        <div class="alert error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form action="/mvc/Flight-MVC/public/tasks/update"
          method="POST"
          class="form-card">

        <?= Auth::csrfField() ?>

        <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">

        <div class="form-group">
            <label for="titre">Titre *</label>
            <input type="text" id="titre" name="titre"
                   maxlength="255" required
                   value="<?= htmlspecialchars($task['titre'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"
                      rows="4"><?= htmlspecialchars($task['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-group">
            <label for="priorite">Priorité</label>
            <select name="priorite" id="priorite">
                <option value="basse" <?= $task['priorite'] === 'basse' ? 'selected' : '' ?>>Basse</option>
                <option value="moyenne" <?= $task['priorite'] === 'moyenne' ? 'selected' : '' ?>>Moyenne</option>
                <option value="haute" <?= $task['priorite'] === 'haute' ? 'selected' : '' ?>>Haute</option>
            </select>
        </div>

        <div class="form-group">
            <label for="statut">Statut</label>
            <select name="statut" id="statut">
                <option value="en attente" <?= $task['statut'] === 'en attente' ? 'selected' : '' ?>>En attente</option>
                <option value="en cours" <?= $task['statut'] === 'en cours' ? 'selected' : '' ?>>En cours</option>
                <option value="terminée" <?= $task['statut'] === 'terminée' ? 'selected' : '' ?>>Terminée</option>
            </select>
        </div>

        <div class="form-group">
            <label for="date_limite">Date limite</label>
            <input type="date" id="date_limite" name="date_limite"
                   value="<?= htmlspecialchars($task['date_limite'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label for="category_id">Catégorie</label>
            <select name="category_id" id="category_id">
                <option value="">Sans catégorie</option>

                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>"
                        <?= (int) $task['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn-primary">
            Enregistrer les modifications
        </button>

    </form>

</div>

<script src="/mvc/Flight-MVC/public/js/forms.js"></script>
</body>
</html>
