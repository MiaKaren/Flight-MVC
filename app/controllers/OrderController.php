```php
<?php

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/OrderLine.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../securite/Auth.php';

class OrderController
{
    private $order;
    private $orderLine;
    private $cart;

    public function __construct()
    {
        $this->order = new Order();
        $this->orderLine = new OrderLine();
        $this->cart = new Cart();
    }

    // Afficher les commandes du client
    public function index()
    {
        Auth::requireLogin();

        $orders = $this->order->getByUser($_SESSION['user_id']);
        $totalCommandes = count($orders);

        require __DIR__ . '/../views/orders/index.php';
    }

    // Afficher le formulaire de commande
    public function create()
    {
        Auth::requireLogin();

        $items = $this->cart->getDetailedItems();
        $total = $this->cart->getTotal();

        if (empty($items)) {
            header('Location: /mvc/Flight-MVC/public/cart?error=empty');
            exit;
        }

        require __DIR__ . '/../views/orders/create.php';
    }

    // Enregistrer et valider la commande
    public function store()
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/cart');
            exit;
        }

        $adresse = trim($_POST['adresse_livraison'] ?? '');
        $telephone = trim($_POST['telephone_livraison'] ?? '');

        if ($adresse === '' || $telephone === '') {
            header('Location: /mvc/Flight-MVC/public/orders/create?error=required');
            exit;
        }

        $items = $this->cart->getDetailedItems();

        if (empty($items)) {
            header('Location: /mvc/Flight-MVC/public/cart?error=empty');
            exit;
        }

        $db = (new Database())->connect();

        try {
            $db->beginTransaction();

            // Vérifier les stocks avant toute insertion
            foreach ($items as $item) {
                $stmt = $db->prepare(
                    "SELECT stock FROM product_variants WHERE id = :id"
                );
                $stmt->execute([':id' => $item['variant_id']]);
                $stock = $stmt->fetchColumn();

                if ($stock === false || $stock < $item['quantity']) {
                    throw new Exception(
                        'Stock insuffisant pour ' . $item['product_name']
                    );
                }
            }

            $numero = 'CMD-' . date('YmdHis') . '-' . $_SESSION['user_id'];
            $total = 0;

            foreach ($items as $item) {
                $total += $item['quantity'] * $item['price'];
            }

            // Créer la commande
            $stmt = $db->prepare(
                "INSERT INTO orders
                (numero, user_id, status, total, adresse_livraison,
                 telephone_livraison, created_at, updated_at)
                VALUES
                (:numero, :user_id, 'validated', :total, :adresse,
                 :telephone, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)"
            );

            $stmt->execute([
                ':numero' => $numero,
                ':user_id' => $_SESSION['user_id'],
                ':total' => $total,
                ':adresse' => $adresse,
                ':telephone' => $telephone
            ]);

            $orderId = (int) $db->lastInsertId();

            // Enregistrer les lignes et diminuer les stocks
            foreach ($items as $item) {
                $stmt = $db->prepare(
                    "INSERT INTO order_lines
                    (order_id, product_id, variant_id, product_name,
                     size, color, quantity, unit_price)
                    VALUES
                    (:order_id, :product_id, :variant_id, :product_name,
                     :size, :color, :quantity, :unit_price)"
                );

                $stmt->execute([
                    ':order_id' => $orderId,
                    ':product_id' => $item['product_id'],
                    ':variant_id' => $item['variant_id'],
                    ':product_name' => $item['product_name'],
                    ':size' => $item['size'],
                    ':color' => $item['color'],
                    ':quantity' => $item['quantity'],
                    ':unit_price' => $item['price']
                ]);

                $stmt = $db->prepare(
                    "UPDATE product_variants
                     SET stock = stock - :quantity
                     WHERE id = :id AND stock >= :quantity"
                );

                $stmt->execute([
                    ':quantity' => $item['quantity'],
                    ':id' => $item['variant_id']
                ]);

                if ($stmt->rowCount() !== 1) {
                    throw new Exception('Le stock a changé. Réessayez.');
                }
            }

            $db->commit();

            $this->cart->clear();

            header(
                'Location: /mvc/Flight-MVC/public/orders/show?id=' . $orderId
            );
            exit;

        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            error_log('Erreur commande : ' . $e->getMessage());

            header('Location: /mvc/Flight-MVC/public/orders/create?error=stock');
            exit;
        }
    }
    // Afficher toutes les commandes pour le gestionnaire
    public function manage()
    {
        Auth::requireManager();

        $orders = $this->order->getAll();

        require_once __DIR__ . '/../views/orders/manage.php';
    }

    // Afficher les détails d'une commande appartenant au client
    public function show()
    {
        Auth::requireLogin();

        $orderId = (int) ($_GET['id'] ?? 0);

        if (Auth::hasRole(['gestionnaire', 'administrateur'])) {
            $order = $this->order->getById($orderId);
        } else {
            $order = $this->order->getByIdAndUser(
                $orderId,
                $_SESSION['user_id']
            );
        }

        if (!$order) {
            http_response_code(403);
            die("Vous ne pouvez pas accéder à cette commande.");
        }

        $lines = $this->orderLine->getByOrder($orderId);

        require __DIR__ . '/../views/orders/show.php';
    }

    // Modification du statut réservée au gestionnaire
    public function updateStatus()
    {
        Auth::requireManager();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/orders');
            exit;
        }

        $orderId = (int) ($_POST['order_id'] ?? 0);
        $newStatus = $_POST['status'] ?? '';

        $allowed = ['validated', 'delivered', 'cancelled'];

        if ($orderId <= 0 || !in_array($newStatus, $allowed, true)) {
            header('Location: /mvc/Flight-MVC/public/orders?error=invalid');
            exit;
        }

        // Récupérer la commande avant modification
        $order = $this->order->getById($orderId);

        if (!$order) {
            header('Location: /mvc/Flight-MVC/public/orders?error=notfound');
            exit;
        }

        $oldStatus = $order['status'];

        // Éviter les changements inutiles
        if ($oldStatus === $newStatus) {
            header('Location: /mvc/Flight-MVC/public/orders?error=same');
            exit;
        }

        // Vérifier les transitions autorisées
        $transitions = [
            'draft' => ['validated', 'cancelled'],
            'validated' => ['delivered', 'cancelled']
        ];

        if (
            !isset($transitions[$oldStatus]) ||
            !in_array($newStatus, $transitions[$oldStatus], true)
        ) {
            header('Location: /mvc/Flight-MVC/public/orders?error=transition');
            exit;
        }

        if ($this->order->updateStatus($orderId, $newStatus)) {

            // Enregistrer le changement dans l'historique
            $database = new Database();
            $conn = $database->connect();

            $sql = "INSERT INTO order_status_history
                (order_id, ancien_statut, nouveau_statut, user_id)
                VALUES (:order_id, :ancien, :nouveau, :user_id)";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':order_id' => $orderId,
                ':ancien' => $oldStatus,
                ':nouveau' => $newStatus,
                ':user_id' => $_SESSION['user_id']
            ]);

            header('Location: /mvc/Flight-MVC/public/orders?success=updated');
        } else {
            header('Location: /mvc/Flight-MVC/public/orders?error=update');
        }

        exit;
    }

}
