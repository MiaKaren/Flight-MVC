<?php

require_once __DIR__ . '/../models/User.php';

class ProfileController
{
    // Vérifier la connexion
    private function checkAuth()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /mvc/Flight-MVC/public/login');
            exit;
        }
    }

    // Afficher le profil
    public function index()
    {
        $this->checkAuth();

        $userModel = new User();

        $user = $userModel->findById($_SESSION['user_id']);

        require __DIR__ . '/../views/profile/index.php';
    }

    // Modifier le profil
    public function update()
    {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/profile');
            exit;
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Veuillez remplir correctement tous les champs.";
            $this->index();
            return;
        }

        $userModel = new User();

        if ($userModel->update($_SESSION['user_id'], $nom, $prenom, $email)) {
            $_SESSION['user_name'] = $prenom;

            header('Location: /mvc/Flight-MVC/public/profile');
            exit;
        }

        $error = "Impossible de modifier le profil.";
        $this->index();
    }
}