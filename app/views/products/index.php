<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Boutique - Ma Boutique</title>

    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>

<body>

<header class="navbar">

    <div class="logo">MA BOUTIQUE</div>

    <nav>
        <a href="/mvc/Flight-MVC/public/">Accueil</a>
        <a href="/mvc/Flight-MVC/public/products">Boutique</a>
        <?php $variants = $product['variants'] ?? []; ?>

<?php if (!empty($variants)): ?>
    <form method="POST" action="/mvc/Flight-MVC/public/cart/add" class="add-cart-form">

        <label>Choisir la taille et la couleur :</label>

        <select name="variant_id" required>
            <option value="">Sélectionner une variante</option>

            <?php foreach ($variants as $variant): ?>
                <option value="<?= (int)$variant['id'] ?>">
                    <?= htmlspecialchars($variant['taille']) ?>
                    -
                    <?= htmlspecialchars($variant['couleur']) ?>
                    (<?= (int)$variant['stock'] ?> disponible(s))
                </option>
            <?php endforeach; ?>
        </select>

        <label>Quantité :</label>

        <input
            type="number"
            name="quantity"
            min="1"
            value="1"
            required
        >

        <button type="submit" class="btn">
            Ajouter au panier
        </button>

    </form>
<?php else: ?>
    <p class="stock">Aucune variante disponible.</p>
<?php endif; ?>
        <a href="/mvc/Flight-MVC/public/logout">Déconnexion</a>
    </nav>

</header>

<section class="hero">

    <h1>Notre collection</h1>

    <p>
        Découvrez nos vêtements et trouvez votre nouveau style.
    </p>

</section>

<section class="section">

    <h2>Nos vêtements</h2>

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

    <!-- Recherche et filtre -->

    <form method="GET" class="catalogue-search">

        <input
            type="search"
            name="q"
            placeholder="Nom, référence ou catégorie"
            value="<?= htmlspecialchars($q) ?>"
        >

        <input
            type="text"
            name="category"
            placeholder="Filtrer par catégorie"
            value="<?= htmlspecialchars($category) ?>"
        >

        <button type="submit" class="btn">
            Rechercher
        </button>

        <a href="/mvc/Flight-MVC/public/products" class="reset-link">
            Réinitialiser
        </a>

    </form>

    <?php if (Auth::isManager()): ?>

        <div class="catalogue-admin">
            <a href="/mvc/Flight-MVC/public/products/create" class="btn">
                + Ajouter un produit
            </a>
        </div>

    <?php endif; ?>

    <!-- Tri -->

    <div class="catalogue-sort">

        <span>Trier par :</span>

        <a href="?q=<?= urlencode($q) ?>&category=<?= urlencode($category) ?>&sort=nom&dir=ASC">
            Nom A-Z
        </a>

        <a href="?q=<?= urlencode($q) ?>&category=<?= urlencode($category) ?>&sort=nom&dir=DESC">
            Nom Z-A
        </a>

        <a href="?q=<?= urlencode($q) ?>&category=<?= urlencode($category) ?>&sort=prix&dir=ASC">
            Prix croissant
        </a>

        <a href="?q=<?= urlencode($q) ?>&category=<?= urlencode($category) ?>&sort=prix&dir=DESC">
            Prix décroissant
        </a>

    </div>

    <!-- Liste des produits -->

    <div class="products">

        <?php if (empty($items)): ?>

            <p class="empty">
                <?= $q !== '' || $category !== ''
                    ? 'Aucun vêtement ne correspond à votre recherche.'
                    : 'Aucun vêtement disponible pour le moment.' ?>
            </p>

        <?php else: ?>

            <?php foreach ($items as $product): ?>

                <article class="product">

                    <h3>
                        <?= htmlspecialchars($product['nom']) ?>
                    </h3>

                    <p>
                        Référence :
                        <?= htmlspecialchars($product['reference']) ?>
                    </p>

                    <p class="category">
                        <?= htmlspecialchars($product['categorie'] ?? '') ?>
                    </p>

                    <p class="price">
                        <?= number_format((float) $product['prix'], 0, ',', ' ') ?> Ar
                    </p>

                    <p class="stock">
                        <?= (int) $product['stock'] > 0
                            ? 'Disponible'
                            : 'Rupture de stock' ?>
                    </p>

                    <?php if (Auth::isManager()): ?>

                        <div class="product-actions">

                            <a href="/mvc/Flight-MVC/public/products/edit?id=<?= (int) $product['id'] ?>">
                                Modifier
                            </a>

                            <form
                                method="POST"
                                action="/mvc/Flight-MVC/public/products/delete"
                                onsubmit="return confirm('Supprimer ce produit ?');"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $product['id'] ?>"
                                >

                                <button type="submit" class="delete-btn">
                                    Supprimer
                                </button>

                            </form>

                        </div>

                    <?php else: ?>

                        <a href="/mvc/Flight-MVC/public/cart">
                            Découvrir
                        </a>

                    <?php endif; ?>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

    <!-- Pagination -->

    <div class="pagination">

        <p>
            Page <?= $page ?> / <?= $pages ?> —
            <?= $total ?> résultat(s)
        </p>

        <?php if ($page > 1): ?>

            <a href="?q=<?= urlencode($q) ?>&category=<?= urlencode($category) ?>&sort=<?= urlencode($sort) ?>&dir=<?= urlencode($dir) ?>&page=<?= $page - 1 ?>">
                Précédent
            </a>

        <?php endif; ?>

        <?php if ($page < $pages): ?>

            <a href="?q=<?= urlencode($q) ?>&category=<?= urlencode($category) ?>&sort=<?= urlencode($sort) ?>&dir=<?= urlencode($dir) ?>&page=<?= $page + 1 ?>">
                Suivant
            </a>

        <?php endif; ?>

    </div>

</section>

<footer>
    <p>&copy; <?= date('Y') ?> Ma Boutique - Tous droits réservés.</p>
</footer>

<script src="/mvc/Flight-MVC/public/js/forms.js"></script>

</body>
</html>