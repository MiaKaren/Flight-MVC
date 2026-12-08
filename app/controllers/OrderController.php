<?php

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../securite/Auth.php';

class OrderController
{
    // Afficher les commandes
    public function index()
    {
        Auth::requireRole([
            'utilisateur',
            'gestionnaire',
            'administrateur'
        ]);

        $q = trim($_GET['q'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $from = trim($_GET['from'] ?? '');
        $to = trim($_GET['to'] ?? '');
        $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1;
        $dir = $_GET['dir'] ?? 'DESC';

        if (!in_array($status, ['', 'en attente', 'validée', 'expédiée', 'annulée'], true)) {
            $status = '';
        }

        if ($from !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
            $from = '';
        }

        if ($to !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
            $to = '';
        }

        if ($from !== '' && $to !== '' && $from > $to) {
            $to = '';
        }

        $all = Auth::isManager() || Auth::isAdmin();

        $result = (new Order())->paginate(
            $q,
            $status,
            $from,
            $to,
            $page,
            10,
            $_SESSION['user_id'],
            $all,
            $dir
        );

        $items = $result['items'];
        $total = $result['total'];
        $page = $result['page'];
        $pages = $result['pages'];

        require __DIR__ . '/../views/orders/index.php';
    }

    // Afficher le formulaire de création
    public function create()
    {
        Auth::requireRole([
            'utilisateur',
            'gestionnaire',
            'administrateur'
        ]);

        $model = new Order();

        $clients = $model->clients();
        $products = (new Product())->all();

        require __DIR__ . '/../views/orders/create.php';
    }

    // Enregistrer une commande
    public function store()
    {
        Auth::requireRole([
            'utilisateur',
            'gestionnaire',
            'administrateur'
        ]);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        $clientId = filter_var(
            $_POST['client_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $items = $_POST['quantite'] ?? [];

        if (!$clientId || !is_array($items)) {
            header('Location: /mvc/Flight-MVC/public/orders?error=Informations invalides');
            exit;
        }

        $ok = (new Order())->create(
            $clientId,
            (int) $_SESSION['user_id'],
            $items
        );

        $message = $ok
            ? 'Commande enregistrée avec succès'
            : 'Commande impossible. Vérifiez le client, les produits et les stocks.';

        $type = $ok ? 'success' : 'error';

        header('Location: /mvc/Flight-MVC/public/orders?' . $type . '=' . urlencode($message));
        exit;
    }

    // Modifier le statut d'une commande
    public function updateStatus()
    {
        Auth::requireManager();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $status = $_POST['statut'] ?? '';

        if (!$id) {
            header('Location: /mvc/Flight-MVC/public/orders?error=Identifiant invalide');
            exit;
        }

        $ok = (new Order())->updateStatus($id, $status);

        $message = $ok
            ? 'Statut de la commande modifié'
            : 'Impossible de modifier le statut de la commande';

        $type = $ok ? 'success' : 'error';

        header('Location: /mvc/Flight-MVC/public/orders?' . $type . '=' . urlencode($message));
        exit;
    }
}