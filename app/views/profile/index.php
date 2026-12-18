<?php
require_once __DIR__ . '/../../securite/Auth.php';

$success = $_SESSION['profile_success'] ?? null;
unset($_SESSION['profile_success']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - Flight MVC</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="container">

    <h1>Mon profil</h1>

    <?php if (!empty($error)): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p style="color: green;">
            <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <h2>Informations personnelles</h2>

    <form action="/mvc/Flight-MVC/public/profile/update" method="POST">

        <?= Auth::csrfField() ?>

        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom"
                   value="<?= htmlspecialchars($user['nom'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom"
                   value="<?= htmlspecialchars($user['prenom'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email"
                   value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group" id="password-group" hidden>
            <label for="mot_de_passe">Mot de passe actuel</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe"
                   autocomplete="current-password">
        </div>

        <button type="submit">Enregistrer les modifications</button>

    </form>

    <hr>

    <h2>Sécurité</h2>

    <p>Vous souhaitez modifier votre mot de passe ?</p>

    <a href="/mvc/Flight-MVC/public/profile/change-password">
        Modifier mon mot de passe
    </a>

    <br><br>

    <a href="/mvc/Flight-MVC/public/">
        Retour au tableau de bord
    </a>

</div>

<script>
const emailInput = document.getElementById('email');
const passwordGroup = document.getElementById('password-group');
const passwordInput = document.getElementById('mot_de_passe');

const originalEmail = <?= json_encode(
    $user['email'],
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

function checkEmailChange() {
    const changed = emailInput.value.trim() !== originalEmail;

    passwordGroup.hidden = !changed;
    passwordInput.required = changed;

    if (!changed) {
        passwordInput.value = '';
    }
}

emailInput.addEventListener('input', checkEmailChange);
checkEmailChange();
</script>

<script src="/mvc/Flight-MVC/public/js/forms.js"></script>
</body>
</html>
