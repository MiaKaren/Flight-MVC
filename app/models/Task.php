<?php

require_once __DIR__ . '/../../config/database.php';

class Task
{
    private $conn;
    private $table = 'tasks';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Récupérer toutes les tâches d'un utilisateur
    public function getAllByUser($userId)
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE user_id = :user_id
                AND deleted_at IS NULL
                ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll();
    }
    // Récupérer toutes les tâches (administrateur)
public function getAll()
{
    $sql = "SELECT * FROM {$this->table}
            WHERE deleted_at IS NULL
            ORDER BY created_at DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}

    // Ajouter une tâche
    public function create($data)
    {
        $sql = "INSERT INTO {$this->table}
                (titre, description, priorite, statut, date_limite, user_id, category_id)
                VALUES
                (:titre, :description, :priorite, :statut, :date_limite, :user_id, :category_id)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':titre' => $data['titre'],
            ':description' => $data['description'],
            ':priorite' => $data['priorite'],
            ':statut' => $data['statut'],
            ':date_limite' => $data['date_limite'] ?: null,
            ':user_id' => $data['user_id'],
            ':category_id' => $data['category_id'] ?: null
        ]);
    }

    // Récupérer une tâche par son identifiant
    public function findById($id, $userId)
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE id = :id
                AND user_id = :user_id
                AND deleted_at IS NULL";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId
        ]);

        return $stmt->fetch();
    }

    // Modifier une tâche
    public function update($id, $userId, $data)
    {
        $sql = "UPDATE {$this->table}
                SET titre = :titre,
                    description = :description,
                    priorite = :priorite,
                    statut = :statut,
                    date_limite = :date_limite,
                    category_id = :category_id
                WHERE id = :id
                AND user_id = :user_id
                AND deleted_at IS NULL";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':titre' => $data['titre'],
            ':description' => $data['description'],
            ':priorite' => $data['priorite'],
            ':statut' => $data['statut'],
            ':date_limite' => $data['date_limite'] ?: null,
            ':category_id' => $data['category_id'] ?: null,
            ':id' => $id,
            ':user_id' => $userId
        ]);
    }

    // Supprimer une tâche (corbeille)
    public function delete($id, $userId)
    {
        $sql = "UPDATE {$this->table}
                SET deleted_at = CURRENT_TIMESTAMP
                WHERE id = :id
                AND user_id = :user_id
                AND deleted_at IS NULL";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId
        ]);
    }

    // Récupérer les tâches supprimées
    public function getTrash($userId)
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE user_id = :user_id
                AND deleted_at IS NOT NULL
                ORDER BY deleted_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll();
    }

    // Restaurer une tâche depuis la corbeille
    public function restore($id, $userId)
    {
        $sql = "UPDATE {$this->table}
                SET deleted_at = NULL
                WHERE id = :id
                AND user_id = :user_id
                AND deleted_at IS NOT NULL";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId
        ]);
    }

    // Supprimer définitivement une tâche
    public function forceDelete($id, $userId)
    {
        $sql = "DELETE FROM {$this->table}
                WHERE id = :id
                AND user_id = :user_id
                AND deleted_at IS NOT NULL";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId
        ]);
    }
    // Récupérer les variantes disponibles d'un produit
public function getVariants($productId)
{
    $sql = "
        SELECT id, taille, couleur, stock
        FROM product_variants
        WHERE product_id = :product_id
        AND stock > 0
        ORDER BY taille, couleur
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute([
        ':product_id' => $productId
    ]);

    return $stmt->fetchAll();
}
}