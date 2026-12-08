<?php

require_once __DIR__ . '/../../config/database.php';

class Product
{
    private $conn;

    public function __construct()
    {
        $this->conn = (new Database())->connect();
    }

    // Rechercher, filtrer, trier et paginer les produits
    public function paginate(
        $search = '',
        $category = '',
        $page = 1,
        $perPage = 10,
        $sort = 'nom',
        $direction = 'ASC'
    ) {
        $allowedSort = ['nom', 'reference', 'prix', 'created_at'];

        if (!in_array($sort, $allowedSort, true)) {
            $sort = 'nom';
        }

        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';

        $where = "
            WHERE (
                nom LIKE :nom
                OR reference LIKE :reference
                OR categorie LIKE :categorie
            )
        ";

        if ($category !== '') {
            $where .= " AND categorie = :category";
        }

        $searchValue = '%' . $search . '%';

        $params = [
            ':nom' => $searchValue,
            ':reference' => $searchValue,
            ':categorie' => $searchValue
        ];

        if ($category !== '') {
            $params[':category'] = $category;
        }

        $count = $this->conn->prepare(
            "SELECT COUNT(*) FROM products $where"
        );

        $count->execute($params);

        $total = (int) $count->fetchColumn();

        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, (int) $page), $pages);

        $offset = ($page - 1) * $perPage;

        $sql = "
            SELECT *
            FROM products
            $where
            ORDER BY $sort $direction
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->conn->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'pages' => $pages
        ];
    }

    // Récupérer un produit
    public function find($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM products WHERE id = :id"
        );

        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // Ajouter ou modifier un produit
    public function save($data, $id = null)
    {
        if ($id) {
            $sql = "
                UPDATE products
                SET nom = :nom,
                    reference = :reference,
                    categorie = :categorie,
                    prix = :prix,
                    stock = :stock
                WHERE id = :id
            ";
        } else {
            $sql = "
                INSERT INTO products
                (nom, reference, categorie, prix, stock)
                VALUES
                (:nom, :reference, :categorie, :prix, :stock)
            ";
        }

        $stmt = $this->conn->prepare($sql);

        $params = [
            ':nom' => $data['nom'],
            ':reference' => $data['reference'],
            ':categorie' => $data['categorie'],
            ':prix' => $data['prix'],
            ':stock' => $data['stock']
        ];

        if ($id) {
            $params[':id'] = $id;
        }

        return $stmt->execute($params);
    }

    // Supprimer un produit
    public function delete($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM products WHERE id = :id"
        );

        return $stmt->execute([':id' => $id]);
    }

    // Récupérer les produits disponibles
    public function all()
    {
        $stmt = $this->conn->query(
            "SELECT id, nom, reference, prix, stock
             FROM products
             WHERE stock > 0
             ORDER BY nom ASC"
        );

        return $stmt->fetchAll();
    }
        // Récupérer les variantes disponibles d'un produit
    public function getVariants($productId)
    {
        $sql = "
            SELECT id, taille, couleur, stock
            FROM product_variants
            WHERE product_id = :product_id
            AND stock > 0
            ORDER BY taille, couleur
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':product_id' => $productId
        ]);

        return $stmt->fetchAll();
    }
}
