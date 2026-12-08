<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser le mot de passe - Flight MVC</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <h1>Nouveau mot de passe</h1>
        <p>Choisissez un nouveau mot de passe sécurisé.</p>

        <?php if (!empty($error)): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="/mvc/Flight-MVC/public/reset-password?token=<?= htmlspecialchars($_GET['token'] ?? '') ?>" method="POST">
            <div class="form-group">
                <label for="password">Nouveau mot de passe</label>
                <input type="password" id="password" name="password"
                       autocomplete="new-password" required>
            </div>

            <button type="submit" class="btn-primary">Réinitialiser</button>
        </form>

        <p class="auth-link">
            <a href="/mvc/Flight-MVC/public/login">Retour à la connexion</a>
        </p>
    </div>
</div>
<script src="/mvc/Flight-MVC/public/js/forms.js"></script>
</body>
</html>