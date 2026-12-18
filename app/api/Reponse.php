<?php

class Reponse
{
    public static function json($donnees, int $statut = 200): void
    {
        http_response_code($statut);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $donnees,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_INVALID_UTF8_SUBSTITUTE
        );

        exit;
    }

    public static function succes(
        string $message,
        $data = null,
        int $statut = 200
    ): void {
        self::json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $statut);
    }

    public static function erreur(
        string $message,
        int $statut = 400,
        $details = null
    ): void {
        $reponse = [
            'success' => false,
            'message' => $message
        ];

        if ($details !== null) {
            $reponse['details'] = $details;
        }

        self::json($reponse, $statut);
    }

    public static function sansContenu(): void
    {
        http_response_code(204);
        exit;
    }

    public static function introuvable(
        string $message = 'Ressource introuvable'
    ): void {
        self::erreur($message, 404);
    }

    public static function nonAutorise(
        string $message = 'Authentification requise.'
    ): void {
        self::erreur($message, 401);
    }

    public static function interdit(
        string $message = 'Accès interdit.'
    ): void {
        self::erreur($message, 403);
    }

    public static function validation(
        string $message,
        $details = null
    ): void {
        self::erreur($message, 422, $details);
    }
}
