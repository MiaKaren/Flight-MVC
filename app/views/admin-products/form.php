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
            <a href="/mvc/Flight-MVC/public/admin/products">Catalogue</a>
            <a href="/mvc/Flight-MVC/public/product-categories">Catégories</a>
            <a href="/mvc/Flight-MVC/public/logout">Déconnexion</a>
        </nav>
    </header>

    <section class="section">

        <div class="container">

            <h1><?= htmlspecialchars($title) ?></h1>

            <?php if (isset($_GET['error'])): ?>
                <div class="message error">
                    <?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>

            <form
                method="POST"
                action="/mvc/Flight-MVC/public/admin/products/<?= htmlspecialchars($action) ?>"
                enctype="multipart/form-data"
            >

                <?php if ($action === 'update'): ?>
                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int) $product['id'] ?>"
                    >
                <?php endif; ?>

                <div class="form-group">

                    <label for="nom">Nom du vêtement</label>

                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        maxlength="150"
                        value="<?= htmlspecialchars($product['nom']) ?>"
                        placeholder="Exemple : Robe élégante"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="reference">Référence</label>

                    <input
                        type="text"
                        id="reference"
                        name="reference"
                        maxlength="100"
                        value="<?= htmlspecialchars($product['reference']) ?>"
                        placeholder="Exemple : ROB001"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="category_id">Catégorie</label>

                    <select id="category_id" name="category_id" required>

                        <option value="">Choisir une catégorie</option>

                        <?php foreach ($categories as $category): ?>

                            <option
                                value="<?= (int) $category['id'] ?>"
                                <?= $product['categorie'] === $category['nom'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($category['nom']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="form-group">

                    <label for="prix">Prix</label>

                    <input
                        type="number"
                        id="prix"
                        name="prix"
                        min="0"
                        step="0.01"
                        value="<?= htmlspecialchars((string) $product['prix']) ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="stock">Stock</label>

                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        min="0"
                        step="1"
                        value="<?= htmlspecialchars((string) $product['stock']) ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="image">Image du vêtement</label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <p>Formats acceptés : JPG, PNG et WEBP. Taille maximale : 5 Mo.</p>

                    <?php if (!empty($product['image'])): ?>
                                        
                        <p>Image actuelle :</p>
                                        
                        <img
                            src="/mvc/Flight-MVC/public/<?= htmlspecialchars($product['image']) ?>"
                            alt="Image actuelle du vêtement"
                            style="width:150px; height:150px; object-fit:cover;"
                        >
                                        
                        <?php if ($action === 'update'): ?>
                            <div class="form-group">
                                <label>
                                    <input
                                        type="checkbox"
                                        name="supprimer_image"
                                        value="1"
                                    >
                                    Supprimer l'image actuelle
                                </label>
                            </div>
                        <?php endif; ?>
                        
                    <?php endif; ?>
                        
                </div>

                <button type="submit" class="btn">
                    <?= $action === 'store' ? 'Ajouter le vêtement' : 'Enregistrer les modifications' ?>
                </button>

                <a href="/mvc/Flight-MVC/public/admin/products">
                    Annuler
                </a>

            </form>

        </div>

    </section>

    <footer>
        <p>&copy; <?= date('Y') ?> Ma Boutique - Tous droits réservés.</p>
    </footer>

</body>

</html>
