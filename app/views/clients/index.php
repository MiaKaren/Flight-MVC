<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des clients</title>
</head>

<body>

    <h1>Gestion des clients</h1>

    <nav>
        <a href="/mvc/Flight-MVC/public/">Accueil</a> |
        <a href="/mvc/Flight-MVC/public/products">Produits</a> |
        <a href="/mvc/Flight-MVC/public/orders">Commandes</a>
    </nav>

    <?php if (isset($_GET['success'])): ?>
        <p role="status"><?= htmlspecialchars($_GET['success']) ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <p role="alert"><?= htmlspecialchars($_GET['error']) ?></p>
    <?php endif; ?>

    <form method="GET">
        <input type="search" name="q" placeholder="Nom, prénom, email ou téléphone" value="<?= htmlspecialchars($q) ?>">

        <button type="submit">Rechercher</button>

        <a href="/mvc/Flight-MVC/public/clients">Réinitialiser</a>
    </form>

    <?php if (Auth::isManager()): ?>
        <p>
            <a href="/mvc/Flight-MVC/public/clients/create">
                Ajouter un client
            </a>
        </p>
    <?php endif; ?>

    <?php if (empty($items)): ?>

        <p>
            <?= $q !== ''
                ? 'Aucun client ne correspond à votre recherche.'
                : 'Aucun client enregistré.' ?>
        </p>

    <?php else: ?>

        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>
                        <a href="?q=<?= urlencode($q) ?>&sort=nom&dir=<?= $dir === 'ASC' ? 'DESC' : 'ASC' ?>">
                            Nom
                        </a>
                    </th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Adresse</th>
                    <?php if (Auth::isManager()): ?>
                        <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($items as $client): ?>
                    <tr>
                        <td><?= htmlspecialchars($client['nom']) ?></td>
                        <td><?= htmlspecialchars($client['prenom']) ?></td>
                        <td><?= htmlspecialchars($client['email']) ?></td>
                        <td><?= htmlspecialchars($client['telephone'] ?? '') ?></td>
                        <td><?= htmlspecialchars($client['adresse'] ?? '') ?></td>

                        <?php if (Auth::isManager()): ?>
                            <td>
                                <a href="/mvc/Flight-MVC/public/clients/edit?id=<?= (int) $client['id'] ?>">
                                    Modifier
                                </a>

                                <form method="POST" action="/mvc/Flight-MVC/public/clients/delete"
                                    onsubmit="return confirm('Supprimer ce client ?');">
                                    <?= Auth::csrfField() ?>

                                    <input type="hidden" name="id" value="<?= (int) $client['id'] ?>">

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
        <a href="?q=<?= urlencode($q) ?>&sort=<?= urlencode($sort) ?>&dir=<?= urlencode($dir) ?>&page=<?= $page - 1 ?>">
            Précédent
        </a>
    <?php endif; ?>

    <?php if ($page < $pages): ?>
        <a href="?q=<?= urlencode($q) ?>&sort=<?= urlencode($sort) ?>&dir=<?= urlencode($dir) ?>&page=<?= $page + 1 ?>">
            Suivant
        </a>
    <?php endif; ?>

    <script src="/mvc/Flight-MVC/public/js/forms.js"></script>
</body>

</html>