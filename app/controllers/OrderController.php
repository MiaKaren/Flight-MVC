<?php

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/OrderLine.php';
require_once __DIR__ . '/../securite/Auth.php';

class OrderController
{
    private $order;
    private $orderLine;

    public function __construct()
    {
        $this->order = new Order();
        $this->orderLine = new OrderLine();
    }

    // Afficher les commandes de l'utilisateur connecté
    public function index()
    {
        Auth::requireLogin();

        $orders = $this->order->getByUser($_SESSION['user_id']);

        require __DIR__ . '/../views/orders/index.php';
    }

    // Afficher les détails d'une commande
    public function show()
    {
        Auth::requireLogin();

        $orderId = (int) ($_GET['id'] ?? 0);

        $order = $this->order->getByIdAndUser(
            $orderId,
            $_SESSION['user_id']
        );

        if (!$order) {
            http_response_code(404);
            die('Commande introuvable.');
        }

        $lines = $this->orderLine->getByOrder($orderId);

        require __DIR__ . '/../views/orders/show.php';
    }
}