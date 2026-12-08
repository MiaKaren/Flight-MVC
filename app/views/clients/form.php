<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $client ? 'Modifier' : 'Ajouter' ?> un client</title>
</head>
<body>

<h1><?= $client ? 'Modifier' : 'Ajouter' ?> un client</h1>

<?php if (isset($error)): ?>
    <p role="alert"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="/mvc/Flight-MVC/public/clients/save">

    <input
        type="hidden"
        name="id"
        value="<?= htmlspecialchars($client['id'] ?? '') ?>"
    >

    <p>
        <label for="nom">Nom :</label>
        <input
            type="text"
            id="nom"
            name="nom"
            required
            maxlength="100"
            value="<?= htmlspecialchars($client['nom'] ?? '') ?>"
        >
    </p>

    <p>
        <label for="prenom">Prénom :</label>
        <input
            type="text"
            id="prenom"
            name="prenom"
            maxlength="100"
            value="<?= htmlspecialchars($client['prenom'] ?? '') ?>"
        >
    </p>

    <p>
        <label for="email">Email :</label>
        <input
            type="email"
            id="email"
            name="email"
            required
            value="<?= htmlspecialchars($client['email'] ?? '') ?>"
        >
    </p>

    <p>
        <label for="telephone">Téléphone :</label>
        <input
            type="text"
            id="telephone"
            name="telephone"
            value="<?= htmlspecialchars($client['telephone'] ?? '') ?>"
        >
    </p>

    <p>
        <label for="adresse">Adresse :</label>
        <textarea
            id="adresse"
            name="adresse"
        ><?= htmlspecialchars($client['adresse'] ?? '') ?></textarea>
    </p>

    <button type="submit">Enregistrer</button>

    <a href="/mvc/Flight-MVC/public/clients">Annuler</a>

    <script src="/mvc/Flight-MVC/public/js/forms.js"></script>

</form>

</body>
</html>