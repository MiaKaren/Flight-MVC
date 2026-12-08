<?php

require_once __DIR__ . '/../../config/database.php';

class Category
{
    private $conn;
    private $table = 'categories';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Récupérer les catégories d'un utilisateur
    public function getAllByUser($userId)
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE user_id = :user_id
                ORDER BY nom ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll();
    }

    // Ajouter une catégorie
    public function create($nom, $userId)
    {
        $sql = "INSERT INTO {$this->table} (nom, user_id)
                VALUES (:nom, :user_id)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nom' => $nom,
            ':user_id' => $userId
        ]);
    }

    // Modifier une catégorie
    public function update($id, $nom, $userId)
    {
        $sql = "UPDATE {$this->table}
                SET nom = :nom
                WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nom' => $nom,
            ':id' => $id,
            ':user_id' => $userId
        ]);
    }

    // Supprimer une catégorie
    public function delete($id, $userId)
    {
        $sql = "DELETE FROM {$this->table}
                WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId
        ]);
    }
}