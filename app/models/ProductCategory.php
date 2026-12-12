<?php

require_once __DIR__ . '/../../config/database.php';

class ProductCategory
{
    private $conn;

    public function __construct()
    {
        $this->conn = (new Database())->connect();
    }

    // Récupérer toutes les catégories
    public function all()
    {
        $stmt = $this->conn->query("
            SELECT *
            FROM product_categories
            ORDER BY nom ASC
        ");

        return $stmt->fetchAll();
    }

    // Rechercher une catégorie par son identifiant
    public function find($id)
    {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM product_categories
            WHERE id = :id
        ");

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch();
    }

    // Vérifier si une catégorie existe déjà
    public function exists($nom, $exceptId = null)
    {
        $sql = "
            SELECT COUNT(*)
            FROM product_categories
            WHERE nom = :nom
        ";

        $params = [
            ':nom' => $nom
        ];

        if ($exceptId !== null) {
            $sql .= " AND id != :id";
            $params[':id'] = $exceptId;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    // Ajouter une catégorie
    public function create($nom)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO product_categories (nom)
            VALUES (:nom)
        ");

        return $stmt->execute([
            ':nom' => $nom
        ]);
    }

    // Modifier une catégorie
    public function update($id, $nom)
    {
        $this->conn->beginTransaction();

        try {
            $category = $this->find($id);

            if (!$category) {
                $this->conn->rollBack();
                return false;
            }

            // Modifier le nom dans la table des catégories
            $stmt = $this->conn->prepare("
                UPDATE product_categories
                SET nom = :nom
                WHERE id = :id
            ");

            $stmt->execute([
                ':nom' => $nom,
                ':id' => $id
            ]);

            // Mettre à jour les produits utilisant cette catégorie
            $stmt = $this->conn->prepare("
                UPDATE products
                SET categorie = :nouveauNom
                WHERE categorie = :ancienNom COLLATE NOCASE
            ");

            $stmt->execute([
                ':nouveauNom' => $nom,
                ':ancienNom' => $category['nom']
            ]);

            $this->conn->commit();

            return true;

        } catch (PDOException $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    // Vérifier si une catégorie est utilisée par un produit
    public function isUsed($id)
    {
        $category = $this->find($id);

        if (!$category) {
            return false;
        }

        $stmt = $this->conn->prepare("
            SELECT COUNT(*)
            FROM products
            WHERE categorie = :nom COLLATE NOCASE
        ");

        $stmt->execute([
            ':nom' => $category['nom']
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    // Supprimer une catégorie
    public function delete($id)
    {
        if ($this->isUsed($id)) {
            return false;
        }

        $stmt = $this->conn->prepare("
            DELETE FROM product_categories
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}