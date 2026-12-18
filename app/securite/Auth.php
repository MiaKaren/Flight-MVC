<?php

class Auth
{
    // Vérifier si un utilisateur est connecté
    public static function check()
    {
        return isset($_SESSION['user_id']);
    }

    // Récupérer le rôle de l'utilisateur connecté
    public static function role()
    {
        if (!self::check()) {
            return 'visiteur';
        }

        $role = $_SESSION['user_role'] ?? 'utilisateur';

        // Compatibilité avec les anciens rôles
        if ($role === 'user') {
            return 'utilisateur';
        }

        if ($role === 'admin') {
            return 'administrateur';
        }

        $allowedRoles = [
            'utilisateur',
            'gestionnaire',
            'administrateur'
        ];

        return in_array($role, $allowedRoles, true)
            ? $role
            : 'visiteur';
    }

    // Vérifier si l'utilisateur est visiteur
    public static function isVisitor()
    {
        return !self::check();
    }

    // Vérifier si l'utilisateur est utilisateur
    public static function isUser()
    {
        return self::check() && self::role() === 'utilisateur';
    }

    // Vérifier si l'utilisateur est gestionnaire
    public static function isManager()
    {
        return self::check() && in_array(
            self::role(),
            ['gestionnaire', 'administrateur'],
            true
        );
    }

    // Vérifier si l'utilisateur est administrateur
    public static function isAdmin()
    {
        return self::check() && self::role() === 'administrateur';
    }

    // Vérifier si l'utilisateur possède un rôle précis
    public static function hasRole($roles)
    {
        if (!self::check()) {
            return false;
        }

        if (is_string($roles)) {
            $roles = [$roles];
        }

        return is_array($roles) &&
            in_array(self::role(), $roles, true);
    }

    // Obliger l'utilisateur à être connecté
    public static function requireLogin()
    {
        if (!self::check()) {
            header('Location: /mvc/Flight-MVC/public/login');
            exit;
        }
    }

    // Autoriser uniquement certains rôles
    public static function requireRole($roles)
    {
        self::requireLogin();

        if (!self::hasRole($roles)) {
            http_response_code(403);

            require __DIR__ . '/../views/errors/403.php';

            exit;
        }
    }

    // Obliger l'utilisateur à être administrateur
    public static function requireAdmin()
    {
        self::requireRole('administrateur');
    }

    // Obliger l'utilisateur à être gestionnaire ou administrateur
    public static function requireManager()
    {
        self::requireRole([
            'gestionnaire',
            'administrateur'
        ]);
    }

    // Générer ou récupérer le jeton CSRF
    public static function csrfToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    // Générer le champ caché à ajouter aux formulaires
    public static function csrfField()
    {
        $token = htmlspecialchars(
            self::csrfToken(),
            ENT_QUOTES,
            'UTF-8'
        );

        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    // Vérifier le jeton CSRF envoyé
    public static function requireValidCsrf()
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Requête refusée : jeton de sécurité invalide.');
        }
    }
}
