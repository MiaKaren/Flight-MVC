<?php
require_once __DIR__ . '/../../securite/Auth.php';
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

    <div class="cart-page">

        <h1>Mon panier</h1>

        <?php if (empty($items)): ?>

            <div class="empty-cart">
                <h2>Votre panier est vide.</h2>

                <a href="/mvc/Flight-MVC/public/products" class="btn-primary">
                    Découvrir la boutique
                </a>
            </div>

        <?php else: ?>

            <div class="cart-items">

                <?php foreach ($items as $item): ?>

                    <div class="cart-item">

                        <div class="cart-item-info">

                            <h2>
                                <?= htmlspecialchars($item['product_name']) ?>
                            </h2>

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
                                <?= number_format($item['price'], 2, ',', ' ') ?> Ar
                            </p>

                            <p>
                                Stock disponible :
                                <?= (int) $item['stock'] ?>
                            </p>

                        </div>

                        <!-- Modifier la quantité -->
                        <form action="/mvc/Flight-MVC/public/cart/update" method="POST">

                            <?= Auth::csrfField() ?>

                            <input
                                type="hidden"
                                name="variant_id"
                                value="<?= (int) $item['variant_id'] ?>"
                            >

                            <label>Quantité :</label>

                            <input
                                type="number"
                                name="quantity"
                                value="<?= (int) $item['quantity'] ?>"
                                min="1"
                                max="<?= (int) $item['stock'] ?>"
                                required
                            >

                            <button type="submit">
                                Modifier
                            </button>

                        </form>

                        <p>
                            Sous-total :
                            <strong>
                                <?= number_format(
                                    $item['price'] * $item['quantity'],
                                    2,
                                    ',',
                                    ' '
                                ) ?> Ar
                            </strong>
                        </p>

                        <!-- Supprimer un article -->
                        <form action="/mvc/Flight-MVC/public/cart/remove" method="POST">

                            <?= Auth::csrfField() ?>

                            <input
                                type="hidden"
                                name="variant_id"
                                value="<?= (int) $item['variant_id'] ?>"
                            >

                            <button type="submit">
                                Supprimer
                            </button>

                        </form>

                        <hr>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="cart-summary">

                <h2>
                    Total :
                    <?= number_format($total, 2, ',', ' ') ?> Ar
                </h2>

                <p>
                    Nombre d'articles : <?= (int) $totalArticles ?>
                </p>

                <div class="cart-actions">

                    <!-- Vider le panier -->
                    <form action="/mvc/Flight-MVC/public/cart/clear" method="POST">

                        <?= Auth::csrfField() ?>

                        <button type="submit">
                            Vider le panier
                        </button>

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
