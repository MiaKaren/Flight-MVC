<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des produits</title>
</head>
<body>

<h1>Gestion des produits</h1>

<nav>
    <a href="/mvc/Flight-MVC/public/">Accueil</a> |
    <a href="/mvc/Flight-MVC/public/clients">Clients</a> |
    <a href="/mvc/Flight-MVC/public/orders">Commandes</a>
</nav>

<?php if (isset($_GET['success'])): ?>
    <p role="status"><?= htmlspecialchars($_GET['success']) ?></p>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <p role="alert"><?= htmlspecialchars($_GET['error']) ?></p>
<?php endif; ?>

<form method="GET">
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

    <button type="submit">Rechercher</button>

    <a href="/mvc/Flight-MVC/public/products">Réinitialiser</a>
</form>

<?php if (Auth::isManager()): ?>
    <p>
        <a href="/mvc/Flight-MVC/public/products/create">
            Ajouter un produit
        </a>
    </p>
<?php endif; ?>

<?php if (empty($items)): ?>

    <p>
        <?= $q !== '' || $category !== ''
            ? 'Aucun produit ne correspond à votre recherche.'
            : 'Aucun produit enregistré.' ?>
    </p>

<?php else: ?>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>
                    <a href="?q=<?= urlencode($q) ?>&category=<?= urlencode($category) ?>&sort=nom&dir=ASC">
                        Nom ↑
                    </a>
                    |
                    <a href="?q=<?= urlencode($q) ?>&category=<?= urlencode($category) ?>&sort=nom&dir=DESC">
                        Nom ↓
                    </a>
                </th>

                <th>Référence</th>
                <th>Catégorie</th>

                <th>
                    <a href="?q=<?= urlencode($q) ?>&category=<?= urlencode($category) ?>&sort=prix&dir=ASC">
                        Prix ↑
                    </a>
                    |
                    <a href="?q=<?= urlencode($q) ?>&category=<?= urlencode($category) ?>&sort=prix&dir=DESC">
                        Prix ↓
                    </a>
                </th>

                <th>Stock</th>

                <?php if (Auth::isManager()): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($items as $product): ?>
            <tr>
                <td><?= htmlspecialchars($product['nom']) ?></td>
                <td><?= htmlspecialchars($product['reference']) ?></td>
                <td><?= htmlspecialchars($product['categorie'] ?? '') ?></td>
                <td><?= number_format($product['prix'], 2, ',', ' ') ?></td>
                <td><?= (int) $product['stock'] ?></td>

                <?php if (Auth::isManager()): ?>
                    <td>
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

                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>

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

<script src="/mvc/Flight-MVC/public/js/forms.js"></script>
</body>
</html>