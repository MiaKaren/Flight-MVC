<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/PasswordReset.php';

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

            if (
                $user &&
                password_verify($password, $user['password']) &&
                (int) ($user['is_active'] ?? 1) === 1
            ) {
                session_regenerate_id(true);
            
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['prenom'];
            
                header('Location: /mvc/Flight-MVC/public/');
                exit;
            }
            
            if ($user && (int) ($user['is_active'] ?? 1) === 0) {
                $error = "Votre compte a été désactivé. Contactez un administrateur.";
            } else {
                $error = "Email ou mot de passe incorrect.";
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
    // Afficher le formulaire de mot de passe oublié
public function forgotPassword()
{
    require __DIR__ . '/../views/auth/forgot-password.php';
}

// Envoyer le lien de réinitialisation
public function sendResetLink()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: /mvc/Flight-MVC/public/forgot-password');
        exit;
    }

    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Veuillez saisir une adresse email valide.";
        require __DIR__ . '/../views/auth/forgot-password.php';
        return;
    }

    $userModel = new User();
    $user = $userModel->findByEmail($email);

    if ($user) {
        $resetModel = new PasswordReset();

        $resetModel->deleteByUserId($user['id']);

        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expiresAt = date('Y-m-d H:i:s', time() + 3600);

        $resetModel->create($user['id'], $tokenHash, $expiresAt);

        $link = "http://localhost/mvc/Flight-MVC/public/reset-password?token=" . $token;

        $subject = "Réinitialisation de votre mot de passe";
        $message = "Bonjour,\n\nCliquez sur ce lien pour réinitialiser votre mot de passe :\n\n" . $link . "\n\nCe lien expire dans une heure.";

        $headers = "From: no-reply@flightmvc.local";

        mail($email, $subject, $message, $headers);
    }

    $success = "Si cette adresse correspond à un compte, un lien de réinitialisation sera envoyé.";
    require __DIR__ . '/../views/auth/forgot-password.php';
}

// Réinitialiser le mot de passe
public function resetPassword()
{
    $token = $_GET['token'] ?? '';

    $resetModel = new PasswordReset();
    $tokenHash = hash('sha256', $token);
    $reset = $resetModel->findValidToken($tokenHash);

    if (!$reset) {
        die("Ce lien est invalide ou a expiré.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = $_POST['password'] ?? '';

        if (
            strlen($password) < 8 ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[a-z]/', $password) ||
            !preg_match('/[0-9]/', $password) ||
            !preg_match('/[^A-Za-z0-9]/', $password)
        ) {
            $error = "Le mot de passe doit contenir 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.";
        } else {
            $userModel = new User();
            $userModel->updatePassword($reset['user_id'], $password);
            $resetModel->deleteByUserId($reset['user_id']);

            header('Location: /mvc/Flight-MVC/public/login');
            exit;
        }
    }

    require __DIR__ . '/../views/auth/reset-password.php';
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