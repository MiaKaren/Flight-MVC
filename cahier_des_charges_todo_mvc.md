# Projet : Application To-Do List en architecture MVC

## 1. Présentation du projet

L'application permet aux utilisateurs de créer et de gérer leurs tâches
quotidiennes.

Chaque utilisateur peut : - créer un compte et se connecter ; - ajouter,
consulter et modifier ses tâches ; - marquer une tâche comme terminée
; - supprimer et restaurer des tâches ; - organiser ses tâches par
catégorie et par priorité ; - consulter ses statistiques personnelles.

L'application possède deux rôles : - **Administrateur** : gère les
utilisateurs et consulte les statistiques générales. - **Utilisateur** :
gère uniquement ses propres tâches.

------------------------------------------------------------------------

## 2. Cahier des charges selon les 10 besoins

### Besoin 1 --- Authentification

**Objectif :** permettre à chaque utilisateur d'accéder à son compte de
manière sécurisée.

#### Fonctionnalités

-   [ ] Créer une page d'inscription.
-   [ ] Ajouter les champs : nom, prénom, adresse e-mail, mot de passe
    et confirmation du mot de passe.
-   [ ] Vérifier que l'adresse e-mail n'est pas déjà utilisée.
-   [ ] Vérifier la validité du mot de passe.
-   [ ] Enregistrer le compte dans la base de données.
-   [ ] Créer une page de connexion.
-   [ ] Vérifier les identifiants.
-   [ ] Mettre en place une session utilisateur.
-   [ ] Créer une fonctionnalité de déconnexion.
-   [ ] Prévoir une fonctionnalité « Mot de passe oublié »
    (facultative).

#### Règles de sécurité

-   [ ] Ne jamais enregistrer les mots de passe en clair.
-   [ ] Utiliser un système de hachage adapté.
-   [ ] Limiter les tentatives de connexion.
-   [ ] Gérer l'expiration de la session.

### Besoin 2 --- Autorisation

**Objectif :** contrôler les actions que chaque utilisateur peut
effectuer.

#### Administrateur

-   [ ] Consulter la liste des utilisateurs.
-   [ ] Consulter les statistiques générales.
-   [ ] Désactiver un compte utilisateur.

#### Utilisateur

-   [ ] Ajouter ses tâches.
-   [ ] Consulter ses tâches.
-   [ ] Modifier ses tâches.
-   [ ] Supprimer ses tâches.
-   [ ] Consulter ses statistiques personnelles.

#### Règles de sécurité

-   [ ] Empêcher un utilisateur d'accéder aux tâches d'un autre
    utilisateur.
-   [ ] Protéger les pages réservées aux administrateurs.
-   [ ] Vérifier les autorisations côté serveur.
-   [ ] Empêcher un utilisateur de modifier lui-même son rôle.

### Besoin 3 --- Navigation

**Objectif :** permettre à l'utilisateur de naviguer facilement dans
l'application.

#### Pages à créer

-   [ ] Page de connexion.
-   [ ] Page d'inscription.
-   [ ] Tableau de bord.
-   [ ] Page « Mes tâches ».
-   [ ] Page « Ajouter une tâche ».
-   [ ] Page « Détails d'une tâche ».
-   [ ] Page « Modifier une tâche ».
-   [ ] Page « Corbeille ».
-   [ ] Page « Profil et paramètres ».
-   [ ] Page 404 (page introuvable).

#### Éléments de navigation

-   [ ] Créer un menu principal.
-   [ ] Ajouter un lien vers chaque page.
-   [ ] Ajouter un bouton de retour lorsque c'est utile.
-   [ ] Mettre en évidence la page actuellement sélectionnée.
-   [ ] Empêcher l'accès aux pages privées sans connexion.
-   [ ] Rediriger vers la connexion si la session a expiré.

### Besoin 4 --- Liste

**Objectif :** afficher les tâches de manière organisée.

#### Fonctionnalités

