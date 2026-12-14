<?php
$statusLabels = [
    'draft' => 'En attente',
    'validated' => 'Validée',
    'delivered' => 'Livrée',
    'cancelled' => 'Annulée'
];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des commandes</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>

<body>

    <div class="manage-orders-page">

        <div class="manage-orders-page">

            <div class="manage-orders-header">
                <div>
                    <h1>Gestion des commandes</h1>
                    <p>Consultez et gérez toutes les commandes des clients.</p>
                </div>

                <a href="/mvc/Flight-MVC/public/products" class="manage-back-btn">
                    Retour à la boutique
                </a>
            </div>

            <div class="manage-orders-summary">
                <div class="manage-summary-card">
                    <span>Total des commandes</span>
                    <strong><?= count($orders) ?></strong>
                </div>
            </div>

            <?php if (empty($orders)): ?>

                <div class="manage-empty">
                    <h3>Aucune commande</h3>
                    <p>Les commandes des clients apparaîtront ici.</p>
                </div>

            <?php else: ?>

                <div class="manage-orders-table-container">
                    <table class="manage-orders-table">
                        <thead>
                            <tr>
                                <th>N° commande</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Statut</th>
                                <th>Modifier le statut</th>
                                <th>Détails</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>
                                        <strong>
                                            <?= htmlspecialchars($order['numero'] ?? 'CMD-' . $order['id']) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(($order['prenom'] ?? '') . ' ' . ($order['nom'] ?? '')) ?>
                                        <br>
                                        <small>
                                            <?= htmlspecialchars($order['email'] ?? '') ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($order['created_at'] ?? '') ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= number_format((float) $order['total'], 0, ',', ' ') ?> Ar
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="manage-status status-<?= htmlspecialchars($order['status']) ?>">
                                            <?= htmlspecialchars($statusLabels[$order['status']] ?? $order['status']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if (in_array($order['status'], ['draft', 'validated'], true)): ?>

                                            <form action="/mvc/Flight-MVC/public/orders/status" method="POST"
                                                class="manage-status-form">

                                                <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">

                                                <select name="status" required>
                                                    <?php if ($order['status'] === 'draft'): ?>
                                                        <option value="validated">Valider</option>
                                                        <option value="cancelled">Annuler</option>
                                                    <?php else: ?>
                                                        <option value="delivered">Marquer comme livrée</option>
                                                        <option value="cancelled">Annuler</option>
                                                    <?php endif; ?>
                                                </select>

                                                <button type="submit">
                                                    Enregistrer
                                                </button>
                                            </form>

                                        <?php else: ?>
                                            <span class="manage-no-action">
                                                Aucune action disponible
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="/mvc/Flight-MVC/public/orders/show?id=<?= (int) $order['id'] ?>" class="btn">
                                            Voir détails
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </div>
</body>

</html>