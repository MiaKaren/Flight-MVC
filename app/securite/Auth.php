<?php

class Auth
{
    // Vérifier si un utilisateur est connecté
    public static function check()
    {
        return isset($_SESSION['user_id']);
    }

    // Vérifier si l'utilisateur est administrateur
    public static function isAdmin()
    {
        return self::check() && ($_SESSION['user_role'] ?? '') === 'admin';
    }

    // Obliger l'utilisateur à être connecté
    public static function requireLogin()
    {
        if (!self::check()) {
            header('Location: /mvc/Flight-MVC/public/login');
            exit;
        }
    }

    // Obliger l'utilisateur à être administrateur
    public static function requireAdmin()
    {
        self::requireLogin();

        if (!self::isAdmin()) {
            http_response_code(403);
            die("Accès interdit : cette page est réservée aux administrateurs.");
        }
    }
}