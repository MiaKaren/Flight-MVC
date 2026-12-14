-- =====================================================
-- SCHÉMA SQLITE - FLIGHT-MVC
-- =====================================================

PRAGMA foreign_keys = ON;

-- =====================================================
-- UTILISATEURS
-- =====================================================

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL CHECK (length(nom) <= 100),
    prenom TEXT NOT NULL CHECK (length(prenom) <= 100),
    email TEXT NOT NULL COLLATE NOCASE UNIQUE CHECK (length(email) <= 150),
    password TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'utilisateur'
        CHECK (role IN ('utilisateur', 'gestionnaire', 'administrateur')),
    is_active INTEGER NOT NULL DEFAULT 1
        CHECK (is_active IN (0, 1)),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- CATÉGORIES
-- =====================================================

CREATE TABLE IF NOT EXISTS categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL CHECK (length(nom) <= 100),
    user_id INTEGER NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
);

-- =====================================================
-- TÂCHES
-- =====================================================

CREATE TABLE IF NOT EXISTS tasks (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titre TEXT NOT NULL CHECK (length(titre) BETWEEN 1 AND 255),
    description TEXT,
    priorite TEXT NOT NULL DEFAULT 'moyenne'
        CHECK (priorite IN ('basse', 'moyenne', 'haute')),
    statut TEXT NOT NULL DEFAULT 'en attente'
        CHECK (statut IN ('en attente', 'en cours', 'terminée')),
    date_limite TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TEXT,
    user_id INTEGER NOT NULL,
    category_id INTEGER,
    FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
);

-- =====================================================
-- HISTORIQUE DES TÂCHES
-- =====================================================

CREATE TABLE IF NOT EXISTS task_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    task_id INTEGER NOT NULL,
    action TEXT NOT NULL,
    date_action TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (task_id) REFERENCES tasks(id)
        ON DELETE CASCADE
);
-- =====================================================
-- HISTORIQUE DES STATUTS DES COMMANDES
-- =====================================================

CREATE TABLE IF NOT EXISTS order_status_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    ancien_statut TEXT,
    nouveau_statut TEXT NOT NULL,
    user_id INTEGER,
    date_action TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL
);

-- =====================================================
-- RÉINITIALISATION DES MOTS DE PASSE
-- =====================================================

CREATE TABLE IF NOT EXISTS password_resets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    token_hash TEXT NOT NULL CHECK (length(token_hash) = 64),
    expires_at TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
);

-- =====================================================
-- CLIENTS
-- =====================================================

CREATE TABLE IF NOT EXISTS clients (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL DEFAULT '',
    email TEXT NOT NULL COLLATE NOCASE UNIQUE,
    telephone TEXT,
    adresse TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- PRODUITS
-- =====================================================

CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    reference TEXT NOT NULL UNIQUE,
    categorie TEXT,
    prix REAL NOT NULL CHECK (prix >= 0),
    stock INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0),
    image TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Catégories des vêtements
CREATE TABLE IF NOT EXISTS product_categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL COLLATE NOCASE UNIQUE
        CHECK(length(trim(nom)) BETWEEN 1 AND 100),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- COMMANDES
-- =====================================================

CREATE TABLE IF NOT EXISTS orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    numero TEXT NOT NULL UNIQUE,
    user_id INTEGER NOT NULL,
    status TEXT NOT NULL DEFAULT 'draft'
        CHECK (status IN ('draft', 'validated', 'delivered', 'cancelled')),
    total REAL NOT NULL DEFAULT 0 CHECK (total >= 0),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
);
-- =====================================================
-- VARIANTES DES PRODUITS (TAILLES ET COULEURS)
-- ======================== =============================

CREATE TABLE IF NOT EXISTS product_variants (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER NOT NULL,
    taille TEXT NOT NULL,
    couleur TEXT NOT NULL,
    stock INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0),
    FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE CASCADE,
    UNIQUE(product_id, taille, couleur)
);

