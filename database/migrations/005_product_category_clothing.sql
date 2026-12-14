BEGIN TRANSACTION;

-- Ajouter la catégorie Vêtements si elle n'existe pas
INSERT OR IGNORE INTO product_categories (nom)
VALUES ('Vêtements');

-- Déplacer la robe dans la catégorie Vêtements
UPDATE products
SET categorie = 'Vêtements'
WHERE nom = 'Robe d''étés'
AND categorie = 'Accessoires';

COMMIT;
