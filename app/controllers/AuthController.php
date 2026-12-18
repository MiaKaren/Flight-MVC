
<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/PasswordReset.php';
require_once __DIR__ . '/../securite/Auth.php';

class AuthController
{
    // Afficher la page de connexion
    public function login()
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::requireValidCsrf();

            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !is_string($password)) {
                $error = "Email ou mot de passe incorrect.";
            } else {
                $userModel = new User();
                $user = $userModel->findByEmail($email);

                if ($user && (int) ($user['is_active'] ?? 1) === 0) {
                    $error = "Votre compte a été désactivé. Contactez un administrateur.";
                } elseif (
                    $user &&
                    password_verify($password, $user['password'])
                ) {
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['user_name'] = $user['prenom'];

                    header('Location: /mvc/Flight-MVC/public/');
                    exit;
                } else {
                    $error = "Email ou mot de passe incorrect.";
                }
            }
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    // Afficher la page d'inscription
    public function register()
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::requireValidCsrf();

            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (!$nom || !$prenom || !$email || !$password) {
                $error = "Tous les champs sont obligatoires.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Adresse email invalide.";
            } elseif (
                !is_string($password) ||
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

        Auth::requireValidCsrf();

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

            // Supprimer les anciens jetons de cet utilisateur
            $resetModel->deleteByUserId($user['id']);

            // Générer un jeton aléatoire et stocker uniquement son empreinte
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);
            $expiresAt = date('Y-m-d H:i:s', time() + 3600);

            $resetModel->create($user['id'], $tokenHash, $expiresAt);

            $link = "http://localhost/mvc/Flight-MVC/public/reset-password?token=" . urlencode($token);

            $subject = "Réinitialisation de votre mot de passe";
            $message = "Bonjour,\n\nCliquez sur ce lien pour réinitialiser votre mot de passe :\n\n"
                . $link
                . "\n\nCe lien expire dans une heure.";

            $headers = "From: no-reply@flightmvc.local";

            mail($email, $subject, $message, $headers);
        }

        // Ne pas révéler si l'adresse email possède un compte
        $success = "Si cette adresse correspond à un compte, un lien de réinitialisation sera envoyé.";

        require __DIR__ . '/../views/auth/forgot-password.php';
    }

    // Réinitialiser le mot de passe
    public function resetPassword()
    {
        $token = $_GET['token'] ?? '';

        if (!is_string($token) || $token === '') {
            die("Ce lien est invalide ou a expiré.");
        }

        $resetModel = new PasswordReset();
        $tokenHash = hash('sha256', $token);
        $reset = $resetModel->findValidToken($tokenHash);

        if (!$reset) {
            die("Ce lien est invalide ou a expiré.");
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::requireValidCsrf();

            $password = $_POST['password'] ?? '';

            if (
                !is_string($password) ||
                strlen($password) < 8 ||
                !preg_match('/[A-Z]/', $password) ||
                !preg_match('/[a-z]/', $password) ||
                !preg_match('/[0-9]/', $password) ||
                !preg_match('/[^A-Za-z0-9]/', $password)
            ) {
                $error = "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.";
            } else {
                $userModel = new User();
                $userModel->updatePassword($reset['user_id'], $password);

                // Supprimer le jeton après son utilisation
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
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/');
            exit;
        }

        Auth::requireValidCsrf();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: /mvc/Flight-MVC/public/login');
        exit;
    }
}