-- =====================================================
-- LIGNES DE COMMANDES
-- =====================================================

CREATE TABLE IF NOT EXISTS order_lines (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    variant_id INTEGER NOT NULL,
    product_name TEXT NOT NULL,
    size TEXT NOT NULL,
    color TEXT NOT NULL,
    quantity INTEGER NOT NULL CHECK (quantity > 0),
    unit_price REAL NOT NULL CHECK (unit_price >= 0),

    FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE,

    FOREIGN KEY (product_id) REFERENCES products(id),

    FOREIGN KEY (variant_id) REFERENCES product_variants(id)
);
-- =====================================================
-- INDEX POUR AMÉLIORER LES RECHERCHES
-- =====================================================

CREATE INDEX IF NOT EXISTS idx_tasks_user_deleted
    ON tasks(user_id, deleted_at);

CREATE INDEX IF NOT EXISTS idx_tasks_user_status
    ON tasks(user_id, statut);

CREATE INDEX IF NOT EXISTS idx_tasks_user_due_date
    ON tasks(user_id, date_limite);

CREATE INDEX IF NOT EXISTS idx_categories_user
    ON categories(user_id);

CREATE INDEX IF NOT EXISTS idx_task_history_task
    ON task_history(task_id);

CREATE INDEX IF NOT EXISTS idx_clients_nom
    ON clients(nom, prenom);

CREATE INDEX IF NOT EXISTS idx_products_nom
    ON products(nom);

CREATE INDEX IF NOT EXISTS idx_orders_user_date
    ON orders(user_id, created_at);

CREATE INDEX IF NOT EXISTS idx_orders_status
    ON orders(status);

CREATE INDEX IF NOT EXISTS idx_order_lines_order
    ON order_lines(order_id);

CREATE INDEX IF NOT EXISTS idx_variants_product
    ON product_variants(product_id);
-- =====================================================
-- MISE À JOUR AUTOMATIQUE DE updated_at
-- =====================================================


CREATE TRIGGER IF NOT EXISTS trg_tasks_updated_at
AFTER UPDATE ON tasks
FOR EACH ROW
WHEN NEW.updated_at = OLD.updated_at
BEGIN
    UPDATE tasks
    SET updated_at = CURRENT_TIMESTAMP
    WHERE id = NEW.id;
END;

-- Synchronisation automatique du stock des produits avec leurs variantes.

-- Après l'ajout d'une variante.
CREATE TRIGGER IF NOT EXISTS trg_variant_stock_insert
AFTER INSERT ON product_variants
FOR EACH ROW
BEGIN
    UPDATE products
    SET stock = (
        SELECT COALESCE(SUM(stock), 0)
        FROM product_variants
        WHERE product_id = NEW.product_id
    )
    WHERE id = NEW.product_id;
END;

-- Après la modification d'une variante.
CREATE TRIGGER IF NOT EXISTS trg_variant_stock_update
AFTER UPDATE OF stock, product_id ON product_variants
FOR EACH ROW
BEGIN
    UPDATE products
    SET stock = (
        SELECT COALESCE(SUM(stock), 0)
        FROM product_variants
        WHERE product_id = NEW.product_id
    )
    WHERE id = NEW.product_id;

    UPDATE products
    SET stock = (
        SELECT COALESCE(SUM(stock), 0)
        FROM product_variants
        WHERE product_id = OLD.product_id
    )
    WHERE id = OLD.product_id
    AND OLD.product_id <> NEW.product_id;
END;

-- Après la suppression d'une variante.
CREATE TRIGGER IF NOT EXISTS trg_variant_stock_delete
AFTER DELETE ON product_variants
FOR EACH ROW
BEGIN
    UPDATE products
    SET stock = (
        SELECT COALESCE(SUM(stock), 0)
        FROM product_variants
        WHERE product_id = OLD.product_id
    )
    WHERE id = OLD.product_id;
END;
