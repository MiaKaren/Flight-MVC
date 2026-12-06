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
                (nom, prenom, email, password)
                VALUES (:nom, :prenom, :email, :password)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT)
        ]);
    }
    // Modifier le mot de passe d'un utilisateur
public function updatePassword($userId, $password)
{
    $sql = "UPDATE users SET password = :password WHERE id = :id";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':password' => password_hash($password, PASSWORD_DEFAULT),
        ':id' => $userId
    ]);
}
// Vérifier le mot de passe actuel d'un utilisateur
public function verifyPassword($userId, $password)
{
    $user = $this->findById($userId);

    if (!$user) {
        return false;
    }

    return password_verify($password, $user['password']);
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
    // Modifier les informations d'un utilisateur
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
}