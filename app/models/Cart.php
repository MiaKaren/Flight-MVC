<?php

class Cart
{
    // Récupérer le panier depuis la session
    public function getItems()
    {
        return $_SESSION['cart'] ?? [];
    }

    // Ajouter un produit au panier
    public function add($variantId, $quantity = 1)
    {
        $variantId = (int) $variantId;
        $quantity = (int) $quantity;

        if ($variantId <= 0 || $quantity <= 0) {
            return false;
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (!isset($_SESSION['cart'][$variantId])) {
            $_SESSION['cart'][$variantId] = 0;
        }

        $_SESSION['cart'][$variantId] += $quantity;

        return true;
    }

    // Modifier la quantité d'un article
    public function update($variantId, $quantity)
    {
        $variantId = (int) $variantId;
        $quantity = (int) $quantity;

        if ($quantity <= 0) {
            return $this->remove($variantId);
        }

        if (!isset($_SESSION['cart'][$variantId])) {
            return false;
        }

        $_SESSION['cart'][$variantId] = $quantity;

        return true;
    }

    // Supprimer un article
    public function remove($variantId)
    {
        unset($_SESSION['cart'][(int) $variantId]);

        return true;
    }

    // Vider le panier
    public function clear()
    {
        unset($_SESSION['cart']);

        return true;
    }

    // Compter les articles
    public function getCount()
    {
        return array_sum($this->getItems());
    }
}
