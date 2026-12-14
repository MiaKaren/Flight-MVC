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

<div class="orders-page">

    <div class="orders-header">
        <div>
            <h1>Mes commandes</h1>
            <p>Retrouvez ici l'historique de vos achats.</p>
        </div>

        <a href="/mvc/Flight-MVC/public/products" class="orders-back-link">
            ← Retour à la boutique
        </a>
    </div>

    <div class="orders-summary">
        <span>Vos commandes</span>
        <strong><?= $totalCommandes ?></strong>
    </div>

    <?php if (empty($orders)): ?>

        <div class="orders-empty">
            <h2>Aucune commande pour le moment</h2>
            <p>Vous n'avez pas encore effectué d'achat.</p>
            <a href="/mvc/Flight-MVC/public/products" class="orders-shop-button">
                Découvrir nos vêtements
            </a>
        </div>

    <?php else: ?>

        <div class="orders-list">

            <?php foreach ($orders as $order): ?>

                <?php
                $status = $order['status'] ?? '';
                $statusLabels = [
                    'validated' => 'Validée',
                    'draft' => 'En attente',
                    'delivered' => 'Livrée',
                    'cancelled' => 'Annulée'
                ];

                $statusLabel = $statusLabels[$status] ?? $status;
                ?>

                <article class="order-card">

                    <div class="order-card-top">
                        <div>
                            <span class="order-label">Commande</span>
                            <h3>N°<?= htmlspecialchars((string) $order['id']) ?></h3>
                        </div>

                        <span class="order-status status-<?= htmlspecialchars($status) ?>">
                            <?= htmlspecialchars($statusLabel) ?>
                        </span>
                    </div>

                    <div class="order-card-info">
                        <div>
                            <span>Date de commande</span>
                            <strong>
                                <?= htmlspecialchars($order['created_at'] ?? '') ?>
                            </strong>
                        </div>

                        <div>
                            <span>Montant total</span>
                            <strong class="order-price">
                                <?= number_format((float) ($order['total'] ?? 0), 0, ',', ' ') ?> Ar
                            </strong>
                        </div>
                    </div>

                    <div class="order-card-bottom">
                        <a href="/mvc/Flight-MVC/public/orders/show?id=<?= (int) $order['id'] ?>"
                           class="order-details-button">
                            Voir les détails →
                        </a>
                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

</body>
</html>