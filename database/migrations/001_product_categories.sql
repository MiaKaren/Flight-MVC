CREATE TABLE IF NOT EXISTS product_categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL COLLATE NOCASE UNIQUE
        CHECK(length(trim(nom)) BETWEEN 1 AND 100),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Importer les catégories déjà utilisées par les produits.
INSERT OR IGNORE INTO product_categories (nom)
SELECT DISTINCT TRIM(categorie)
FROM products
WHERE categorie IS NOT NULL
AND TRIM(categorie) != '';