-   [ ] Afficher toutes les tâches de l'utilisateur connecté.
-   [ ] Afficher le titre de chaque tâche.
-   [ ] Afficher sa date limite.
-   [ ] Afficher sa priorité.
-   [ ] Afficher sa catégorie.
-   [ ] Afficher son statut : à faire, en cours ou terminée.
-   [ ] Ajouter une barre de recherche.
-   [ ] Rechercher une tâche par son titre.
-   [ ] Filtrer les tâches par statut.
-   [ ] Filtrer les tâches par priorité.
-   [ ] Filtrer les tâches par catégorie.
-   [ ] Trier les tâches par date de création.
-   [ ] Trier les tâches par date limite.
-   [ ] Mettre en place une pagination.
-   [ ] Afficher un message lorsqu'aucune tâche n'existe.

#### Exemple de liste

  Tâche                      Priorité   Date limite   Statut
  -------------------------- ---------- ------------- ----------
  Réviser SQL                Haute      10/12/2026    En cours
  Faire les exercices Java   Moyenne    08/12/2026    À faire
  Terminer le rapport        Haute      06/12/2026    Terminée

### Besoin 5 --- Détail

**Objectif :** afficher toutes les informations concernant une tâche.

#### Fonctionnalités

-   [ ] Créer une page de détails.
-   [ ] Afficher le titre.
-   [ ] Afficher la description complète.
-   [ ] Afficher la date de création.
-   [ ] Afficher la date limite.
-   [ ] Afficher la priorité.
-   [ ] Afficher la catégorie.
-   [ ] Afficher le statut.
-   [ ] Afficher l'historique des modifications.
-   [ ] Ajouter un bouton « Modifier ».
-   [ ] Ajouter un bouton « Supprimer ».
-   [ ] Ajouter un bouton « Retour aux tâches ».

#### Règles

-   [ ] Gérer le cas où une tâche n'existe pas.
-   [ ] Empêcher l'accès aux détails d'une tâche appartenant à un autre
    utilisateur.
-   [ ] Ne pas afficher d'informations sensibles.

### Besoin 6 --- Formulaire

**Objectif :** permettre à l'utilisateur d'ajouter et de modifier ses
tâches.

#### Formulaire d'ajout

-   [ ] Ajouter un champ « Titre » (obligatoire).
-   [ ] Ajouter un champ « Description ».
-   [ ] Ajouter un champ « Catégorie ».
-   [ ] Ajouter un choix de priorité : basse, moyenne ou haute.
-   [ ] Ajouter un champ « Date limite ».
-   [ ] Ajouter un choix de statut : à faire, en cours ou terminée.

#### Formulaire de modification

-   [ ] Récupérer les anciennes informations.
-   [ ] Afficher les valeurs actuelles dans les champs.
-   [ ] Permettre la modification des informations.
-   [ ] Ajouter un bouton « Enregistrer ».
-   [ ] Ajouter un bouton « Annuler ».

#### Validation

-   [ ] Empêcher l'enregistrement d'un titre vide.
-   [ ] Limiter la longueur du titre.
-   [ ] Vérifier la validité de la date.
-   [ ] Vérifier que la priorité choisie est autorisée.
-   [ ] Vérifier les données côté serveur.
-   [ ] Conserver les données saisies en cas d'erreur de validation.

### Besoin 7 --- Suppression

**Objectif :** permettre de supprimer des tâches tout en évitant les
pertes accidentelles.

#### Fonctionnalités

-   [ ] Ajouter un bouton de suppression.
-   [ ] Afficher une fenêtre de confirmation.
-   [ ] Mettre en place une suppression logique (*soft delete*).
-   [ ] Créer une page « Corbeille ».
-   [ ] Afficher les tâches supprimées.
-   [ ] Ajouter une fonctionnalité de restauration.
-   [ ] Ajouter une fonctionnalité de suppression définitive.
-   [ ] Enregistrer la date de suppression.

#### Comportement attendu

Lorsqu'un utilisateur clique sur « Supprimer », une confirmation
apparaît : - **Annuler** : la tâche reste dans la liste. - **Confirmer**
: la tâche est déplacée dans la corbeille.

### Besoin 8 --- Tableau de bord

**Objectif :** permettre à l'utilisateur de visualiser rapidement l'état
de ses tâches.

#### Indicateurs

-   [ ] Afficher le nombre total de tâches.
-   [ ] Afficher le nombre de tâches à faire.
-   [ ] Afficher le nombre de tâches en cours.
-   [ ] Afficher le nombre de tâches terminées.
-   [ ] Afficher le nombre de tâches en retard.

#### Graphiques et raccourcis

