<?php

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../api/Reponse.php';
require_once __DIR__ . '/../api/CommandePresenter.php';
require_once __DIR__ . '/../securite/Auth.php';

class CommandeController
{
    private $commande;

    public function __construct()
    {
        $this->commande = new Order();
    }

    // Vérifier l'authentification avec une réponse JSON
    private function verifierConnexion(): void
    {
        if (!Auth::check()) {
            Reponse::erreur('Authentification requise.', 401);
        }
    }

    // Vérifier les droits gestionnaire
    private function verifierGestionnaire(): void
    {
        $this->verifierConnexion();

        if (!Auth::isManager()) {
            Reponse::erreur('Accès interdit.', 403);
        }
    }

    // Lire les données JSON reçues
    private function lireJson(): array
    {
        $contenu = file_get_contents('php://input');
        $data = json_decode($contenu, true);

        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide.', 400);
        }

        return $data;
    }

public function index(): void
{
    $this->verifierGestionnaire();

    $statut = $_GET['statut'] ?? null;
    $limite = isset($_GET['limite']) ? (int) $_GET['limite'] : null;
    $decalage = isset($_GET['decalage']) ? (int) $_GET['decalage'] : 0;

    $statutsAutorises = [
        'draft',
        'validated',
        'delivered',
        'cancelled'
    ];

    if ($statut !== null && !in_array($statut, $statutsAutorises, true)) {
        Reponse::erreur('Statut invalide.', 400);
    }

    if (($limite !== null && $limite <= 0) || $decalage < 0) {
        Reponse::erreur('Pagination invalide.', 400);
    }

    $commandes = $this->commande->getAll();

    if ($statut !== null) {
        $commandes = array_filter($commandes, function ($commande) use ($statut) {
            return $commande['status'] === $statut;
        });
    }

    $total = count($commandes);

    $commandes = array_values($commandes);

    if ($limite !== null) {
        $commandes = array_slice($commandes, $decalage, $limite);
    } elseif ($decalage > 0) {
        $commandes = array_slice($commandes, $decalage);
    }

    Reponse::json([
        'success' => true,
        'total' => $total,
        'commandes' => array_map(
            [CommandePresenter::class, 'presenter'],
            $commandes
        )
    ]);
}

    // GET /api/v1/commandes/{id}
    public function show(): void
    {
        $this->verifierConnexion();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            Reponse::erreur('Identifiant invalide.', 400);
        }

        $commande = $this->commande->trouver($id);

        if (!$commande) {
            Reponse::introuvable('Commande introuvable.');
        }

        if (
            !Auth::isManager() &&
            (int) $commande['user_id'] !== (int) $_SESSION['user_id']
        ) {
            Reponse::erreur('Accès interdit à cette commande.', 403);
        }

        Reponse::json([
            'success' => true,
            'commande' => CommandePresenter::presenter($commande)
        ]);
    }

    // POST /api/v1/commandes
    public function store(): void
    {
        $this->verifierGestionnaire();

        $data = $this->lireJson();

        $validation = $this->commande->valider($data);

        if (!$validation['valide']) {
            Reponse::json([
                'success' => false,
                'erreurs' => $validation['erreurs']
            ], 422);
        }

        try {
            $id = $this->commande->creer($data);

            Reponse::json([
                'success' => true,
                'message' => 'Commande créée.',
                'id' => $id
            ], 201);

        } catch (Throwable $e) {
            Reponse::erreur('Impossible de créer la commande.', 500);
        }
    }

    // PUT /api/v1/commandes/{id}
    public function update(): void
    {
        $this->verifierGestionnaire();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            Reponse::erreur('Identifiant invalide.', 400);
        }

        if (!$this->commande->trouver($id)) {
            Reponse::introuvable('Commande introuvable.');
        }

        $data = $this->lireJson();

        $validation = $this->commande->valider($data);

        if (!$validation['valide']) {
            Reponse::json([
                'success' => false,
                'erreurs' => $validation['erreurs']
            ], 422);
        }

        if (!$this->commande->modifier($id, $data)) {
            Reponse::erreur('Modification impossible.', 400);
        }

        Reponse::json([
            'success' => true,
            'message' => 'Commande modifiée.'
        ]);
    }

    // DELETE /api/v1/commandes/{id}
    public function destroy(): void
    {
        $this->verifierGestionnaire();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            Reponse::erreur('Identifiant invalide.', 400);
        }

        if (!$this->commande->trouver($id)) {
            Reponse::introuvable('Commande introuvable.');
        }

        if (!$this->commande->supprimer($id)) {
            Reponse::erreur('Suppression impossible.', 400);
        }

        Reponse::json([
            'success' => true,
            'message' => 'Commande supprimée.'
        ]);
    }
}
