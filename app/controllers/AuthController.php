<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    // Afficher la page de connexion
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['prenom'];

                header('Location: /mvc/Flight-MVC/public/');
                exit;
            }

            $error = "Email ou mot de passe incorrect.";
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    // Afficher la page d'inscription
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (!$nom || !$prenom || !$email || !$password) {
                $error = "Tous les champs sont obligatoires.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Adresse email invalide.";
            } elseif (
    strlen($password) < 8 ||
    !preg_match('/[A-Z]/', $password) ||
    !preg_match('/[a-z]/', $password) ||
    !preg_match('/[0-9]/', $password) ||
    !preg_match('/[^A-Za-z0-9]/', $password)
) {
    $error = "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.";
            } else {
                $userModel = new User();

                if ($userModel->findByEmail($email)) {
                    $error = "Cette adresse email est déjà utilisée.";
                } else {
                    $userModel->register($nom, $prenom, $email, $password);

                    header('Location: /mvc/Flight-MVC/public/login');
                    exit;
                }
            }
        }

        require __DIR__ . '/../views/auth/register.php';
    }

    // Déconnecter l'utilisateur
    public function logout()
    {
        session_unset();
        session_destroy();

        header('Location: /mvc/Flight-MVC/public/login');
        exit;
    }
}