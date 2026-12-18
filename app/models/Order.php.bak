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

    // Récupérer une commande par son identifiant
    public function getById($orderId)
    {
        $sql = "SELECT *
                FROM {$this->table}
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $orderId]);

        return $stmt->fetch();
    }

    // Modifier le statut, gérer le stock et enregistrer l'historique
    // dans une seule transaction
    public function updateStatus($orderId, $status, $userId)
    {
        $allowedStatuses = [
            'draft',
            'validated',
            'delivered',
            'cancelled'
        ];

        if (
            !is_numeric($orderId) ||
            (int) $orderId <= 0 ||
            !in_array($status, $allowedStatuses, true) ||
            !is_numeric($userId) ||
            (int) $userId <= 0
        ) {
            return false;
        }

        try {
            $this->conn->beginTransaction();

            // Récupérer et verrouiller logiquement la commande
            $stmt = $this->conn->prepare(
                "SELECT status
                 FROM {$this->table}
                 WHERE id = :id"
            );

            $stmt->execute([':id' => (int) $orderId]);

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

            // En cas d'annulation d'une commande validée,
            // restituer les quantités au stock
            if ($oldStatus === 'validated' && $status === 'cancelled') {

                $stmt = $this->conn->prepare(
                    "SELECT variant_id, quantity
                     FROM order_lines
                     WHERE order_id = :order_id"
                );

                $stmt->execute([':order_id' => (int) $orderId]);

                $lines = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (empty($lines)) {
                    throw new Exception("Aucune ligne de commande trouvée.");
                }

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

            // Modifier le statut uniquement si l'ancien statut
            // correspond toujours à celui récupéré
            $stmt = $this->conn->prepare(
                "UPDATE {$this->table}
                 SET status = :status,
                     updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id AND status = :old_status"
            );

            $stmt->execute([
                ':status' => $status,
                ':id' => (int) $orderId,
                ':old_status' => $oldStatus
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new Exception("La commande a déjà été modifiée.");
            }

            // Enregistrer l'historique
            $stmt = $this->conn->prepare(
                "INSERT INTO order_status_history
                 (order_id, ancien_statut, nouveau_statut, user_id)
                 VALUES (:order_id, :ancien, :nouveau, :user_id)"
            );

            $stmt->execute([
                ':order_id' => (int) $orderId,
                ':ancien' => $oldStatus,
                ':nouveau' => $status,
                ':user_id' => (int) $userId
            ]);

            $this->conn->commit();

            return true;

        } catch (Throwable $e) {

            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            error_log('Erreur modification commande : ' . $e->getMessage());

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
