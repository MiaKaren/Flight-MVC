<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer une commande</title>
</head>
<body>

<h1>Créer une commande</h1>

<?php if (empty($clients)): ?>

    <p>
        Aucun client n'est enregistré.
        Ajoutez un client avant de créer une commande.
    </p>

    <a href="/mvc/Flight-MVC/public/clients/create">
        Ajouter un client
    </a>

<?php elseif (empty($products)): ?>

    <p>
        Aucun produit disponible en stock.
        Ajoutez des produits avant de créer une commande.
    </p>

    <a href="/mvc/Flight-MVC/public/products/create">
        Ajouter un produit
    </a>

<?php else: ?>

    <form
        method="POST"
        action="/mvc/Flight-MVC/public/orders/store"
        onsubmit="return confirm('Confirmer la création de cette commande ?');"
    >

        <p>
            <label for="client_id">Client :</label>

            <select name="client_id" id="client_id" required>
                <option value="">Choisir un client</option>

                <?php foreach ($clients as $client): ?>
                    <option value="<?= (int) $client['id'] ?>">
                        <?= htmlspecialchars(
                            $client['nom'] . ' ' . $client['prenom']
                        ) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <h2>Produits disponibles</h2>

        <?php foreach ($products as $product): ?>

            <div>
                <label>
                    <?= htmlspecialchars($product['nom']) ?>

                    — <?= number_format($product['prix'], 2, ',', ' ') ?>

                    — Stock : <?= (int) $product['stock'] ?>

                    <input
                        type="number"
                        name="quantite[<?= (int) $product['id'] ?>]"
                        min="0"
                        max="<?= (int) $product['stock'] ?>"
                        value="0"
                    >
                </label>
            </div>

        <?php endforeach; ?>

        <button type="submit">Enregistrer la commande</button>

    </form>

<?php endif; ?>

<p>
    <a href="/mvc/Flight-MVC/public/orders">Retour aux commandes</a>
</p>

<script src="/mvc/Flight-MVC/public/js/forms.js"></script>
</body>
</html>