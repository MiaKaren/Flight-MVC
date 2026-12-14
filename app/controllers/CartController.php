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

        $variantId = $_POST['variant_id'] ?? 0;
        $quantity = $_POST['quantity'] ?? 1;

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

        $variantId = $_POST['variant_id'] ?? 0;
        $quantity = $_POST['quantity'] ?? 0;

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

        $variantId = $_POST['variant_id'] ?? 0;

        $this->cart->remove($variantId);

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

        $this->cart->clear();

        header('Location: /mvc/Flight-MVC/public/cart');
        exit;
    }
}