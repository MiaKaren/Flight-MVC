<?php

require_once __DIR__ . '/../../config/database.php';

class Administration
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Récupérer tous les utilisateurs
    public function getAllUsers()
    {
        $sql = "SELECT id, nom, prenom, email, role
                FROM users
                ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Modifier le rôle d'un utilisateur
    public function updateRole($id, $role)
    {
        $sql = "UPDATE users
                SET role = :role
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':role' => $role,
            ':id' => $id
        ]);
    }
}