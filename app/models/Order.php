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
        // Lister les commandes avec filtrage et pagination
    public function lister(
        ?string $statut = null,
        ?int $limite = null,
        int $decalage = 0
    ): array {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];

        if ($statut !== null) {
            $sql .= " WHERE status = :status";
            $params[':status'] = $statut;
        }

        $sql .= " ORDER BY created_at DESC";

        if ($limite !== null) {
            $sql .= " LIMIT :limite OFFSET :decalage";
        }

        $stmt = $this->conn->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        if ($limite !== null) {
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->bindValue(':decalage', $decalage, PDO::PARAM_INT);
        }

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Compter les commandes
    public function compter(?string $statut = null): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}";

        if ($statut !== null) {
            $sql .= " WHERE status = :status";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':status' => $statut]);
        } else {
            $stmt = $this->conn->query($sql);
        }

        return (int) $stmt->fetchColumn();
    }

    // Trouver une commande
    public function trouver(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        return $this->getById($id) ?: null;
    }

    // Valider les données d'une commande
    public function valider(array $data): array
    {
        $erreurs = [];

        $userId = $data['user_id'] ?? null;
        $montant = $data['montant'] ?? $data['total'] ?? null;
        $statut = $data['statut'] ?? $data['status'] ?? null;
        $date = $data['date_cmd'] ?? $data['created_at'] ?? null;

        if (!filter_var($userId, FILTER_VALIDATE_INT) || $userId <= 0) {
            $erreurs['user_id'] = 'Identifiant utilisateur invalide.';
        }

        if (
            filter_var($montant, FILTER_VALIDATE_INT) === false ||
            $montant < 0
        ) {
            $erreurs['montant'] = 'Un entier positif ou nul est attendu.';
        }

        $statutsAutorises = [
            'draft',
            'validated',
            'delivered',
            'cancelled'
        ];

        if (!in_array($statut, $statutsAutorises, true)) {
            $erreurs['statut'] = 'Statut invalide.';
        }

        $dateValide = is_string($date)
            && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)
            && DateTime::createFromFormat('!Y-m-d', $date)
                ->format('Y-m-d') === $date;

        if (!$dateValide) {
            $erreurs['date_cmd'] = 'Format AAAA-MM-JJ attendu.';
        }

        return [
            'valide' => empty($erreurs),
            'erreurs' => $erreurs
        ];
    }

    // Créer une commande
    public function creer(array $data): int
    {
        $validation = $this->valider($data);

        if (!$validation['valide']) {
            throw new InvalidArgumentException(
                json_encode($validation['erreurs'])
            );
        }

        $numero = $data['numero'] ?? (
            'API-' . date('YmdHis') . '-' . bin2hex(random_bytes(3))
        );

        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table}
            (numero, user_id, status, total, created_at, updated_at)
            VALUES
            (:numero, :user_id, :status, :total, :date, CURRENT_TIMESTAMP)"
        );

        $stmt->execute([
            ':numero' => $numero,
            ':user_id' => $data['user_id'],
            ':status' => $data['statut'] ?? $data['status'],
            ':total' => $data['montant'] ?? $data['total'],
            ':date' => $data['date_cmd'] ?? $data['created_at']
        ]);

        return (int) $this->conn->lastInsertId();
    }

    // Modifier une commande
    public function modifier(int $id, array $data): bool
    {
        if ($id <= 0) {
            return false;
        }

        $validation = $this->valider($data);

        if (!$validation['valide']) {
            return false;
        }

        $stmt = $this->conn->prepare(
            "UPDATE {$this->table}
             SET user_id = :user_id,
                 status = :status,
                 total = :total,
                 created_at = :date,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id"
        );

        $stmt->execute([
            ':user_id' => $data['user_id'],
            ':status' => $data['statut'] ?? $data['status'],
            ':total' => $data['montant'] ?? $data['total'],
            ':date' => $data['date_cmd'] ?? $data['created_at'],
            ':id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }

    // Supprimer une commande
    public function supprimer(int $id): bool
    {
        if ($id <= 0 || !$this->trouver($id)) {
            return false;
        }

        $stmt = $this->conn->prepare(
            "DELETE FROM {$this->table} WHERE id = :id"
        );

        return $stmt->execute([':id' => $id]);
    }
}
