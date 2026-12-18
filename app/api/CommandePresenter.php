<?php

class CommandePresenter
{
    public static function presenter(array $commande): array
    {
        return [
            'id' => (int) $commande['id'],
            'numero' => $commande['numero'] ?? null,
            'user_id' => (int) $commande['user_id'],
            'total' => (float) $commande['total'],
            'statut' => $commande['status'],
            'date_commande' => $commande['created_at'],
            'client_nom' => $commande['nom'] ?? null,
            'client_prenom' => $commande['prenom'] ?? null,
            'client_email' => $commande['email'] ?? null
        ];
    }
}