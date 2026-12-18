<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Vêtements Boutique - Accueil</title>

    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>

<body>

<header class="navbar">

    <div class="logo">MA BOUTIQUE</div>

    <nav>
    <a href="/mvc/Flight-MVC/public/">Accueil</a>

    <?php if (
        $isLoggedIn &&
        in_array($_SESSION['role'] ?? '', ['gestionnaire', 'administrateur'], true)
    ): ?>
        <a href="/mvc/Flight-MVC/public/orders/manage">
            Gestion des commandes
        </a>
    <?php endif; ?>

    <a href="/mvc/Flight-MVC/public/products">Boutique</a>

    <?php if ($isLoggedIn): ?>
        <a href="/mvc/Flight-MVC/public/cart">Mon panier</a>
<form action="/mvc/Flight-MVC/public/logout" method="POST" style="display: inline;">
    <?= Auth::csrfField() ?>
    <button type="submit" class="btn-logout">
        Déconnexion
    </button>
</form>    <?php else: ?>
        <a href="/mvc/Flight-MVC/public/login">Connexion</a>
        <a href="/mvc/Flight-MVC/public/register">Inscription</a>
    <?php endif; ?>
</nav>

</header>

<section class="hero">

    <h1>Découvrez votre nouveau style</h1>

    <p>
        Des vêtements tendance pour toutes vos envies.
    </p>

    <a href="/mvc/Flight-MVC/public/products" class="btn">
        Découvrir la boutique
    </a>

</section>

<section class="section">

    <h2>Nos vêtements</h2>

    <div class="products">

        <?php if (empty($products)): ?>

            <p class="empty">
                Aucun vêtement disponible pour le moment.
            </p>

        <?php else: ?>

            <?php foreach ($products as $product): ?>

                <article class="product">

                    <h3>
                        <?= htmlspecialchars($product['nom']) ?>
                    </h3>

                    <p>
                        Référence :
                        <?= htmlspecialchars($product['reference']) ?>
                    </p>

                    <p class="price">
                        <?= number_format((float) $product['prix'], 0, ',', ' ') ?> Ar
                    </p>

                    <p class="stock">
                        <?= (int) $product['stock'] > 0
                            ? 'Disponible'
                            : 'Rupture de stock' ?>
                    </p>

                    <a href="/mvc/Flight-MVC/public/products">
                        Découvrir
                    </a>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</section>

<footer>
    <p>&copy; <?= date('Y') ?> Ma Boutique - Tous droits réservés.</p>
</footer>

</body>
</html>