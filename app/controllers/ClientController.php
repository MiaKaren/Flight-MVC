<?php

require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../securite/Auth.php';

class ClientController
{
    // Afficher les clients
    public function index()
    {
        Auth::requireRole([
            'utilisateur',
            'gestionnaire',
            'administrateur'
        ]);

        $q = trim($_GET['q'] ?? '');
        $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1;
        $sort = $_GET['sort'] ?? 'nom';
        $dir = $_GET['dir'] ?? 'ASC';

        $model = new Client();

        $result = $model->paginate($q, $page, 10, $sort, $dir);

        $items = $result['items'];
        $total = $result['total'];
        $page = $result['page'];
        $pages = $result['pages'];

        require __DIR__ . '/../views/clients/index.php';
    }

    // Formulaire d'ajout
    public function create()
    {
        Auth::requireManager();

        $client = null;

        require __DIR__ . '/../views/clients/form.php';
    }

    // Formulaire de modification
    public function edit()
    {
        Auth::requireManager();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        $client = $id ? (new Client())->find($id) : false;

        if (!$client) {
            http_response_code(404);
            exit('Client introuvable.');
        }

        require __DIR__ . '/../views/clients/form.php';
    }

    // Enregistrer un client
    public function save()
    {
        Auth::requireManager();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        $data = [
            'nom' => trim($_POST['nom'] ?? ''),
            'prenom' => trim($_POST['prenom'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'telephone' => trim($_POST['telephone'] ?? ''),
            'adresse' => trim($_POST['adresse'] ?? '')
        ];

        if (
            $data['nom'] === '' ||
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
        ) {
            header('Location: /mvc/Flight-MVC/public/clients?error=Informations invalides');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        try {
            $ok = (new Client())->save($data, $id ?: null);
        } catch (PDOException $e) {
            $ok = false;
        }

        $message = $ok
            ? 'Client enregistré avec succès'
            : 'Impossible d’enregistrer le client. Vérifiez notamment son adresse e-mail.';

        $type = $ok ? 'success' : 'error';

        header('Location: /mvc/Flight-MVC/public/clients?' . $type . '=' . urlencode($message));
        exit;
    }

    // Supprimer un client
    public function delete()
    {
        Auth::requireManager();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            header('Location: /mvc/Flight-MVC/public/clients?error=Identifiant invalide');
            exit;
        }

        try {
            $ok = (new Client())->delete($id);
        } catch (PDOException $e) {
            $ok = false;
        }

        $message = $ok
            ? 'Client supprimé avec succès'
            : 'Suppression impossible. Ce client est peut-être lié à une commande.';

        $type = $ok ? 'success' : 'error';

        header('Location: /mvc/Flight-MVC/public/clients?' . $type . '=' . urlencode($message));
        exit;
    }
}