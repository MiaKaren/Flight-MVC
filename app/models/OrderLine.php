<?php

require_once __DIR__ . '/../../config/database.php';

class OrderLine
{
    private $conn;
    private $table = 'order_lines';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Récupérer toutes les lignes d'une commande
    public function getByOrder($orderId)
    {
        $sql = "SELECT *
                FROM {$this->table}
                WHERE order_id = :order_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':order_id' => $orderId]);

        return $stmt->fetchAll();
    }

    // Ajouter un vêtement à une commande
    public function create($data)
    {
        $sql = "INSERT INTO {$this->table}
                (order_id, product_id, variant_id, product_name,
                 size, color, quantity, unit_price)
                VALUES
                (:order_id, :product_id, :variant_id, :product_name,
                 :size, :color, :quantity, :unit_price)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':order_id' => $data['order_id'],
            ':product_id' => $data['product_id'],
            ':variant_id' => $data['variant_id'],
            ':product_name' => $data['product_name'],
            ':size' => $data['size'],
            ':color' => $data['color'],
            ':quantity' => $data['quantity'],
            ':unit_price' => $data['unit_price']
        ]);
    }

    // Supprimer toutes les lignes d'une commande
    public function deleteByOrder($orderId)
    {
        $sql = "DELETE FROM {$this->table}
                WHERE order_id = :order_id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':order_id' => $orderId]);
    }

    // Calculer le total des lignes d'une commande
    public function getTotalByOrder($orderId)
    {
        $sql = "SELECT COALESCE(SUM(quantity * unit_price), 0)
                FROM {$this->table}
                WHERE order_id = :order_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':order_id' => $orderId]);

        return (float) $stmt->fetchColumn();
    }
}
