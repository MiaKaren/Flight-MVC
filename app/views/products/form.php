<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $product ? 'Modifier' : 'Ajouter' ?> un produit</title>
</head>
<body>

<h1><?= $product ? 'Modifier' : 'Ajouter' ?> un produit</h1>

<form method="POST" action="/mvc/Flight-MVC/public/products/save">

    <input
        type="hidden"
        name="id"
        value="<?= htmlspecialchars($product['id'] ?? '') ?>"
    >

    <p>
        <label for="nom">Nom :</label>
        <input
            type="text"
            id="nom"
            name="nom"
            required
            value="<?= htmlspecialchars($product['nom'] ?? '') ?>"
        >
    </p>

    <p>
        <label for="reference">Référence :</label>
        <input
            type="text"
            id="reference"
            name="reference"
            required
            value="<?= htmlspecialchars($product['reference'] ?? '') ?>"
        >
    </p>

    <p>
        <label for="categorie">Catégorie :</label>
        <input
            type="text"
            id="categorie"
            name="categorie"
            value="<?= htmlspecialchars($product['categorie'] ?? '') ?>"
        >
    </p>

    <p>
        <label for="prix">Prix :</label>
        <input
            type="number"
            id="prix"
            name="prix"
            min="0"
            step="0.01"
            required
            value="<?= htmlspecialchars($product['prix'] ?? '') ?>"
        >
    </p>

    <p>
        <label for="stock">Stock :</label>
        <input
            type="number"
            id="stock"
            name="stock"
            min="0"
            required
            value="<?= htmlspecialchars($product['stock'] ?? '0') ?>"
        >
    </p>

    <button type="submit">Enregistrer</button>

    <a href="/mvc/Flight-MVC/public/products">Annuler</a>

    <script src="/mvc/Flight-MVC/public/js/forms.js"></script>

</form>

</body>
</html>