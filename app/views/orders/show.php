<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la commande</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="container">

    <h1>Détails de la commande n°<?= (int) $order['id'] ?></h1>

    <p>
        Date :
        <?= htmlspecialchars($order['created_at'] ?? '') ?>
    </p>

    <p>
        Statut :
        <?= htmlspecialchars($order['status'] ?? '') ?>
    </p>

    <h2>Articles commandés</h2>

    <?php if (empty($lines)): ?>

        <p>Aucun article dans cette commande.</p>

    <?php else: ?>

        <?php foreach ($lines as $line): ?>

            <div class="order-line">

                <h3>
                    <?= htmlspecialchars($line['product_name'] ?? 'Vêtement') ?>
                </h3>

                <p>Taille : <?= htmlspecialchars($line['size'] ?? '-') ?></p>

                <p>Couleur : <?= htmlspecialchars($line['color'] ?? '-') ?></p>

                <p>Quantité : <?= (int) $line['quantity'] ?></p>

                <p>
                    Prix unitaire :
                    <?= number_format((float) $line['unit_price'], 0, ',', ' ') ?> Ar
                </p>

                <p>
                    Sous-total :
                    <?= number_format(
                        (float) $line['quantity'] * (float) $line['unit_price'],
                        0,
                        ',',
                        ' '
                    ) ?> Ar
                </p>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <h2>
        Total :
        <?= number_format((float) $order['total'], 0, ',', ' ') ?> Ar
    </h2>

    <a href="/mvc/Flight-MVC/public/orders">Retour à mes commandes</a>

</div>

</body>
</html>