<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($product['nom']) ?> - Ma Boutique</title>

    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>

<body>

<header class="navbar">
    <div class="logo">MA BOUTIQUE</div>

    <nav>
        <a href="/mvc/Flight-MVC/public/">Accueil</a>
        <a href="/mvc/Flight-MVC/public/products">Boutique</a>
        <a href="/mvc/Flight-MVC/public/cart">Mon panier</a>
<form action="/mvc/Flight-MVC/public/logout" method="POST" style="display: inline;">
    <?= Auth::csrfField() ?>
    <button type="submit" class="btn-logout">
        Déconnexion
    </button>
</form>    </nav>
</header>

<section class="section">

    <a href="/mvc/Flight-MVC/public/products">← Retour à la boutique</a>

    <article class="product">

        <h1><?= htmlspecialchars($product['nom']) ?></h1>

        <p>
            Référence :
            <?= htmlspecialchars($product['reference']) ?>
        </p>

        <p>
            Catégorie :
            <?= htmlspecialchars($product['categorie'] ?? '') ?>
        </p>

        <p class="price">
            <?= number_format((float) $product['prix'], 0, ',', ' ') ?> Ar
        </p>

        <?php if (!empty($variants)): ?>

            <h2>Choisissez votre taille et votre couleur</h2>

            <form
                method="POST"
                action="/mvc/Flight-MVC/public/cart/add"
                class="add-cart-form"
            >

                <?= Auth::csrfField() ?>

                <label for="variant_id">Taille et couleur :</label>

                <select name="variant_id" id="variant_id" required>

                    <option value="">Sélectionner une variante</option>

                    <?php foreach ($variants as $variant): ?>

                        <option value="<?= (int) $variant['id'] ?>">

                            <?= htmlspecialchars($variant['taille']) ?>
                            -
                            <?= htmlspecialchars($variant['couleur']) ?>

                            (<?= (int) $variant['stock'] ?> disponible(s))

                        </option>

                    <?php endforeach; ?>

                </select>

                <label for="quantity">Quantité :</label>

                <input
                    type="number"
                    id="quantity"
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

            <p class="stock">
                Ce vêtement n'a actuellement aucune variante disponible.
            </p>

        <?php endif; ?>

    </article>

</section>

<footer>
    <p>&copy; <?= date('Y') ?> Ma Boutique - Tous droits réservés.</p>
</footer>

</body>
</html>