-   [ ] Ajouter un graphique circulaire des tâches par statut.
-   [ ] Ajouter un graphique des tâches terminées par semaine.
-   [ ] Afficher les tâches urgentes.
-   [ ] Afficher les prochaines échéances.
-   [ ] Ajouter un raccourci « Ajouter une tâche ».
-   [ ] Ajouter un raccourci « Voir toutes les tâches ».
-   [ ] Ajouter un raccourci vers la corbeille.

#### Exemple d'indicateurs

  Indicateur           Valeur d'exemple
  ------------------ ------------------
  Total des tâches                   25
  À faire                            10
  En cours                            5
  Terminées                           8
  En retard                           2

### Besoin 9 --- Profil et paramètres

**Objectif :** permettre à l'utilisateur de gérer son compte.

#### Fonctionnalités

-   [ ] Afficher les informations personnelles.
-   [ ] Modifier son nom.
-   [ ] Modifier son prénom.
-   [ ] Modifier son adresse e-mail.
-   [ ] Changer son mot de passe.
-   [ ] Demander l'ancien mot de passe avant le changement.
-   [ ] Ajouter une préférence de thème clair/sombre (facultatif).
-   [ ] Ajouter une préférence de langue (facultatif).
-   [ ] Ajouter une préférence de notifications (facultatif).

#### Règles

-   [ ] Vérifier l'ancien mot de passe.
-   [ ] Vérifier que le nouvel e-mail n'est pas déjà utilisé.
-   [ ] Ne pas permettre la modification du rôle depuis le profil.
-   [ ] Conserver les préférences après déconnexion.

### Besoin 10 --- Retour utilisateur

**Objectif :** informer l'utilisateur du résultat de ses actions.

#### Messages de succès

-   [ ] « Tâche ajoutée avec succès. »
-   [ ] « Tâche modifiée avec succès. »
-   [ ] « Tâche supprimée avec succès. »
-   [ ] « Tâche restaurée avec succès. »
-   [ ] « Profil modifié avec succès. »

#### Messages d'erreur

-   [ ] « Le titre de la tâche est obligatoire. »
-   [ ] « Cette adresse e-mail est déjà utilisée. »
-   [ ] « Identifiants incorrects. »
-   [ ] « Vous n'avez pas l'autorisation d'effectuer cette action. »
-   [ ] « Cette tâche n'existe pas. »

#### Autres éléments

-   [ ] Ajouter un indicateur de chargement si nécessaire.
-   [ ] Afficher un message si la liste est vide.
-   [ ] Afficher une confirmation après une action.
-   [ ] Empêcher les doubles soumissions des formulaires.
-   [ ] Gérer les erreurs serveur sans afficher de détails techniques à
    l'utilisateur.

------------------------------------------------------------------------

## 3. Structure de la base de données

Pour commencer, l'application peut utiliser quatre tables.

### Table `users`

  Champ      Type indicatif   Description
  ---------- ---------------- --------------------
  id         INT              Identifiant
  nom        VARCHAR          Nom
  prenom     VARCHAR          Prénom
  email      VARCHAR          Adresse e-mail
  password   VARCHAR          Mot de passe haché
  role       VARCHAR          `admin` ou `user`

### Table `categories`

  Champ     Type indicatif   Description
  --------- ---------------- ------------------------------
  id        INT              Identifiant
  nom       VARCHAR          Nom de la catégorie
  user_id   INT              Propriétaire de la catégorie

Exemples de catégories : Études, Travail, Personnel et Loisirs.

### Table `tasks`

  Champ         Type indicatif       Description
  ------------- -------------------- -------------------------------
  id            INT                  Identifiant
  titre         VARCHAR              Titre de la tâche
  description   TEXT                 Description
  priorite      VARCHAR              Basse, moyenne ou haute
  statut        VARCHAR              À faire, en cours ou terminée
  date_limite   DATE                 Échéance
  created_at    DATETIME             Date de création
  updated_at    DATETIME             Dernière modification
  deleted_at    DATETIME, nullable   Date de suppression
  user_id       INT                  Propriétaire de la tâche
  category_id   INT, nullable        Catégorie associée

### Table `task_history`

  Champ         Type indicatif   Description
  ------------- ---------------- ------------------
  id            INT              Identifiant
  task_id       INT              Tâche concernée
  action        VARCHAR          Action effectuée
  date_action   DATETIME         Date de l'action

