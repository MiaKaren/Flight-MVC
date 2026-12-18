<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../securite/Auth.php';

class AdministrationController
{
    public function index()
    {
        Auth::requireAdmin();

        $users = (new User())->getAll();

        require __DIR__ . '/../views/administration/index.php';
    }

    public function changerRole()
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        Auth::requireValidCsrf();

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $role = $_POST['role'] ?? '';

        $rolesAutorises = [
            'utilisateur',
            'gestionnaire',
            'administrateur'
        ];

        if (!$id || $id < 1 || !is_string($role) ||
            !in_array($role, $rolesAutorises, true)) {
            header('Location: /mvc/Flight-MVC/public/administration?error=' .
                urlencode('Informations invalides.'));
            exit;
        }

        if ((int) $id === (int) $_SESSION['user_id']) {
            header('Location: /mvc/Flight-MVC/public/administration?error=' .
                urlencode('Vous ne pouvez pas modifier votre propre rôle.'));
            exit;
        }

        $userModel = new User();

        if (!$userModel->findById($id)) {
            header('Location: /mvc/Flight-MVC/public/administration?error=' .
                urlencode('Utilisateur introuvable.'));
            exit;
        }

        $ok = $userModel->updateRole($id, $role);

        $message = $ok
            ? 'Rôle modifié avec succès.'
            : 'Impossible de modifier le rôle.';

        $type = $ok ? 'success' : 'error';

        header('Location: /mvc/Flight-MVC/public/administration?' .
            $type . '=' . urlencode($message));
        exit;
    }

    public function changerStatut()
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        Auth::requireValidCsrf();

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $statut = filter_var($_POST['is_active'] ?? null, FILTER_VALIDATE_INT);

        if (!$id || $id < 1 || !in_array($statut, [0, 1], true)) {
            header('Location: /mvc/Flight-MVC/public/administration?error=' .
                urlencode('Informations invalides.'));
            exit;
        }

        if ((int) $id === (int) $_SESSION['user_id']) {
            header('Location: /mvc/Flight-MVC/public/administration?error=' .
                urlencode('Vous ne pouvez pas désactiver votre propre compte.'));
            exit;
        }

        $userModel = new User();

        if (!$userModel->findById($id)) {
            header('Location: /mvc/Flight-MVC/public/administration?error=' .
                urlencode('Utilisateur introuvable.'));
            exit;
        }

        $ok = $userModel->updateStatus($id, $statut);

        $message = $ok
            ? 'Statut du compte modifié avec succès.'
            : 'Impossible de modifier le statut du compte.';

        $type = $ok ? 'success' : 'error';

        header('Location: /mvc/Flight-MVC/public/administration?' .
            $type . '=' . urlencode($message));
        exit;
    }
}
