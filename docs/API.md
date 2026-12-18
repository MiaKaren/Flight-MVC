# Documentation API REST – Ma Boutique

## 1. URL de base

http://localhost/mvc/Flight-MVC/public/api/v1

## 2. Authentification

L'API utilise la session utilisateur.

- Un utilisateur connecté peut consulter ses propres commandes.
- Un gestionnaire ou administrateur peut consulter et gérer les commandes.
- Les routes protégées nécessitent une authentification.

## 3. Liste des commandes

**GET /commandes**

Réservé aux gestionnaires et administrateurs.

Paramètres facultatifs :
- statut : draft, validated, delivered, cancelled
- limite : nombre de résultats (1 à 100)
- decalage : position de départ

## 4. Consulter une commande

**GET /commandes/{id}**

Permet de consulter une commande personnelle ou une commande accessible à un gestionnaire.

## 5. Créer une commande

**POST /commandes**

Réservé aux gestionnaires et administrateurs.

Exemple de données JSON :

{
    "user_id": 1,
    "montant": 150000,
    "statut": "draft",
    "date_cmd": "2026-12-18"
}

## 6. Modifier le statut d'une commande

**PUT /commandes/{id}**

Réservé aux gestionnaires et administrateurs.

Exemple de données JSON :

{
    "statut": "validated"
}

Statuts autorisés :
- draft
- validated
- delivered
- cancelled

## 7. Supprimer une commande

**DELETE /commandes/{id}**

Réservé aux gestionnaires et administrateurs.

Seules les commandes ayant le statut draft peuvent être supprimées.

## 8. Format des réponses

Réponse réussie :

{
    "success": true,
    "message": "Opération effectuée.",
    "data": {}
}

Réponse en erreur :

{
    "success": false,
    "message": "Une erreur est survenue."
}

## 9. Codes HTTP

- 200 : succès
- 201 : ressource créée
- 401 : authentification requise
- 403 : accès interdit
- 404 : ressource introuvable
- 422 : erreur de validation
- 500 : erreur interne du serveur
