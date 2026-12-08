<?php

require_once __DIR__ . '/../models/Administration.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../securite/Auth.php';

class AdministrationController
{
    // Afficher la liste des utilisateurs
    public function index()
    {
        Auth::requireAdmin();

        $userModel = new User();
        $users = $userModel->getAll();

        require __DIR__ . '/../views/administration/index.php';
    }

    // Modifier le rôle d'un utilisateur
    public function changerRole()
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/administration');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $role = $_POST['role'] ?? '';

        $rolesAutorises = [
            'utilisateur',
            'gestionnaire',
            'administrateur'
        ];

        if (!$id || !in_array($role, $rolesAutorises, true)) {
            http_response_code(400);
            die("Données invalides.");
        }

        if ((int) $id === (int) $_SESSION['user_id']) {
            die("Vous ne pouvez pas modifier votre propre rôle.");
        }

        $userModel = new User();

        if (!$userModel->findById($id)) {
            http_response_code(404);
            die("Utilisateur introuvable.");
        }

        $userModel->updateRole($id, $role);

        header('Location: /mvc/Flight-MVC/public/administration');
        exit;
    }

    // Activer ou désactiver un compte
    public function changerStatut()
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/administration');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $statut = filter_input(INPUT_POST, 'is_active', FILTER_VALIDATE_INT);

        if (!$id || !in_array($statut, [0, 1], true)) {
            http_response_code(400);
            die("Données invalides.");
        }

        if ((int) $id === (int) $_SESSION['user_id']) {
            die("Vous ne pouvez pas désactiver votre propre compte.");
        }

        $userModel = new User();

        if (!$userModel->findById($id)) {
            http_response_code(404);
            die("Utilisateur introuvable.");
        }

        $userModel->updateStatus($id, $statut);

        header('Location: /mvc/Flight-MVC/public/administration');
        exit;
    }
}