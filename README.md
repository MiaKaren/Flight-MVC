# Flight-MVC – Gestion des tâches

Application web de gestion des tâches développée en PHP avec une architecture MVC et une base de données SQLite.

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

Vérifier les extensions PHP avec :

```bash
/opt/lampp/bin/php -m
```

Les extensions `PDO` et `pdo_sqlite` doivent apparaître dans la liste.

## 3. Récupération du projet

Cloner la branche `develop` :

```bash
git clone -b develop https://github.com/MiaKaren/Flight-MVC.git
```

Placer le projet dans le dossier d'Apache :

```bash
sudo mkdir -p /opt/lampp/htdocs/mvc
sudo mv Flight-MVC /opt/lampp/htdocs/mvc/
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

Les scripts SQL sont disponibles dans :

```text
database/
├── schema.sql
└── seed.sql
```

- `schema.sql` : création des tables.
- `seed.sql` : insertion des données de démonstration.

**Important :** les scripts fournis doivent être harmonisés avec SQLite avant leur exécution. Le schéma actuel contient une syntaxe MySQL et ne définit pas toutes les tables utilisées par les données de démonstration.

Une fois les scripts corrigés pour SQLite, créer la base et importer les données :

```bash
sqlite3 database/taches.sqlite < database/schema.sql
sqlite3 database/taches.sqlite < database/seed.sql
```

## 5. Lancement de l'application

Démarrer Apache depuis XAMPP :

```bash
sudo /opt/lampp/lampp start
```

Ouvrir ensuite le navigateur à cette adresse :

```text
http://localhost/mvc/Flight-MVC/public/
```

## 6. Comptes de démonstration

Le fichier `seed.sql` prévoit trois comptes :

| Rôle          | Adresse e-mail    |
| -------------- | ----------------- |
| Utilisateur    | jean@example.com  |
| Gestionnaire   | marie@example.com |
| Administrateur | admin@example.com |

Mot de passe commun indiqué dans le script :

```text
Demo1234!
```

Ces comptes ne seront disponibles qu'après correction et importation du script de données.

## 7. Fonctionnalités principales

- Inscription et connexion.
- Gestion du profil utilisateur.
- Modification du mot de passe.
- Réinitialisation du mot de passe.
- Gestion des catégories.
- Création, consultation et modification des tâches.
- Gestion des tâches supprimées.
- Historique des tâches.
- Administration des utilisateurs et des rôles.

## 8. Structure du projet

```text
Flight-MVC/
├── app/
│   ├── controllers/    # Traitement des requêtes
│   ├── models/         # Gestion des données
│   ├── securite/       # Authentification et autorisations
│   └── views/          # Interfaces utilisateur
├── config/             # Configuration de la base de données
├── database/           # Schéma et données initiales
├── public/              # Point d'entrée de l'application
│   ├── css/
│   ├── js/
│   └── index.php
├── routes/              # Définition des routes
├── cahier_des_charges_todo_mvc.md
└── README.md
```

## 9. Sécurité

- Mots de passe hachés avec `password_hash()`.
- Vérification des mots de passe avec `password_verify()`.
- Requêtes préparées avec PDO.
- Gestion des accès selon les rôles.
- Clés étrangères pour maintenir les relations entre les tables.
- Suppression logique des tâches grâce au champ `deleted_at`.
