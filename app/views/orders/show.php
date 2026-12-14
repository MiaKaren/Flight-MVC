<?php require_once __DIR__ . '/../../securite/Auth.php'; ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la commande</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>

<body>

    <div class="order-detail-page">

        <div class="order-detail-header">
            <div>
                <h1>Détails de la commande</h1>
                <p>
                    Commande n°<?= (int) $order['id'] ?>
                </p>
            </div>

            <a href="<?= Auth::hasRole(['gestionnaire', 'administrateur'])
                ? '/mvc/Flight-MVC/public/orders/manage'
                : '/mvc/Flight-MVC/public/orders' ?>" class="order-detail-back">

                <?= Auth::hasRole(['gestionnaire', 'administrateur'])
                    ? '← Gestion des commandes'
                    : '← Mes commandes' ?>
            </a>
        </div>

        <div class="order-detail-card">
            <h2>Informations de la commande</h2>

            <div class="order-detail-info">

                <div>
                    <span>Numéro de commande</span>
                    <strong>#<?= (int) $order['id'] ?></strong>
                </div>

                <div>
                    <span>Date de commande</span>
                    <strong><?= htmlspecialchars($order['created_at'] ?? '') ?></strong>
                </div>

                <div>
                    <span>Statut</span>
                    <strong>
                        <?php
                        $statuses = [
                            'validated' => 'Validée',
                            'draft' => 'En attente',
                            'delivered' => 'Livrée',
                            'cancelled' => 'Annulée'
                        ];
                        echo htmlspecialchars($statuses[$order['status']] ?? $order['status']);
                        ?>
                    </strong>
                </div>

                <div>
                    <span>Adresse de livraison</span>
                    <strong>
                        <?= htmlspecialchars($order['adresse_livraison'] ?? 'Non renseignée') ?>
                    </strong>
                </div>

                <div>
                    <span>Téléphone</span>
                    <strong>
                        <?= htmlspecialchars($order['telephone_livraison'] ?? 'Non renseigné') ?>
                    </strong>
                </div>

            </div>
        </div>

        <div class="order-detail-card">
            <h2>Articles commandés</h2>

            <?php if (empty($lines)): ?>

                <p>Aucun article dans cette commande.</p>

            <?php else: ?>

                <table class="order-detail-table">
                    <thead>
                        <tr>
                            <th>Vêtement</th>
                            <th>Taille</th>
                            <th>Couleur</th>
                            <th>Quantité</th>
                            <th>Prix unitaire</th>
                            <th>Sous-total</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($lines as $line): ?>
                            <tr>
                                <td><?= htmlspecialchars($line['product_name'] ?? 'Vêtement') ?></td>
                                <td><?= htmlspecialchars($line['size'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($line['color'] ?? '-') ?></td>
                                <td><?= (int) $line['quantity'] ?></td>
                                <td>
                                    <?= number_format((float) $line['unit_price'], 0, ',', ' ') ?> Ar
                                </td>
                                <td>
                                    <?= number_format(
                                        (float) $line['quantity'] * (float) $line['unit_price'],
                                        0,
                                        ',',
                                        ' '
                                    ) ?> Ar
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php endif; ?>

            <div class="order-detail-total">
                <span>Total de la commande</span>
                <strong>
                    <?= number_format((float) $order['total'], 0, ',', ' ') ?> Ar
                </strong>
            </div>
        </div>

        <div class="order-detail-actions">
            <a href="/mvc/Flight-MVC/public/products" class="order-detail-back">
                Continuer mes achats →
            </a>
        </div>

    </div>

</body>

</html>