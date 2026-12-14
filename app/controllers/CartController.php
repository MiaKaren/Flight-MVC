<?php

require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../securite/Auth.php';

class CartController
{
    private $cart;

    public function __construct()
    {
        $this->cart = new Cart();
    }

    // Vérifier un identifiant ou une quantité positive
    private function isPositiveInteger($value)
    {
        return filter_var(
            $value,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        ) !== false;
    }

    // Afficher le panier
    public function index()
    {
        $items = $this->cart->getDetailedItems();
        $total = $this->cart->getTotal();
        $totalArticles = $this->cart->getCount();

        require __DIR__ . '/../views/cart/index.php';
    }

    // Ajouter un produit
    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/products');
            exit;
        }

        Auth::requireValidCsrf();

        $variantId = $_POST['variant_id'] ?? null;
        $quantity = $_POST['quantity'] ?? 1;

        if (
            !is_scalar($variantId) ||
            !is_scalar($quantity) ||
            !$this->isPositiveInteger($variantId) ||
            !$this->isPositiveInteger($quantity)
        ) {
            header('Location: /mvc/Flight-MVC/public/products?error=invalid');
            exit;
        }

        $variantId = (int) $variantId;
        $quantity = (int) $quantity;

        if ($this->cart->add($variantId, $quantity)) {
            header('Location: /mvc/Flight-MVC/public/cart');
        } else {
            header('Location: /mvc/Flight-MVC/public/products?error=stock');
        }

        exit;
    }

    // Modifier la quantité
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/cart');
            exit;
        }

        Auth::requireValidCsrf();

        $variantId = $_POST['variant_id'] ?? null;
        $quantity = $_POST['quantity'] ?? null;

        if (
            !is_scalar($variantId) ||
            !is_scalar($quantity) ||
            !$this->isPositiveInteger($variantId) ||
            !$this->isPositiveInteger($quantity)
        ) {
            header('Location: /mvc/Flight-MVC/public/cart?error=invalid');
            exit;
        }

        $variantId = (int) $variantId;
        $quantity = (int) $quantity;

        if (!$this->cart->update($variantId, $quantity)) {
            header('Location: /mvc/Flight-MVC/public/cart?error=stock');
            exit;
        }

        header('Location: /mvc/Flight-MVC/public/cart');
        exit;
    }

    // Supprimer un article
    public function remove()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/cart');
            exit;
        }

        Auth::requireValidCsrf();

        $variantId = $_POST['variant_id'] ?? null;

        if (
            !is_scalar($variantId) ||
            !$this->isPositiveInteger($variantId)
        ) {
            header('Location: /mvc/Flight-MVC/public/cart?error=invalid');
            exit;
        }

        $this->cart->remove((int) $variantId);

        header('Location: /mvc/Flight-MVC/public/cart');
        exit;
    }

    // Vider le panier
    public function clear()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/cart');
            exit;
        }

        Auth::requireValidCsrf();

        $this->cart->clear();

        header('Location: /mvc/Flight-MVC/public/cart');
        exit;
    }
}