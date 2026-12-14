<?php

class Order
{
    private $conn;
    private $table = 'orders';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Récupérer les commandes d'un utilisateur
    public function getByUser($userId)
    {
        $sql = "SELECT *
                FROM {$this->table}
                WHERE user_id = :user_id
                ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll();
    }
    // Récupérer toutes les commandes pour le gestionnaire
    public function getAll()
    {
        $sql = "SELECT orders.*, users.nom, users.prenom, users.email
            FROM {$this->table}
            INNER JOIN users ON orders.user_id = users.id
            ORDER BY orders.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Récupérer une commande appartenant à un utilisateur
    public function getByIdAndUser($orderId, $userId)
    {
        $sql = "SELECT *
                FROM {$this->table}
                WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':id' => $orderId,
            ':user_id' => $userId
        ]);

        return $stmt->fetch();
    }
    public function getById($orderId)
{
    $sql = "SELECT * FROM {$this->table} WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([':id' => $orderId]);

    return $stmt->fetch();
}

    // Modifier le statut d'une commande
    public function updateStatus($orderId, $status)
    {
        $allowedStatuses = [
            'draft',
            'validated',
            'delivered',
            'cancelled'
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            return false;
        }

        $sql = "UPDATE {$this->table}
                SET status = :status,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':status' => $status,
            ':id' => $orderId
        ]);
    }
    // Recalculer le total d'une commande
    public function updateTotal($orderId)
    {
        $orderLine = new OrderLine();
        $total = $orderLine->getTotalByOrder($orderId);

        $sql = "UPDATE {$this->table}
            SET total = :total,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':total' => $total,
            ':id' => $orderId
        ]);
    }
}
