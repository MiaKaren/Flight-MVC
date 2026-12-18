<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - Flight MVC</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <h1>Mot de passe oublié ?</h1>
        <p>Saisissez votre adresse email pour réinitialiser votre mot de passe.</p>

        <?php if (!empty($error)): ?>
            <div class="alert error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert success">
                <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="/mvc/Flight-MVC/public/send-reset-link" method="POST">

            <?= Auth::csrfField() ?>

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

            <button type="submit" class="btn-primary">
                Envoyer le lien
            </button>
        </form>

        <p class="auth-link">
            <a href="/mvc/Flight-MVC/public/login">Retour à la connexion</a>
        </p>

    </div>
</div>

<script src="/mvc/Flight-MVC/public/js/forms.js"></script>
</body>
</html>
