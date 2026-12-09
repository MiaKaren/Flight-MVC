<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mon panier</title>

    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>

<body>

    <div class="cart-page">

        <h1>Mon panier</h1>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'stock'): ?>
            <div class="cart-error">
                Quantité indisponible : vérifiez le stock du produit.
            </div>
        <?php endif; ?>

        <?php if (empty($items)): ?>

            <div class="cart-empty">
                <p>Votre panier est vide.</p>
                <a href="/mvc/Flight-MVC/public/products">
                    Découvrir les vêtements
                </a>
            </div>
        <?php else: ?>

            <p>
                Nombre total d'articles :
                <strong><?= (int) $totalArticles ?></strong>
            </p>

            <?php foreach ($items as $item): ?>

                <div class="cart-item">

                    <h3>
                        <?= htmlspecialchars($item['product_name']) ?>
                    </h3>

                    <p>
                        Référence :
                        <?= htmlspecialchars($item['product_reference']) ?>
                    </p>

                    <p>
                        Catégorie :
                        <?= htmlspecialchars($item['category']) ?>
                    </p>

                    <p>
                        Taille :
                        <?= htmlspecialchars($item['size']) ?>
                    </p>

                    <p>
                        Couleur :
                        <?= htmlspecialchars($item['color']) ?>
                    </p>

                    <p>
                        Prix unitaire :
                        <?= number_format($item['price'], 0, ',', ' ') ?> Ar
                    </p>

                    <p>
                        Stock disponible :
                        <?= (int) $item['stock'] ?>
                    </p>

                    <form action="/mvc/Flight-MVC/public/cart/update" method="POST">

                        <input type="hidden" name="variant_id" value="<?= (int) $item['variant_id'] ?>">

                        <label>Quantité :</label>

                        <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>" min="1"
                            max="<?= (int) $item['stock'] ?>" required>

                        <button type="submit">Modifier</button>

                    </form>

                    <p>
                        Sous-total :
                        <strong>
                            <?= number_format($item['subtotal'], 0, ',', ' ') ?> Ar
                        </strong>
                    </p>

                    <form action="/mvc/Flight-MVC/public/cart/remove" method="POST">

                        <input type="hidden" name="variant_id" value="<?= (int) $item['variant_id'] ?>">

                        <button type="submit">Supprimer</button>

                    </form>

                    <hr>

                </div>

            <?php endforeach; ?>

            <div class="cart-total">
                <h2>
                    Total :
                    <strong><?= number_format($total, 0, ',', ' ') ?> Ar</strong>
                </h2>

                <div class="cart-actions">
                    <form action="/mvc/Flight-MVC/public/cart/clear" method="POST">
                        <button type="submit">Vider le panier</button>
                    </form>
                    <a href="/mvc/Flight-MVC/public/orders/create" class="btn-primary">
                        Passer la commande
                    </a>

                    <a href="/mvc/Flight-MVC/public/products">
                        Continuer mes achats
                    </a>
                </div>
            </div>

        <?php endif; ?>

    </div>

</body>

</html>