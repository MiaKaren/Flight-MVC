# Flight-MVC – Boutique de vêtements

Application web de vente de vêtements développée en PHP selon l'architecture MVC, avec une base de données SQLite.

Le projet permet aux visiteurs de découvrir une collection de vêtements, de consulter les détails des produits et aux utilisateurs connectés de gérer leur panier.

## 1. Technologies utilisées

- PHP 8.2
- SQLite
- PDO
- HTML, CSS et JavaScript
- Apache (XAMPP)

## 2. Prérequis

Avant de lancer le projet, installer :

- XAMPP
- PHP avec les extensions `PDO` et `pdo_sqlite`
- Git
- SQLite3

Vérifier les extensions PHP avec :

```bash
/opt/lampp/bin/php -m
```

Les extensions `PDO` et `pdo_sqlite` doivent apparaître dans la liste.

## 3. Récupération du projet

Cloner le dépôt :

```bash
git clone https://github.com/MiaKaren/Flight-MVC.git
```

Placer le projet dans le dossier d'Apache :

```bash
sudo mkdir -p /opt/lampp/htdocs/mvc
sudo mv Flight-MVC /opt/lampp/htdocs/mvc/
```

Accéder au dossier du projet :

```bash
cd /opt/lampp/htdocs/mvc/Flight-MVC
```

## 4. Base de données

Le projet utilise SQLite.

Le fichier de base de données est :

```text
database/taches.sqlite
```

La connexion est configurée dans :

```text
config/database.php
```

Elle utilise le chemin suivant :

```php
$databasePath = __DIR__ . '/../database/taches.sqlite';
```

### Initialisation

Les scripts SQL sont disponibles dans le dossier :

```text
database/
├── schema.sql
└── seed.sql
```

- `schema.sql` : création des tables nécessaires au fonctionnement de la boutique.
- `seed.sql` : insertion des données de démonstration.

Les scripts doivent être compatibles avec SQLite.

Si la base de données n'existe pas encore, l'initialiser depuis la racine du projet :

```bash
sqlite3 database/taches.sqlite < database/schema.sql
sqlite3 database/taches.sqlite < database/seed.sql
```

**Attention :** ces commandes initialisent une nouvelle base. Ne les exécutez pas sur une base contenant déjà des données que vous souhaitez conserver.

## 5. Lancement de l'application

Démarrer Apache depuis XAMPP :

```bash
sudo /opt/lampp/lampp start
```

Ouvrir ensuite l'application dans le navigateur :

```text
http://localhost/mvc/Flight-MVC/public/
```

## 6. Comptes de démonstration

Le script `seed.sql` prévoit trois comptes de démonstration :

| Rôle          | Adresse e-mail    |
| -------------- | ----------------- |
| Utilisateur    | jean@example.com  |
| Gestionnaire   | marie@example.com |
| Administrateur | admin@example.com |

Mot de passe commun :

```text
Demo1234!
```

Ces comptes sont disponibles après l'initialisation de la base de données avec les données de démonstration.

## 7. Fonctionnalités principales

### Visiteurs

- Accès à la boutique.
- Consultation du catalogue de vêtements.
- Consultation des détails d'un vêtement.
- Affichage des tailles et couleurs disponibles.

### Utilisateurs

- Inscription et connexion.
- Consultation des produits.
- Sélection d'une taille et d'une couleur.
- Ajout de vêtements au panier.
- Consultation du panier.
- Modification des quantités.
- Suppression d'articles du panier.
- Calcul automatique des sous-totaux et du total.

### Gestion des commandes

- Création et consultation des commandes.
- Gestion des lignes de commande.
- Suivi du statut des commandes.

*La validation complète des commandes, les informations de livraison et certaines fonctionnalités de suivi sont en cours de développement.*

### Gestionnaire et administrateur

- Gestion des produits et des catégories selon les autorisations.
- Gestion des utilisateurs et des rôles.
- Gestion des commandes selon les autorisations.

## 8. Structure du projet

```text
Flight-MVC/
├── app/
│   ├── controllers/    # Traitement des requêtes
│   ├── models/         # Gestion des données
│   ├── securite/       # Authentification et autorisations
│   └── views/          # Interfaces de la boutique
├── config/             # Configuration de la base de données
├── database/           # Schéma et données initiales
├── public/
│   ├── css/            # Feuilles de style
│   ├── js/             # Scripts JavaScript
│   └── index.php       # Point d'entrée de l'application
├── routes/             # Définition des routes
├── cahier_des_charges_todo_mvc.md
└── README.md
```

## 9. Sécurité

- Mots de passe hachés avec `password_hash()`.
- Vérification des mots de passe avec `password_verify()`.
- Requêtes préparées avec PDO.
- Gestion des accès selon les rôles.
- Clés étrangères pour maintenir les relations entre les tables.
- Vérification des stocks avant les opérations sur le panier et les commandes.
- Protection des données des utilisateurs et de leurs commandes.
