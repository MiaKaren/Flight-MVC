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
            Reponse::nonAutorise();
        }
    }

    // Vérifier les droits gestionnaire
    private function verifierGestionnaire(): void
    {
        $this->verifierConnexion();

        if (!Auth::isManager()) {
            Reponse::interdit();
        }
    }

    // Vérifier le jeton CSRF des requêtes API
    private function verifierCsrfApi(): void
    {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if (
            !is_string($token) ||
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            Reponse::erreur('Jeton CSRF invalide ou manquant.', 403);
        }
    }

    // GET /api/v1/csrf
    public function csrf(): void
    {
        $this->verifierConnexion();

        Reponse::succes('Jeton CSRF récupéré.', [
            'csrf_token' => Auth::csrfToken()
        ]);
    }

    // Vérifier que la requête contient du JSON
    private function verifierTypeContenu(): void
    {
        $type = $_SERVER['CONTENT_TYPE'] ?? '';

        if (
            !is_string($type) ||
            !preg_match('/^\\s*application\\/json\\s*(?:;|$)/i', $type)
        ) {
            Reponse::erreur(
                'Le Content-Type doit être application/json.',
                415
            );
        }
    }
    // Vérifier les paramètres autorisés dans l'URL
    private function verifierParametres(array $autorises): void
    {
        $inconnus = array_diff(
            array_keys($_GET),
            $autorises
        );

        if (!empty($inconnus)) {
            Reponse::erreur(
                'Paramètre(s) URL non autorisé(s).',
                400,
                array_values($inconnus)
            );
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
            $data = json_decode(
                $contenu,
                false,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException $e) {
            Reponse::erreur('Format JSON invalide.', 400);
        }

        if (!$data instanceof stdClass) {
            Reponse::erreur('Les données JSON doivent être un objet.', 400);
        }

        return (array) $data;
    }

    public function index(): void
    {
        $this->verifierGestionnaire();
        $this->verifierParametres(['statut', 'limite', 'decalage']);

        $statutsAutorises = [
            'draft',
            'validated',
            'delivered',
            'cancelled'
        ];

        $statut = null;

        if (array_key_exists('statut', $_GET)) {
            if (!is_string($_GET['statut']) || $_GET['statut'] === '') {
                Reponse::validation('Le filtre statut est invalide.');
            }

            $statut = $_GET['statut'];

            if (!in_array($statut, $statutsAutorises, true)) {
                Reponse::validation('Statut invalide.');
            }
        }

        $limite = null;
        $decalage = 0;

        if (array_key_exists('limite', $_GET)) {
            $limite = filter_var($_GET['limite'], FILTER_VALIDATE_INT);

            if ($limite === false || $limite < 1 || $limite > 100) {
                Reponse::validation('La limite doit être comprise entre 1 et 100.');
            }
        }

        if (array_key_exists('decalage', $_GET)) {
            $decalage = filter_var($_GET['decalage'], FILTER_VALIDATE_INT);

            if ($decalage === false || $decalage < 0) {
                Reponse::validation('Le décalage doit être un entier positif ou nul.');
            }
        }

        $commandes = $this->commande->getAll();

        if ($statut !== null) {
            $commandes = array_filter($commandes, function ($commande) use ($statut) {
                return $commande['status'] === $statut;
            });
        }

        $total = count($commandes);
        $commandes = array_values($commandes);
        $commandes = array_slice($commandes, $decalage, $limite);

        Reponse::succes('Liste des commandes récupérée.', [
            'total' => $total,
            'limite' => $limite,
            'decalage' => $decalage,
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
        $this->verifierParametres(['id']);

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

        Reponse::succes(
            'Commande récupérée.',
            CommandePresenter::presenter($commande)
        );
    }

    // POST /api/v1/commandes
    public function store(): void
    {
        $this->verifierGestionnaire();
        $this->verifierCsrfApi();

        $this->verifierTypeContenu();
        $data = $this->lireJson();

        $validation = $this->commande->valider($data);

        if (!$validation['valide']) {
            Reponse::validation(
                'Les données de la commande sont invalides.',
                $validation['erreurs']
            );
        }

        try {
            $id = $this->commande->creer($data);

            header(
                'Location: /mvc/Flight-MVC/public/api/v1/commandes/' . (int) $id,
                true,
                201
            );

            Reponse::succes(
                'Commande créée.',
                ['id' => $id],
                201
            );

        } catch (Throwable $e) {
            Reponse::erreur('Impossible de créer la commande.', 500);
        }
    }

    // PUT /api/v1/commandes/{id}
    public function update(): void
    {
        $this->verifierGestionnaire();
        $this->verifierCsrfApi();
        $this->verifierParametres(['id']);

        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            Reponse::erreur('Identifiant invalide.', 400);
        }

        $commande = $this->commande->trouver($id);

        if (!$commande) {
            Reponse::introuvable('Commande introuvable.');
        }

        $this->verifierTypeContenu();
        $data = $this->lireJson();

        if (
            !isset($data['statut']) ||
            !is_string($data['statut']) ||
            trim($data['statut']) === ''
        ) {
            Reponse::validation('Le nouveau statut est obligatoire.');
        }

        $data['statut'] = trim($data['statut']);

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

        Reponse::succes('Statut de la commande modifié.');
    }
    // DELETE /api/v1/commandes/{id}
    public function destroy(): void
    {
        $this->verifierGestionnaire();
        $this->verifierCsrfApi();
        $this->verifierParametres(['id']);

        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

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

        Reponse::sansContenu();
    }
}