Cette table permet de conserver un historique des actions effectuées sur
les tâches.

------------------------------------------------------------------------

## 4. Architecture MVC du projet

Proposition d'organisation des fichiers :

``` text
todo-list/
├── app/
│   ├── models/
│   │   ├── User.php
│   │   ├── Task.php
│   │   ├── Category.php
│   │   └── TaskHistory.php
│   │
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── TaskController.php
│   │   ├── CategoryController.php
│   │   ├── DashboardController.php
│   │   └── ProfileController.php
│   │
│   └── views/
│       ├── auth/
│       │   ├── login.php
│       │   └── register.php
│       ├── tasks/
│       │   ├── index.php
│       │   ├── create.php
│       │   ├── edit.php
│       │   ├── show.php
│       │   └── trash.php
│       ├── dashboard/
│       │   └── index.php
│       ├── profile/
│       │   └── index.php
│       └── errors/
│           └── 404.php
│
├── config/
│   └── database.php
├── public/
│   ├── css/
│   ├── js/
│   └── index.php
└── routes/
    └── web.php
```

### Exemple du fonctionnement MVC pour l'ajout d'une tâche

1.  **View :** l'utilisateur remplit le formulaire.
2.  **Controller :** `TaskController.php` récupère les informations
    envoyées.
3.  **Model :** `Task.php` valide les données nécessaires et effectue
    l'enregistrement dans la base.
4.  **Controller :** récupère le résultat de l'opération.
5.  **View :** affiche un message de confirmation ou d'erreur.

------------------------------------------------------------------------

## 5. Ordre de réalisation du projet

    Étape Travail à réaliser                          Priorité
  ------- ------------------------------------------- -------------
        1 Créer la base de données                    Essentielle
        2 Mettre en place l'architecture MVC          Essentielle
        3 Développer l'inscription et la connexion    Essentielle
        4 Gérer les rôles et les autorisations        Essentielle
        5 Développer l'ajout de tâches                Essentielle
        6 Développer l'affichage des tâches           Essentielle
        7 Développer la modification                  Essentielle
        8 Développer la suppression et la corbeille   Essentielle
        9 Développer la recherche et les filtres      Importante
       10 Développer les détails d'une tâche          Importante
       11 Développer le tableau de bord               Importante
       12 Développer le profil et les paramètres      Importante
       13 Ajouter l'historique                        Secondaire
       14 Ajouter les graphiques                      Secondaire
       15 Tester les erreurs et la sécurité           Essentielle

------------------------------------------------------------------------

## 6. Scénarios de test

  -----------------------------------------------------------------------
  Test                                Résultat attendu
  ----------------------------------- -----------------------------------
  Connexion avec un mauvais mot de    Afficher un message d'erreur
  passe                               

  Accès au tableau de bord sans       Rediriger vers la connexion
  connexion                           

  Création d'une tâche sans titre     Refuser l'enregistrement

  Modification d'une tâche            Afficher les informations
                                      actualisées

  Suppression d'une tâche             Déplacer la tâche dans la corbeille

  Restauration d'une tâche            Faire réapparaître la tâche dans la
                                      liste

  Accès à la tâche d'un autre         Refuser l'accès
  utilisateur                         

  Recherche d'une tâche inexistante   Afficher « Aucun résultat »

  Accès à une page inexistante        Afficher la page 404

  Rafraîchissement de la page         Conserver les données enregistrées
  -----------------------------------------------------------------------

------------------------------------------------------------------------

## 7. Technologies proposées

Pour garder le projet simple :

-   **Backend :** PHP.
-   **Architecture :** MVC.
-   **Base de données :** MySQL ou PostgreSQL.
-   **Frontend :** HTML, CSS et JavaScript.
-   **Framework CSS :** Bootstrap (facultatif).

Il n'est pas nécessaire d'utiliser un framework PHP pour commencer à
comprendre le fonctionnement de MVC.

------------------------------------------------------------------------

## 8. Objectif final

À la fin du projet, l'application devra permettre à plusieurs
utilisateurs de gérer leurs tâches indépendamment, avec une
authentification sécurisée, des autorisations adaptées, une interface
organisée et des retours clairs après chaque action.

Il est conseillé de commencer par les fonctionnalités essentielles, puis
d'ajouter progressivement les fonctionnalités importantes et
secondaires.
