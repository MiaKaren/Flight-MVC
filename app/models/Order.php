<?php

require_once __DIR__ . '/../../config/database.php';

class Order
{
    private $conn;

    public function __construct()
    {
        $this->conn = (new Database())->connect();
    }

    // Rechercher, filtrer et paginer les commandes
    public function paginate(
        $search = '',
        $status = '',
        $from = '',
        $to = '',
        $page = 1,
        $perPage = 10,
        $userId = null,
        $all = false,
        $direction = 'DESC'
    ) {
        $where = "
            WHERE (
                o.numero LIKE :numero
                OR c.nom LIKE :nom
                OR c.prenom LIKE :prenom
                OR o.statut LIKE :statut_search
            )
        ";

        $params = [
            ':numero' => '%' . $search . '%',
            ':nom' => '%' . $search . '%',
            ':prenom' => '%' . $search . '%',
            ':statut_search' => '%' . $search . '%'
        ];

        if ($status !== '') {
            $where .= " AND o.statut = :status";
            $params[':status'] = $status;
        }

        if ($from !== '') {
            $where .= " AND date(o.date_commande) >= date(:date_from)";
            $params[':date_from'] = $from;
        }

        if ($to !== '') {
            $where .= " AND date(o.date_commande) <= date(:date_to)";
            $params[':date_to'] = $to;
        }

        if (!$all) {
            $where .= " AND o.user_id = :user_id";
            $params[':user_id'] = $userId;
        }

        $base = "
            FROM orders o
            INNER JOIN clients c ON c.id = o.client_id
        ";

        $count = $this->conn->prepare(
            "SELECT COUNT(*) $base $where"
        );

        $count->execute($params);

        $total = (int) $count->fetchColumn();

        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, (int) $page), $pages);

        $direction = strtoupper($direction) === 'ASC' ? 'ASC' : 'DESC';

        $offset = ($page - 1) * $perPage;

        $sql = "
            SELECT
                o.*,
                c.nom AS client_nom,
                c.prenom AS client_prenom
            $base
            $where
            ORDER BY o.date_commande $direction
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->conn->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'pages' => $pages
        ];
    }

    // Récupérer les clients pour le formulaire de commande
    public function clients()
    {
        $stmt = $this->conn->query(
            "SELECT id, nom, prenom
             FROM clients
             ORDER BY nom ASC"
        );

        return $stmt->fetchAll();
    }

    // Créer une commande et ses lignes
    public function create($clientId, $userId, $items)
    {
        if (!is_array($items) || empty($items)) {
            return false;
        }

        try {
            $this->conn->beginTransaction();

            $number = 'CMD-' . date('YmdHis') . '-' . random_int(100, 999);

            $orderStmt = $this->conn->prepare(
                "INSERT INTO orders (numero, client_id, user_id)
                 VALUES (:numero, :client_id, :user_id)"
            );

            $orderStmt->execute([
                ':numero' => $number,
                ':client_id' => $clientId,
                ':user_id' => $userId
            ]);

            $orderId = (int) $this->conn->lastInsertId();

            $total = 0;

            $productStmt = $this->conn->prepare(
                "SELECT prix, stock
                 FROM products
                 WHERE id = :id"
            );

            $stockStmt = $this->conn->prepare(
                "UPDATE products
                 SET stock = stock - :quantity
                 WHERE id = :id
                 AND stock >= :required_stock"
            );

            $itemStmt = $this->conn->prepare(
                "INSERT INTO order_items
                 (order_id, product_id, quantite, prix_unitaire)
                 VALUES (:order_id, :product_id, :quantity, :price)"
            );

            foreach ($items as $productId => $quantity) {
                $productId = filter_var($productId, FILTER_VALIDATE_INT);
                $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

                if (!$productId || !$quantity || $quantity <= 0) {
                    continue;
                }

                $productStmt->execute([':id' => $productId]);
                $product = $productStmt->fetch();

                if (!$product) {
                    throw new Exception('Produit introuvable.');
                }

                $stockStmt->execute([
                    ':quantity' => $quantity,
                    ':id' => $productId,
                    ':required_stock' => $quantity
                ]);

                if ($stockStmt->rowCount() !== 1) {
                    throw new Exception('Stock insuffisant.');
                }

                $price = (float) $product['prix'];

                $itemStmt->execute([
                    ':order_id' => $orderId,
                    ':product_id' => $productId,
                    ':quantity' => $quantity,
                    ':price' => $price
                ]);

                $total += $quantity * $price;
            }

            if ($total <= 0) {
                throw new Exception('La commande ne contient aucun produit.');
            }

            $updateTotal = $this->conn->prepare(
                "UPDATE orders SET total = :total WHERE id = :id"
            );

            $updateTotal->execute([
                ':total' => $total,
                ':id' => $orderId
            ]);

            $this->conn->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            error_log('Erreur création commande : ' . $e->getMessage());

            return false;
        }
    }

    // Modifier le statut d'une commande
    public function updateStatus($id, $status)
    {
        $allowedStatus = [
            'en attente',
            'validée',
            'expédiée',
            'annulée'
        ];

        if (!in_array($status, $allowedStatus, true)) {
            return false;
        }

        $stmt = $this->conn->prepare(
            "UPDATE orders
             SET statut = :status
             WHERE id = :id"
        );

        return $stmt->execute([
            ':status' => $status,
            ':id' => $id
        ]);
    }
}
