
<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon mot de passe - Flight MVC</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="container">

    <h1>Modifier mon mot de passe</h1>

    <?php if (!empty($error)): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form action="/mvc/Flight-MVC/public/profile/change-password" method="POST">

        <?= Auth::csrfField() ?>

        <div class="form-group">
            <label for="ancien_mot_de_passe">Ancien mot de passe</label>
            <input type="password" id="ancien_mot_de_passe"
                   name="ancien_mot_de_passe"
                   autocomplete="current-password" required>
        </div>

        <div class="form-group">
            <label for="nouveau_mot_de_passe">Nouveau mot de passe</label>
            <input type="password" id="nouveau_mot_de_passe"
                   name="nouveau_mot_de_passe"
                   autocomplete="new-password" required>
        </div>

        <div class="form-group">
            <label for="confirmation_mot_de_passe">Confirmer le nouveau mot de passe</label>
            <input type="password" id="confirmation_mot_de_passe"
                   name="confirmation_mot_de_passe"
                   autocomplete="new-password" required>
        </div>

        <button type="submit">Enregistrer</button>

    </form>

    <a href="/mvc/Flight-MVC/public/profile">Annuler</a>

</div>

<script src="/mvc/Flight-MVC/public/js/forms.js"></script>
</body>
</html>
