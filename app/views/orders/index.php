<?php
$totalCommandes = count($orders);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes commandes</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="container">
    <h1>Mes commandes</h1>

    <p>Nombre de commandes : <?= $totalCommandes ?></p>

    <?php if (empty($orders)): ?>

        <p>Vous n'avez pas encore passé de commande.</p>
        <a href="/mvc/Flight-MVC/public/products">Découvrir nos vêtements</a>

    <?php else: ?>

        <?php foreach ($orders as $order): ?>

            <div class="order-card">
                <h3>
                    Commande n°<?= htmlspecialchars((string) $order['id']) ?>
                </h3>

                <p>
                    Date :
                    <?= htmlspecialchars($order['created_at'] ?? '') ?>
                </p>

                <p>
                    Statut :
                    <?= htmlspecialchars($order['status'] ?? '') ?>
                </p>

                <p>
                    Total :
                    <?= number_format((float) ($order['total'] ?? 0), 0, ',', ' ') ?> Ar
                </p>

                <a href="/mvc/Flight-MVC/public/orders/show?id=<?= (int) $order['id'] ?>">
                    Voir les détails
                </a>
            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

</body>
</html>