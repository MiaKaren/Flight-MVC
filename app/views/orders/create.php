```php
<?php
require_once __DIR__ . '/../../securite/Auth.php';

$baseUrl = '/mvc/Flight-MVC/public';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finaliser ma commande</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/css/style.css">
</head>
<body>

<div class="container">
    <h1>Finaliser ma commande</h1>

    <?php if (isset($_GET['error'])): ?>
        <p class="cart-error">
            <?php if ($_GET['error'] === 'required'): ?>
                Veuillez remplir tous les champs.
            <?php else: ?>
                Impossible de valider la commande. Vérifiez les stocks et réessayez.
            <?php endif; ?>
        </p>
    <?php endif; ?>

    <h2>Récapitulatif de vos articles</h2>

    <?php foreach ($items as $item): ?>
        <div class="order-line">
            <h3><?= htmlspecialchars($item['product_name']) ?></h3>

            <p>Référence : <?= htmlspecialchars($item['product_reference']) ?></p>
            <p>Taille : <?= htmlspecialchars($item['size']) ?></p>
            <p>Couleur : <?= htmlspecialchars($item['color']) ?></p>
            <p>Quantité : <?= (int) $item['quantity'] ?></p>
            <p>
                Prix unitaire :
                <?= number_format((float) $item['price'], 0, ',', ' ') ?> Ar
            </p>
            <p>
                Sous-total :
                <?= number_format((float) $item['subtotal'], 0, ',', ' ') ?> Ar
            </p>
        </div>
    <?php endforeach; ?>

    <h2>
        Total à payer :
        <?= number_format((float) $total, 0, ',', ' ') ?> Ar
    </h2>

    <h2>Informations de livraison</h2>

    <form action="<?= $baseUrl ?>/orders/store" method="POST">
        <?= Auth::csrfField() ?>

        <div class="form-group">
            <label for="adresse_livraison">Adresse de livraison</label>
            <textarea
                id="adresse_livraison"
                name="adresse_livraison"
                rows="3"
                required
            ></textarea>
        </div>

        <div class="form-group">
            <label for="telephone_livraison">Téléphone</label>
            <input
                type="tel"
                id="telephone_livraison"
                name="telephone_livraison"
                required
            >
        </div>

        <button type="submit" class="btn-primary">
            Confirmer ma commande
        </button>
    </form>

    <p>
        <a href="<?= $baseUrl ?>/cart">Retour au panier</a>
    </p>
</div>

</body>
</html>
```