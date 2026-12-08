<?php
$totalArticles = array_sum($items);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon panier</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="container">
    <h1>Mon panier</h1>

    <?php if (empty($items)): ?>

        <p>Votre panier est vide.</p>
        <a href="/mvc/Flight-MVC/public/products">Découvrir les vêtements</a>

    <?php else: ?>

        <p>Nombre total d'articles : <?= $totalArticles ?></p>

        <?php foreach ($items as $variantId => $quantity): ?>

            <div class="cart-item">
                <h3>Variante n°<?= htmlspecialchars((string) $variantId) ?></h3>

                <form action="/mvc/Flight-MVC/public/cart/update" method="POST">
                    <input type="hidden" name="variant_id"
                           value="<?= (int) $variantId ?>">

                    <label>Quantité :</label>
                    <input type="number" name="quantity"
                           value="<?= (int) $quantity ?>" min="1" required>

                    <button type="submit">Modifier</button>
                </form>

                <form action="/mvc/Flight-MVC/public/cart/remove" method="POST">
                    <input type="hidden" name="variant_id"
                           value="<?= (int) $variantId ?>">

                    <button type="submit">Supprimer</button>
                </form>
            </div>

        <?php endforeach; ?>

        <form action="/mvc/Flight-MVC/public/cart/clear" method="POST">
            <button type="submit">Vider le panier</button>
        </form>

    <?php endif; ?>

</div>

</body>
</html>