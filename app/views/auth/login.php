
<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Flight MVC</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <h1>Bienvenue !</h1>
        <p>Connectez-vous à votre compte</p>

        <?php if (!empty($error)): ?>
            <div class="alert error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="/mvc/Flight-MVC/public/login" method="POST">

            <?= Auth::csrfField() ?>

            <div class="form-group">
                <label for="email">Adresse email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn-primary">
                Se connecter
            </button>

            <p class="auth-link">
                <a href="/mvc/Flight-MVC/public/forgot-password">
                    Mot de passe oublié ?
                </a>
            </p>

        </form>

        <p class="auth-link">
            Pas encore de compte ?
            <a href="/mvc/Flight-MVC/public/register">S'inscrire</a>
        </p>

    </div>
</div>

<script src="/mvc/Flight-MVC/public/js/forms.js"></script>
</body>
</html>
