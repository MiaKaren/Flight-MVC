<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($title) ?></title>

    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>

<body>

    <header class="navbar">
        <div class="logo">MA BOUTIQUE</div>

        <nav>
            <a href="/mvc/Flight-MVC/public/">Accueil</a>
            <a href="/mvc/Flight-MVC/public/products">Boutique</a>
            <a href="/mvc/Flight-MVC/public/product-categories">Catégories</a>
            <a href="/mvc/Flight-MVC/public/logout">Déconnexion</a>
        </nav>
    </header>

    <section class="section">

        <h1><?= htmlspecialchars($title) ?></h1>

        <?php if (isset($_GET['error'])): ?>
            <div class="message error">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <form method="POST"
            action="/mvc/Flight-MVC/public/product-categories/<?= $action ?>">

            <?php if ($action === 'update'): ?>
                <input type="hidden" name="id"
                    value="<?= (int) $category['id'] ?>">
            <?php endif; ?>

            <div>
                <label for="nom">Nom de la catégorie</label>

                <input
                    type="text"
                    id="nom"
                    name="nom"
                    maxlength="100"
                    required
                    value="<?= htmlspecialchars($category['nom']) ?>"
                    placeholder="Exemple : Robes">
            </div>

            <br>

            <button type="submit" class="btn">
                <?= $action === 'store' ? 'Ajouter' : 'Enregistrer les modifications' ?>
            </button>

            <a href="/mvc/Flight-MVC/public/product-categories">
                Annuler
            </a>

        </form>

    </section>

    <footer>
        <p>&copy; <?= date('Y') ?> Ma Boutique - Tous droits réservés.</p>
    </footer>

</body>

</html>