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
