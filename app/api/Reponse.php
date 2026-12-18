<?php

class Reponse
{
    /**
     * Envoyer une réponse JSON.
     */
    public static function json($donnees, int $statut = 200): void
    {
        http_response_code($statut);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $donnees,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        exit;
    }

    /**
     * Envoyer une erreur JSON.
     */
    public static function erreur(string $message, int $statut = 400): void
    {
        self::json([
            'erreur' => $message
        ], $statut);
    }

    /**
     * Réponse pour une ressource introuvable.
     */
    public static function introuvable(string $message = 'Ressource introuvable'): void
    {
        self::erreur($message, 404);
    }
}
