<?php

require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../securite/Auth.php';

class ClientController
{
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

        $result = (new Client())->paginate($q, $page, 10, $sort, $dir);

        $items = $result['items'];
        $total = $result['total'];
        $page = $result['page'];
        $pages = $result['pages'];

        require __DIR__ . '/../views/clients/index.php';
    }

    public function create()
    {
        Auth::requireManager();

        $client = null;

        require __DIR__ . '/../views/clients/form.php';
    }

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

    public function save()
    {
        Auth::requireManager();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        Auth::requireValidCsrf();

        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $email = $_POST['email'] ?? '';
        $telephone = $_POST['telephone'] ?? '';
        $adresse = $_POST['adresse'] ?? '';

        if (
            !is_string($nom) ||
            !is_string($prenom) ||
            !is_string($email) ||
            !is_string($telephone) ||
            !is_string($adresse)
        ) {
            http_response_code(400);
            exit('Informations invalides.');
        }

        $data = [
            'nom' => trim($nom),
            'prenom' => trim($prenom),
            'email' => trim($email),
            'telephone' => trim($telephone),
            'adresse' => trim($adresse)
        ];

        if (
            $data['nom'] === '' ||
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
        ) {
            header('Location: /mvc/Flight-MVC/public/clients?error=' .
                urlencode('Informations invalides.'));
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (isset($_POST['id']) && $_POST['id'] !== '' && (!$id || $id < 1)) {
            http_response_code(400);
            exit('Identifiant invalide.');
        }

        try {
            $ok = (new Client())->save($data, $id ?: null);
        } catch (PDOException $e) {
            $ok = false;
        }

        $message = $ok
            ? 'Client enregistré avec succès'
            : 'Impossible d’enregistrer le client. Vérifiez notamment son adresse e-mail.';

        $type = $ok ? 'success' : 'error';

        header('Location: /mvc/Flight-MVC/public/clients?' .
            $type . '=' . urlencode($message));
        exit;
    }

    public function delete()
    {
        Auth::requireManager();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        Auth::requireValidCsrf();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            header('Location: /mvc/Flight-MVC/public/clients?error=' .
                urlencode('Identifiant invalide.'));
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

        header('Location: /mvc/Flight-MVC/public/clients?' .
            $type . '=' . urlencode($message));
        exit;
    }
}
