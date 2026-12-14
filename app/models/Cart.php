<?php

require_once __DIR__ . '/../../config/database.php';

class Cart
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    // Récupérer le panier depuis la session
    public function getItems()
    {
        return $_SESSION['cart'] ?? [];
    }

    // Vérifier l'existence d'une variante et récupérer son stock
    private function getVariantStock($variantId)
    {
        $sql = "SELECT stock FROM product_variants WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $variantId]);

        return $stmt->fetchColumn();
    }

    // Ajouter un produit au panier
    public function add($variantId, $quantity = 1)
    {
        $variantId = (int) $variantId;
        $quantity = (int) $quantity;

        if ($variantId <= 0 || $quantity <= 0) {
            return false;
        }

        $stock = $this->getVariantStock($variantId);

        if ($stock === false || $stock <= 0) {
            return false;
        }

        $currentQuantity = $_SESSION['cart'][$variantId] ?? 0;

        if (($currentQuantity + $quantity) > $stock) {
            return false;
        }

        $_SESSION['cart'][$variantId] = $currentQuantity + $quantity;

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

        $stock = $this->getVariantStock($variantId);

        if ($stock === false || $quantity > $stock) {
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
        $_SESSION['cart'] = [];

        return true;
    }

    // Récupérer les informations complètes des articles
    public function getDetailedItems()
    {
        $cart = $this->getItems();

        if (empty($cart)) {
            return [];
        }

        $sql = "
            SELECT
                pv.id AS variant_id,
                p.id AS product_id,
                p.nom AS product_name,
                p.reference AS product_reference,
                p.categorie AS category,
                p.prix AS price,
                pv.taille AS size,
                pv.couleur AS color,
                pv.stock AS stock
            FROM product_variants pv
            INNER JOIN products p ON p.id = pv.product_id
            WHERE pv.id = :variant_id
        ";

        $stmt = $this->conn->prepare($sql);

        $items = [];

        foreach ($cart as $variantId => $quantity) {
            $stmt->execute([
                ':variant_id' => $variantId
            ]);

            $product = $stmt->fetch();

            if (!$product) {
                continue;
            }

            $product['quantity'] = (int) $quantity;
            $product['subtotal'] = $product['price'] * $quantity;

            $items[] = $product;
        }

        return $items;
    }

    // Calculer le nombre total d'articles
    public function getCount()
    {
        return array_sum($this->getItems());
    }

    // Calculer le montant total du panier
    public function getTotal()
    {
        $total = 0;

        foreach ($this->getDetailedItems() as $item) {
            $total += $item['subtotal'];
        }

        return $total;
    }
}