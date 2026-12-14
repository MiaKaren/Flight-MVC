<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Gestion des catégories</title>

    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>

<body>

    <header class="navbar">
        <div class="logo">MA BOUTIQUE</div>

        <nav>
            <a href="/mvc/Flight-MVC/public/">Accueil</a>
            <a href="/mvc/Flight-MVC/public/products">Boutique</a>
            <a href="/mvc/Flight-MVC/public/orders/manage">Gestion des commandes</a>
            <a href="/mvc/Flight-MVC/public/product-categories">Catégories</a>
            <a href="/mvc/Flight-MVC/public/logout">Déconnexion</a>
        </nav>
    </header>

    <section class="section">

        <h1>Gestion des catégories</h1>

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
            <a href="/mvc/Flight-MVC/public/product-categories/create" class="btn">
                + Ajouter une catégorie
            </a>

            <a href="/mvc/Flight-MVC/public/products" class="btn">
                Retour à la boutique
            </a>
        </div>

        <div class="products">

            <?php if (empty($categories)): ?>

                <p class="empty">Aucune catégorie enregistrée.</p>

            <?php else: ?>

                <?php foreach ($categories as $category): ?>

                    <article class="product">

                        <h3>
                            <?= htmlspecialchars($category['nom']) ?>
                        </h3>

                        <div class="product-actions">

                            <a href="/mvc/Flight-MVC/public/product-categories/edit?id=<?= (int) $category['id'] ?>">
                                Modifier
                            </a>

                            <form method="POST"
                                action="/mvc/Flight-MVC/public/product-categories/delete"
                                onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');">

                                <input type="hidden" name="id"
                                    value="<?= (int) $category['id'] ?>">

                                <button type="submit" class="delete-btn">
                                    Supprimer
                                </button>

                            </form>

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