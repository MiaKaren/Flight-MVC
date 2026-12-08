-- =====================================================
-- FLIGHT-MVC : DONNEES INITIALES DE DEMONSTRATION
-- Base de données : SQLite
-- =====================================================

PRAGMA foreign_keys = ON;

-- =====================================================
-- 1. UTILISATEURS
-- =====================================================

-- Mot de passe commun des comptes de démonstration :
-- Demo1234!
--
-- IMPORTANT : changer ces mots de passe avant toute
-- utilisation réelle de l'application.

INSERT OR IGNORE INTO users
(id, nom, prenom, email, password, role, is_active)
VALUES
(
    1,
    'Rakoto',
    'Jean',
    'jean@example.com',
    '$2y$12$p1FgoyRzLYOWdTNlMEgCV.0auNsbI7.2oe.fKkQMmMUIJxcV1QRXm',
    'utilisateur',
    1
),
(
    2,
    'Rabe',
    'Marie',
    'marie@example.com',
    '$2y$12$p1FgoyRzLYOWdTNlMEgCV.0auNsbI7.2oe.fKkQMmMUIJxcV1QRXm',
    'gestionnaire',
    1
),
(
    3,
    'Andria',
    'Paul',
    'admin@example.com',
    '$2y$12$p1FgoyRzLYOWdTNlMEgCV.0auNsbI7.2oe.fKkQMmMUIJxcV1QRXm',
    'administrateur',
    1
);

-- =====================================================
-- 2. CATEGORIES
-- =====================================================

INSERT OR IGNORE INTO categories
(id, nom, user_id)
VALUES
(1, 'Travail', 1),
(2, 'Etudes', 1),
(3, 'Personnel', 1),
(4, 'Projets', 2),
(5, 'Administration', 3);

-- =====================================================
-- 3. TACHES
-- =====================================================

INSERT OR IGNORE INTO tasks
(
    id,
    titre,
    description,
    priorite,
    statut,
    date_limite,
    user_id,
    category_id
)
VALUES
(
    1,
    'Terminer le projet MVC',
    'Finaliser les fonctionnalités principales de Flight-MVC.',
    'haute',
    'en cours',
    '2026-12-15',
    1,
    4
),
(
    2,
    'Réviser les bases de données',
    'Réviser SQL, SQLite et les relations entre les tables.',
    'moyenne',
    'en attente',
    '2026-12-20',
    1,
    2
),
(
    3,
    'Préparer le rapport',
    'Rédiger le rapport du projet informatique.',
    'haute',
    'en cours',
    '2026-12-18',
    2,
    4
),
(
    4,
    'Organiser les dossiers',
    'Classer les documents et les fichiers du projet.',
    'basse',
    'terminée',
    '2026-12-01',
    3,
    5
);

-- =====================================================
-- 4. HISTORIQUE DES TACHES
-- =====================================================

INSERT OR IGNORE INTO task_history
(id, task_id, action)
VALUES
(1, 1, 'Création de la tâche'),
(2, 1, 'Modification du statut : en cours'),
(3, 2, 'Création de la tâche'),
(4, 3, 'Création de la tâche'),
(5, 4, 'Création de la tâche'),
(6, 4, 'Tâche terminée');

-- =====================================================
-- 5. CLIENTS
-- =====================================================

INSERT OR IGNORE INTO clients
(
    id,
    nom,
    prenom,
    email,
    telephone,
    adresse
)
VALUES
(
    1,
    'Rakoto',
    'Jean',
    'jean.client@example.com',
    '0340000001',
    'Antananarivo'
),
(
    2,
    'Rabe',
    'Marie',
    'marie.client@example.com',
    '0340000002',
    'Toamasina'
),
(
    3,
    'Andria',
    'Paul',
    'paul.client@example.com',
    '0340000003',
    'Antsirabe'
),
(
    4,
    'Randria',
    'Sophie',
    'sophie.client@example.com',
    '0340000004',
    'Fianarantsoa'
);

-- =====================================================
-- 6. PRODUITS
-- =====================================================

INSERT OR IGNORE INTO products
(
    id,
    nom,
    reference,
    categorie,
    prix,
    stock
)
VALUES
(
    1,
    'Ordinateur portable',
    'PROD-001',
    'Informatique',
    2500000,
    10
),
(
    2,
    'Clavier',
    'PROD-002',
    'Accessoires',
    80000,
    25
),
(
    3,
    'Souris',
    'PROD-003',
    'Accessoires',
    45000,
    30
),
(
    4,
    'Ecran',
    'PROD-004',
    'Informatique',
    750000,
    8
),
(
    5,
    'Casque audio',
    'PROD-005',
    'Audio',
    120000,
    15
);

-- =====================================================
-- 7. COMMANDES
-- =====================================================

INSERT OR IGNORE INTO orders
(
    id,
    numero,
    client_id,
    user_id,
    statut,
    total,
    date_commande
)
VALUES
(
    1,
    'CMD-2026-001',
    1,
    2,
    'validée',
    2580000,
    '2026-12-01 09:00:00'
),
(
    2,
    'CMD-2026-002',
    2,
    2,
    'en attente',
    125000,
    '2026-12-03 10:30:00'
),
(
    3,
    'CMD-2026-003',
    3,
    3,
    'expédiée',
    750000,
    '2026-12-04 14:00:00'
),
(
    4,
    'CMD-2026-004',
    4,
    3,
    'annulée',
    120000,
    '2026-12-05 16:00:00'
);

-- =====================================================
-- 8. DETAILS DES COMMANDES
-- =====================================================

INSERT OR IGNORE INTO order_items
(
    id,
    order_id,
    product_id,
    quantite,
    prix_unitaire
)
VALUES
(1, 1, 1, 1, 2500000),
(2, 1, 2, 1, 80000),
(3, 2, 3, 1, 45000),
(4, 2, 5, 1, 120000),
(5, 3, 4, 1, 750000),
(6, 4, 5, 1, 120000);

-- =====================================================
-- FIN DES DONNEES INITIALES
-- =====================================================