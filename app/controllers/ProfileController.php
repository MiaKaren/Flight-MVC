<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../securite/Auth.php';

class ProfileController
{
    // Afficher le profil
    public function index()
    {
        Auth::requireLogin();

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user) {
            http_response_code(404);
            exit("Utilisateur introuvable.");
        }

        require __DIR__ . '/../views/profile/index.php';
    }

    // Modifier les informations personnelles
    public function update()
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/profile');
            exit;
        }

        Auth::requireValidCsrf();

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['mot_de_passe'] ?? '';

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (
            !$user ||
            $nom === '' ||
            $prenom === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $error = "Veuillez remplir correctement tous les champs.";
            require __DIR__ . '/../views/profile/index.php';
            return;
        }

        // Vérifier que l'adresse email n'appartient pas à un autre compte
        $existingUser = $userModel->findByEmail($email);

        if (
            $existingUser &&
            (int) $existingUser['id'] !== (int) $_SESSION['user_id']
        ) {
            $error = "Cette adresse email est déjà utilisée.";
            require __DIR__ . '/../views/profile/index.php';
            return;
        }

        // Vérifier le mot de passe si l'adresse email change
        if ($email !== $user['email']) {
            if (
                !is_string($password) ||
                $password === '' ||
                !$userModel->verifyPassword($_SESSION['user_id'], $password)
            ) {
                $error = "Mot de passe incorrect ou manquant.";
                require __DIR__ . '/../views/profile/index.php';
                return;
            }
        }

        try {
            $ok = $userModel->update(
                $_SESSION['user_id'],
                $nom,
                $prenom,
                $email
            );
        } catch (PDOException $e) {
            $ok = false;
        }

        if ($ok) {
            $_SESSION['user_name'] = $prenom;
            $_SESSION['profile_success'] = "Votre profil a été modifié avec succès.";

            header('Location: /mvc/Flight-MVC/public/profile');
            exit;
        }

        $error = "Impossible de modifier votre profil.";
        require __DIR__ . '/../views/profile/index.php';
    }

    // Changer le mot de passe
    public function changePassword()
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            require __DIR__ . '/../views/profile/change-password.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/profile');
            exit;
        }

        Auth::requireValidCsrf();

        $oldPassword = $_POST['ancien_mot_de_passe'] ?? '';
        $newPassword = $_POST['nouveau_mot_de_passe'] ?? '';
        $confirmPassword = $_POST['confirmation_mot_de_passe'] ?? '';

        $userModel = new User();

        if (
            !is_string($oldPassword) ||
            !$userModel->verifyPassword($_SESSION['user_id'], $oldPassword)
        ) {
            $error = "Votre ancien mot de passe est incorrect.";
            require __DIR__ . '/../views/profile/change-password.php';
            return;
        }

        if (
            !is_string($newPassword) ||
            strlen($newPassword) < 8 ||
            !preg_match('/[a-z]/', $newPassword) ||
            !preg_match('/[A-Z]/', $newPassword) ||
            !preg_match('/[0-9]/', $newPassword) ||
            !preg_match('/[^a-zA-Z0-9]/', $newPassword)
        ) {
            $error = "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.";
            require __DIR__ . '/../views/profile/change-password.php';
            return;
        }

        if ($newPassword !== $confirmPassword) {
            $error = "Les deux mots de passe ne correspondent pas.";
            require __DIR__ . '/../views/profile/change-password.php';
            return;
        }

        if ($userModel->updatePassword($_SESSION['user_id'], $newPassword)) {
            $_SESSION['profile_success'] = "Votre mot de passe a été modifié.";

            header('Location: /mvc/Flight-MVC/public/profile');
            exit;
        }

        $error = "Impossible de modifier le mot de passe.";
        require __DIR__ . '/../views/profile/change-password.php';
    }
}
