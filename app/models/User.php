<?php

require_once __DIR__ . '/../../config/database.php';

class User
{
    private $conn;
    private $table = 'users';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Inscrire un nouvel utilisateur
    public function register($nom, $prenom, $email, $password)
    {
        $sql = "INSERT INTO {$this->table}
                (nom, prenom, email, password, role)
                VALUES (:nom, :prenom, :email, :password, :role)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':role' => 'utilisateur'
        ]);
    }

    // Rechercher un utilisateur par son email
    public function findByEmail($email)
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);

        return $stmt->fetch();
    }

    // Rechercher un utilisateur par son identifiant
    public function findById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // Modifier le mot de passe d'un utilisateur
    public function updatePassword($userId, $password)
    {
        $sql = "UPDATE {$this->table}
                SET password = :password
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':id' => $userId
        ]);
    }

    // Vérifier le mot de passe actuel
    public function verifyPassword($userId, $password)
    {
        $user = $this->findById($userId);

        if (!$user) {
            return false;
        }

        return password_verify($password, $user['password']);
    }

    // Modifier les informations personnelles
    public function update($id, $nom, $prenom, $email)
    {
        $sql = "UPDATE {$this->table}
                SET nom = :nom,
                    prenom = :prenom,
                    email = :email
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':id' => $id
        ]);
    }

    // Modifier le rôle d'un utilisateur
    public function updateRole($id, $role)
    {
        $rolesAutorises = [
            'utilisateur',
            'gestionnaire',
            'administrateur'
        ];

        if (!in_array($role, $rolesAutorises, true)) {
            return false;
        }

        $sql = "UPDATE {$this->table}
                SET role = :role
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':role' => $role,
            ':id' => $id
        ]);
    }

    // Activer ou désactiver un compte
    public function updateStatus($id, $isActive)
    {
        $sql = "UPDATE {$this->table}
                SET is_active = :is_active
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':is_active' => $isActive ? 1 : 0,
            ':id' => $id
        ]);
    }

    // Récupérer tous les utilisateurs
    public function getAll()
    {
        $sql = "SELECT id, nom, prenom, email, role, is_active
                FROM {$this->table}
                ORDER BY nom ASC";

        return $this->conn->query($sql)->fetchAll();
    }
}