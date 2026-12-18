<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $client ? 'Modifier' : 'Ajouter' ?> un client</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="container">

    <h1><?= $client ? 'Modifier' : 'Ajouter' ?> un client</h1>

    <?php if (isset($error)): ?>
        <p role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="/mvc/Flight-MVC/public/clients/save">

        <?= Auth::csrfField() ?>

        <input type="hidden" name="id"
               value="<?= htmlspecialchars($client['id'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

        <p>
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom"
                   required maxlength="100"
                   value="<?= htmlspecialchars($client['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </p>

        <p>
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom"
                   maxlength="100"
                   value="<?= htmlspecialchars($client['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </p>

        <p>
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required
                   value="<?= htmlspecialchars($client['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </p>

        <p>
            <label for="telephone">Téléphone :</label>
            <input type="text" id="telephone" name="telephone"
                   value="<?= htmlspecialchars($client['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </p>

        <p>
            <label for="adresse">Adresse :</label>
            <textarea id="adresse" name="adresse"><?= htmlspecialchars($client['adresse'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </p>

        <button type="submit">Enregistrer</button>
        <a href="/mvc/Flight-MVC/public/clients">Annuler</a>

    </form>

</div>

<script src="/mvc/Flight-MVC/public/js/forms.js"></script>
</body>
</html>
