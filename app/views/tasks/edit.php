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
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="/mvc/Flight-MVC/public/tasks/update" method="POST"
          class="form-card">

        <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">

        <div class="form-group">
            <label for="titre">Titre *</label>
            <input type="text" id="titre" name="titre"
                   value="<?= htmlspecialchars($task['titre']) ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"
                      rows="4"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label for="priorite">Priorité</label>
            <select name="priorite" id="priorite">
                <option value="basse" <?= $task['priorite'] === 'basse' ? 'selected' : '' ?>>Basse</option>
                <option value="normale" <?= $task['priorite'] === 'normale' ? 'selected' : '' ?>>Normale</option>
                <option value="haute" <?= $task['priorite'] === 'haute' ? 'selected' : '' ?>>Haute</option>
            </select>
        </div>

        <div class="form-group">
            <label for="statut">Statut</label>
            <select name="statut" id="statut">
                <option value="en_attente" <?= $task['statut'] === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                <option value="en_cours" <?= $task['statut'] === 'en_cours' ? 'selected' : '' ?>>En cours</option>
                <option value="terminee" <?= $task['statut'] === 'terminee' ? 'selected' : '' ?>>Terminée</option>
            </select>
        </div>

        <div class="form-group">
            <label for="date_limite">Date limite</label>
            <input type="date" id="date_limite" name="date_limite"
                   value="<?= htmlspecialchars($task['date_limite'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="category_id">Catégorie</label>
            <select name="category_id" id="category_id">
                <option value="">Sans catégorie</option>

                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>"
                        <?= $task['category_id'] == $category['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['nom']) ?>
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