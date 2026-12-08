-- =====================================================
-- FLIGHT-MVC : DONNEES DE DEMONSTRATION
-- Boutique de vêtements - SQLite
-- =====================================================

PRAGMA foreign_keys = ON;

-- =====================================================
-- 1. UTILISATEURS
-- Mot de passe commun : Demo1234!
-- =====================================================

INSERT OR IGNORE INTO users
(id, nom, prenom, email, password, role, is_active)
VALUES
(1, 'Rakoto', 'Jean', 'jean@example.com',
 '$2y$12$p1FgoyRzLYOWdTNlMEgCV.0auNsbI7.2oe.fKkQMmMUIJxcV1QRXm',
 'utilisateur', 1),

(2, 'Rabe', 'Marie', 'marie@example.com',
 '$2y$12$p1FgoyRzLYOWdTNlMEgCV.0auNsbI7.2oe.fKkQMmMUIJxcV1QRXm',
 'gestionnaire', 1),

(3, 'Andria', 'Paul', 'admin@example.com',
 '$2y$12$p1FgoyRzLYOWdTNlMEgCV.0auNsbI7.2oe.fKkQMmMUIJxcV1QRXm',
 'administrateur', 1);

-- =====================================================
-- 2. CATEGORIES
-- =====================================================

INSERT OR IGNORE INTO categories (id, nom, user_id)
VALUES
(1, 'Robes', 2),
(2, 'Pantalons', 2),
(3, 'Chemises', 2),
(4, 'T-shirts', 2),
(5, 'Vestes', 2);

-- =====================================================
-- 3. PRODUITS
-- =====================================================

INSERT OR IGNORE INTO products
(id, nom, reference, categorie, prix, stock)
VALUES
(1, 'Robe fleurie', 'VET-001', 'Robes', 85000, 20),
(2, 'Jean classique', 'VET-002', 'Pantalons', 95000, 15),
(3, 'Chemise blanche', 'VET-003', 'Chemises', 65000, 25),
(4, 'T-shirt basique', 'VET-004', 'T-shirts', 45000, 30),
(5, 'Veste en jean', 'VET-005', 'Vestes', 150000, 10);

-- =====================================================
-- 4. VARIANTES : TAILLES, COULEURS ET STOCKS
-- =====================================================

INSERT OR IGNORE INTO product_variants
(id, product_id, taille, couleur, stock)
VALUES
(1, 1, 'S', 'Rouge', 5),
(2, 1, 'M', 'Rouge', 8),
(3, 1, 'L', 'Bleu', 7),

(4, 2, 'M', 'Bleu', 5),
(5, 2, 'L', 'Bleu', 5),
(6, 2, 'XL', 'Noir', 5),

(7, 3, 'S', 'Blanc', 10),
(8, 3, 'M', 'Blanc', 10),
(9, 3, 'L', 'Blanc', 5),

(10, 4, 'S', 'Noir', 10),
(11, 4, 'M', 'Noir', 10),
(12, 4, 'L', 'Blanc', 10),

(13, 5, 'M', 'Bleu', 4),
(14, 5, 'L', 'Bleu', 3),
(15, 5, 'XL', 'Noir', 3);

-- =====================================================
-- 5. COMMANDES
-- =====================================================

INSERT OR IGNORE INTO orders
(id, numero, user_id, status, total, created_at, updated_at)
VALUES
(1, 'CMD-2026-001', 1, 'validated', 150000,
 '2026-12-01 09:00:00', '2026-12-01 09:00:00'),

(2, 'CMD-2026-002', 1, 'draft', 110000,
 '2026-12-03 10:30:00', '2026-12-03 10:30:00'),

(3, 'CMD-2026-003', 2, 'delivered', 150000,
 '2026-12-04 14:00:00', '2026-12-04 14:00:00'),

(4, 'CMD-2026-004', 1, 'cancelled', 45000,
 '2026-12-05 16:00:00', '2026-12-05 16:00:00');

-- =====================================================
-- 6. LIGNES DE COMMANDES
-- =====================================================

INSERT OR IGNORE INTO order_lines
(id, order_id, product_id, variant_id, product_name,
 size, color, quantity, unit_price)
VALUES
(1, 1, 1, 1, 'Robe fleurie', 'S', 'Rouge', 1, 85000),
(2, 1, 3, 7, 'Chemise blanche', 'S', 'Blanc', 1, 65000),

(3, 2, 4, 10, 'T-shirt basique', 'S', 'Noir', 1, 45000),
(4, 2, 4, 11, 'T-shirt basique', 'M', 'Noir', 1, 45000),
(5, 2, 3, 8, 'Chemise blanche', 'M', 'Blanc', 1, 20000),

(6, 3, 5, 13, 'Veste en jean', 'M', 'Bleu', 1, 150000),

(7, 4, 4, 12, 'T-shirt basique', 'L', 'Blanc', 1, 45000);
