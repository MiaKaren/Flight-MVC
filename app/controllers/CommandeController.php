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

    if ($contenu === false || trim($contenu) === '') {
        Reponse::erreur('Le corps de la requête est vide.', 400);
    }

    try {
        $data = json_decode($contenu, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $e) {
        Reponse::erreur('Format JSON invalide.', 400);
    }

    if (!is_array($data)) {
        Reponse::erreur('Les données JSON doivent être un objet.', 400);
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

$id = filter_var(
    $_GET['id'] ?? null,
    FILTER_VALIDATE_INT
);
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

    $commande = $this->commande->trouver($id);

    if (!$commande) {
        Reponse::introuvable('Commande introuvable.');
    }

    $data = $this->lireJson();

    if (
        !isset($data['statut']) ||
        !is_string($data['statut'])
    ) {
        Reponse::erreur('Le nouveau statut est obligatoire.', 400);
    }

    $statutsAutorises = [
        'draft',
        'validated',
        'delivered',
        'cancelled'
    ];

    if (!in_array($data['statut'], $statutsAutorises, true)) {
        Reponse::erreur('Statut invalide.', 422);
    }

    $modifie = $this->commande->updateStatus(
        $id,
        $data['statut'],
        $_SESSION['user_id']
    );

    if (!$modifie) {
        Reponse::erreur(
            'Modification impossible : transition de statut non autorisée.',
            422
        );
    }

    Reponse::json([
        'success' => true,
        'message' => 'Statut de la commande modifié.'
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

    $commande = $this->commande->trouver($id);

    if (!$commande) {
        Reponse::introuvable('Commande introuvable.');
    }

    if ($commande['status'] !== 'draft') {
        Reponse::erreur(
            'Seules les commandes en brouillon peuvent être supprimées.',
            422
        );
    }

    if (!$this->commande->supprimer($id)) {
        Reponse::erreur('Suppression impossible.', 500);
    }

    Reponse::json([
        'success' => true,
        'message' => 'Commande supprimée.'
    ]);
}
}
