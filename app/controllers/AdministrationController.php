<?php

require_once __DIR__ . '/../models/Administration.php';
require_once __DIR__ . '/../securite/Auth.php';

class AdministrationController
{
    // Afficher la liste des utilisateurs
    public function index()
    {
        Auth::requireAdmin();

        $administration = new Administration();
        $users = $administration->getAllUsers();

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

        if (!$id || !in_array($role, ['user', 'admin'], true)) {
            die("Données invalides.");
        }

        // Empêcher l'administrateur de modifier son propre rôle
        if ($id == $_SESSION['user_id']) {
            die("Vous ne pouvez pas modifier votre propre rôle.");
        }

        $administration = new Administration();
        $administration->updateRole($id, $role);

        header('Location: /mvc/Flight-MVC/public/administration');
        exit;
    }
}