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

        return $role;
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

        return in_array(self::role(), $roles, true);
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
}