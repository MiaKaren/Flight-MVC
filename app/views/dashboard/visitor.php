<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Vêtements Boutique - Accueil</title>

    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">

    <style>
        body {
            margin: 0;
            background: #f8f8f8;
            color: #292929;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px #00000010;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #222;
        }

        .navbar a {
            text-decoration: none;
            color: #333;
            margin-left: 20px;
        }

        .hero {
            background: #e9e4df;
            padding: 85px 8%;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 18px;
            color: #555;
        }

        .btn {
            display: inline-block;
            background: #292929;
            color: white !important;
            padding: 13px 25px;
            text-decoration: none;
            margin-top: 20px;
            border-radius: 4px;
        }

        .section {
            padding: 50px 7%;
        }

        .section h2 {
            text-align: center;
            margin-bottom: 35px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .product {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px #00000010;
        }

        .product h3 {
            margin-bottom: 10px;
        }

        .price {
            font-weight: bold;
            font-size: 19px;
            color: #8b5e3c;
        }

        .stock {
            color: #777;
            font-size: 14px;
        }

        .product a {
            display: inline-block;
            margin-top: 12px;
            color: #8b5e3c;
            text-decoration: none;
        }

        .empty {
            text-align: center;
            grid-column: 1 / -1;
        }

        footer {
            background: #292929;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 40px;
        }

        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .navbar a {
                margin: 5px;
            }

            .hero h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">

    <div class="logo">MA BOUTIQUE</div>

    <nav>
        <a href="/mvc/Flight-MVC/public/">Accueil</a>
        <a href="/mvc/Flight-MVC/public/products">Boutique</a>

        <?php if ($isLoggedIn): ?>
            <a href="/mvc/Flight-MVC/public/cart">Mon panier</a>
            <a href="/mvc/Flight-MVC/public/logout">Déconnexion</a>
        <?php else: ?>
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

            <p class="empty">Aucun vêtement disponible pour le moment.</p>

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