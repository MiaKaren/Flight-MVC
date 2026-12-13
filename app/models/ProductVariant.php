<?php

require_once __DIR__ . '/../../config/database.php';

class ProductVariant
{
    private $conn;

    public function __construct()
    {
        $this->conn = (new Database())->connect();
    }

    // Vérifier qu'un produit appartient à la catégorie Vêtements
    public function isClothingProduct($productId)
    {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*)
            FROM products p
            INNER JOIN product_categories pc
                ON pc.nom = p.categorie COLLATE NOCASE
            WHERE p.id = :product_id
            AND pc.nom = 'Vêtements' COLLATE NOCASE
        ");

        $stmt->execute([
            ':product_id' => $productId
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    // Récupérer les vêtements pouvant avoir des variantes
    public function getClothingProducts()
    {
        $stmt = $this->conn->query("
            SELECT p.id, p.nom, p.reference, p.stock
            FROM products p
            INNER JOIN product_categories pc
                ON pc.nom = p.categorie COLLATE NOCASE
            WHERE pc.nom = 'Vêtements' COLLATE NOCASE
            ORDER BY p.nom ASC
        ");

        return $stmt->fetchAll();
    }

    // Récupérer toutes les variantes d'un vêtement
    public function getByProduct($productId)
    {
        if (!$this->isClothingProduct($productId)) {
            return [];
        }

        $stmt = $this->conn->prepare("
            SELECT id, product_id, taille, couleur, stock
            FROM product_variants
            WHERE product_id = :product_id
            ORDER BY taille ASC, couleur ASC
        ");

        $stmt->execute([
            ':product_id' => $productId
        ]);

        return $stmt->fetchAll();
    }

    // Rechercher une variante par son identifiant
    public function find($id)
    {
        $stmt = $this->conn->prepare("
            SELECT
                pv.id,
                pv.product_id,
                pv.taille,
                pv.couleur,
                pv.stock,
                p.nom AS product_nom,
                p.categorie
            FROM product_variants pv
            INNER JOIN products p
                ON p.id = pv.product_id
            WHERE pv.id = :id
        ");

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch();
    }

    // Ajouter une variante
    public function create($productId, $taille, $couleur, $stock)
    {
        if (!$this->isClothingProduct($productId)) {
            return false;
        }

        $stmt = $this->conn->prepare("
            INSERT INTO product_variants
            (product_id, taille, couleur, stock)
            VALUES
            (:product_id, :taille, :couleur, :stock)
        ");

        return $stmt->execute([
            ':product_id' => $productId,
            ':taille' => $taille,
            ':couleur' => $couleur,
            ':stock' => $stock
        ]);
    }

    // Modifier une variante sans changer son produit
    public function update($id, $taille, $couleur, $stock)
    {
        $variant = $this->find($id);

        if (!$variant) {
            return false;
        }

        if (!$this->isClothingProduct($variant['product_id'])) {
            return false;
        }

        $stmt = $this->conn->prepare("
            UPDATE product_variants
            SET taille = :taille,
                couleur = :couleur,
                stock = :stock
            WHERE id = :id
        ");

        return $stmt->execute([
            ':taille' => $taille,
            ':couleur' => $couleur,
            ':stock' => $stock,
            ':id' => $id
        ]);
    }

    // Supprimer une variante
    public function delete($id)
    {
        $variant = $this->find($id);

        if (!$variant) {
            return false;
        }

        if (!$this->isClothingProduct($variant['product_id'])) {
            return false;
        }

        $stmt = $this->conn->prepare("
            DELETE FROM product_variants
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}
