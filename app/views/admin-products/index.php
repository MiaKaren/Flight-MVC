<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Catalogue administratif</title>

    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>

<body>

    <header class="navbar">
        <div class="logo">MA BOUTIQUE</div>

        <nav>
            <a href="/mvc/Flight-MVC/public/">Accueil</a>
            <a href="/mvc/Flight-MVC/public/products">Boutique</a>
            <a href="/mvc/Flight-MVC/public/admin/products">Catalogue</a>
            <a href="/mvc/Flight-MVC/public/product-categories">Catégories</a>
            <a href="/mvc/Flight-MVC/public/logout">Déconnexion</a>
        </nav>
    </header>

    <section class="section">

        <h1>Gestion du catalogue de vêtements</h1>

        <?php if (isset($_GET['success'])): ?>
            <div class="message success">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="message error">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <div class="catalogue-admin">

            <a href="/mvc/Flight-MVC/public/admin/products/create" class="btn">
                + Ajouter un vêtement
            </a>

            <a href="/mvc/Flight-MVC/public/product-categories" class="btn">
                Gérer les catégories
            </a>

            <a href="/mvc/Flight-MVC/public/products" class="btn">
                Voir la boutique
            </a>

        </div>

        <div class="products">

            <?php if (empty($products)): ?>

                <p class="empty">Aucun vêtement enregistré.</p>

            <?php else: ?>

                <?php foreach ($products as $product): ?>

                    <article class="product">

                        <?php if (!empty($product['image'])): ?>

                            <img
                                src="/mvc/Flight-MVC/public/<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['nom']) ?>"
                                style="width:100%; height:220px; object-fit:cover;"
                            >

                        <?php endif; ?>

                        <h3>
                            <?= htmlspecialchars($product['nom']) ?>
                        </h3>

                        <p>
                            Référence :
                            <?= htmlspecialchars($product['reference']) ?>
                        </p>

                        <p>
                            Catégorie :
                            <?= htmlspecialchars($product['categorie'] ?? '') ?>
                        </p>

                        <p class="price">
                            <?= number_format((float) $product['prix'], 2, ',', ' ') ?>
                        </p>

                        <p class="stock">
                            Stock : <?= (int) $product['stock'] ?>
                        </p>

                        <div class="product-actions">

                            <a href="/mvc/Flight-MVC/public/admin/products/edit?id=<?= (int) $product['id'] ?>">
                                Modifier
                            </a>

                        </div>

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
