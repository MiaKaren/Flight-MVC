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

    public function updateStatus($orderId, $status, $userId)
{
    $allowedStatuses = ['draft', 'validated', 'delivered', 'cancelled'];

    if (
        $orderId <= 0 ||
        !in_array($status, $allowedStatuses, true) ||
        $userId <= 0
    ) {
        return false;
    }

    try {
        $this->conn->beginTransaction();

        // Récupérer le statut actuel
        $stmt = $this->conn->prepare(
            "SELECT status FROM {$this->table} WHERE id = :id"
        );
        $stmt->execute([':id' => $orderId]);

        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            throw new Exception("Commande introuvable.");
        }

        $oldStatus = $order['status'];

        // Vérifier les transitions autorisées
        $transitions = [
            'draft' => ['validated', 'cancelled'],
            'validated' => ['delivered', 'cancelled']
        ];

        if (
            !isset($transitions[$oldStatus]) ||
            !in_array($status, $transitions[$oldStatus], true)
        ) {
            throw new Exception("Transition non autorisée.");
        }

        // Restituer le stock uniquement en cas d'annulation
        if ($oldStatus === 'validated' && $status === 'cancelled') {

            $stmt = $this->conn->prepare(
                "SELECT variant_id, quantity
                 FROM order_lines
                 WHERE order_id = :order_id"
            );

            $stmt->execute([':order_id' => $orderId]);
            $lines = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($lines as $line) {
                $restore = $this->conn->prepare(
                    "UPDATE product_variants
                     SET stock = stock + :quantity
                     WHERE id = :variant_id"
                );

                $restore->execute([
                    ':quantity' => (int) $line['quantity'],
                    ':variant_id' => (int) $line['variant_id']
                ]);

                if ($restore->rowCount() !== 1) {
                    throw new Exception("Variante introuvable.");
                }
            }
        }

        // Modifier le statut
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table}
             SET status = :status,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id"
        );

        $stmt->execute([
            ':status' => $status,
            ':id' => $orderId
        ]);

        // Enregistrer l'historique dans la même transaction
        $stmt = $this->conn->prepare(
            "INSERT INTO order_status_history
             (order_id, ancien_statut, nouveau_statut, user_id)
             VALUES (:order_id, :ancien, :nouveau, :user_id)"
        );

        $stmt->execute([
            ':order_id' => $orderId,
            ':ancien' => $oldStatus,
            ':nouveau' => $status,
            ':user_id' => $userId
        ]);

        $this->conn->commit();

        return true;

    } catch (Exception $e) {

        if ($this->conn->inTransaction()) {
            $this->conn->rollBack();
        }

        return false;
    }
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
