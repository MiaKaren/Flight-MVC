
<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Flight MVC</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <h1>Créer un compte</h1>
        <p>Créez votre compte pour découvrir notre collection et suivre vos commandes.</p>

        <?php if (!empty($error)): ?>
            <div class="alert error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="/mvc/Flight-MVC/public/register" method="POST">

            <?= Auth::csrfField() ?>

            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required>
            </div>

            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" required>
            </div>

            <div class="form-group">
                <label for="email">Adresse email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    required
                >
            </div>

            <button type="submit" class="btn-primary">
                Créer mon compte
            </button>

        </form>

        <p class="auth-link">
            Tu as déjà un compte ?
            <a href="/mvc/Flight-MVC/public/login">Se connecter</a>
        </p>

    </div>
</div>

<script src="/mvc/Flight-MVC/public/js/forms.js"></script>
</body>
</html>
