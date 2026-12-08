<?php

require_once __DIR__ . '/../../config/database.php';

class PasswordReset
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Enregistrer une demande de réinitialisation
    public function create($userId, $tokenHash, $expiresAt)
    {
        $sql = "
            INSERT INTO password_resets
            (user_id, token_hash, expires_at)
            VALUES
            (:user_id, :token_hash, :expires_at)
        ";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId,
            ':token_hash' => $tokenHash,
            ':expires_at' => $expiresAt
        ]);
    }

    // Rechercher un jeton encore valide
    public function findValidToken($tokenHash)
    {
        $sql = "
            SELECT *
            FROM password_resets
            WHERE token_hash = :token_hash
            AND expires_at > CURRENT_TIMESTAMP
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':token_hash' => $tokenHash
        ]);

        return $stmt->fetch();
    }

    // Supprimer une demande de réinitialisation
    public function deleteByUserId($userId)
    {
        $sql = "
            DELETE FROM password_resets
            WHERE user_id = :user_id
        ";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId
        ]);
    }
}