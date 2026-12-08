<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des commandes</title>
</head>
<body>

<h1>Gestion des commandes</h1>

<nav>
    <a href="/mvc/Flight-MVC/public/">Accueil</a> |
    <a href="/mvc/Flight-MVC/public/clients">Clients</a> |
    <a href="/mvc/Flight-MVC/public/products">Produits</a>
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
        placeholder="Numéro, nom du client ou statut"
        value="<?= htmlspecialchars($q) ?>"
    >

    <select name="status">
        <option value="">Tous les statuts</option>

        <?php foreach (['en attente', 'validée', 'expédiée', 'annulée'] as $value): ?>
            <option
                value="<?= htmlspecialchars($value) ?>"
                <?= $status === $value ? 'selected' : '' ?>
            >
                <?= htmlspecialchars(ucfirst($value)) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>
        Du :
        <input
            type="date"
            name="from"
            value="<?= htmlspecialchars($from) ?>"
        >
    </label>

    <label>
        Au :
        <input
            type="date"
            name="to"
            value="<?= htmlspecialchars($to) ?>"
        >
    </label>

    <button type="submit">Filtrer</button>

    <a href="/mvc/Flight-MVC/public/orders">Réinitialiser</a>

</form>

<?php if (Auth::isUser() || Auth::isManager() || Auth::isAdmin()): ?>
    <p>
        <a href="/mvc/Flight-MVC/public/orders/create">
            Créer une commande
        </a>
    </p>
<?php endif; ?>

<?php if (empty($items)): ?>

    <p>
        <?= $q !== '' || $status !== '' || $from !== '' || $to !== ''
            ? 'Aucune commande ne correspond aux critères.'
            : 'Aucune commande enregistrée.' ?>
    </p>

<?php else: ?>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Numéro</th>
                <th>Client</th>
                <th>
                    <a href="?q=<?= urlencode($q) ?>&status=<?= urlencode($status) ?>&from=<?= urlencode($from) ?>&to=<?= urlencode($to) ?>&dir=<?= $dir === 'ASC' ? 'DESC' : 'ASC' ?>">
                        Date de commande
                    </a>
                </th>
                <th>Statut</th>
                <th>Total</th>

                <?php if (Auth::isManager()): ?>
                    <th>Modifier le statut</th>
                <?php endif; ?>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($items as $order): ?>
            <tr>
                <td><?= htmlspecialchars($order['numero']) ?></td>

                <td>
                    <?= htmlspecialchars(
                        $order['client_nom'] . ' ' . $order['client_prenom']
                    ) ?>
                </td>

                <td><?= htmlspecialchars($order['date_commande']) ?></td>

                <td><?= htmlspecialchars($order['statut']) ?></td>

                <td>
                    <?= number_format($order['total'], 2, ',', ' ') ?>
                </td>

                <?php if (Auth::isManager()): ?>
                    <td>
                        <form
                            method="POST"
                            action="/mvc/Flight-MVC/public/orders/status"
                        >
                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int) $order['id'] ?>"
                            >

                            <select name="statut">
                                <?php foreach (['en attente', 'validée', 'expédiée', 'annulée'] as $value): ?>
                                    <option
                                        value="<?= htmlspecialchars($value) ?>"
                                        <?= $order['statut'] === $value ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars(ucfirst($value)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="submit">Modifier</button>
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
    <?= $total ?> commande(s)
</p>

<?php if ($page > 1): ?>
    <a href="?q=<?= urlencode($q) ?>&status=<?= urlencode($status) ?>&from=<?= urlencode($from) ?>&to=<?= urlencode($to) ?>&dir=<?= urlencode($dir) ?>&page=<?= $page - 1 ?>">
        Précédent
    </a>
<?php endif; ?>

<?php if ($page < $pages): ?>
    <a href="?q=<?= urlencode($q) ?>&status=<?= urlencode($status) ?>&from=<?= urlencode($from) ?>&to=<?= urlencode($to) ?>&dir=<?= urlencode($dir) ?>&page=<?= $page + 1 ?>">
        Suivant
    </a>
<?php endif; ?>

<script src="/mvc/Flight-MVC/public/js/forms.js"></script>
</body>
</html>