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

    <form action="/mvc/Flight-MVC/public/profile/update" method="POST">

        <div class="form-group">
            <label for="nom">Nom</label>
            <input
                type="text"
                id="nom"
                name="nom"
                value="<?= htmlspecialchars($user['nom']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="prenom">Prénom</label>
            <input
                type="text"
                id="prenom"
                name="prenom"
                value="<?= htmlspecialchars($user['prenom']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Adresse e-mail</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($user['email']) ?>"
                required
            >
        </div>

        <button type="submit">Enregistrer les modifications</button>

    </form>

    <a href="/mvc/Flight-MVC/public/">Retour au tableau de bord</a>

</div>

</body>
</html>