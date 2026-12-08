<?php

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../securite/Auth.php';

class ProductController
{
    // Afficher les produits
    public function index()
    {

        $q = trim($_GET['q'] ?? '');
        $category = trim($_GET['category'] ?? '');
        $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1;
        $sort = $_GET['sort'] ?? 'nom';
        $dir = $_GET['dir'] ?? 'ASC';

        $result = (new Product())->paginate(
            $q,
            $category,
            $page,
            10,
            $sort,
            $dir
        );

        $items = $result['items'];
        $total = $result['total'];
        $page = $result['page'];
        $pages = $result['pages'];

        // Récupérer les tailles et couleurs disponibles de chaque vêtement
        foreach ($items as &$product) {
            $product['variants'] = (new Product())->getVariants($product['id']);
        }
        unset($product);

        require __DIR__ . '/../views/products/index.php';
    }
    // Afficher la fiche détaillée d'un vêtement
    public function show()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            http_response_code(404);
            exit('Produit introuvable.');
        }

        $productModel = new Product();

        $product = $productModel->find($id);

        if (!$product) {
            http_response_code(404);
            exit('Produit introuvable.');
        }

        $variants = $productModel->getVariants($id);

        require __DIR__ . '/../views/products/show.php';
    }

    // Formulaire d'ajout
    public function create()
    {
        Auth::requireManager();

        $product = null;

        require __DIR__ . '/../views/products/form.php';
    }

    // Formulaire de modification
    public function edit()
    {
        Auth::requireManager();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        $product = $id ? (new Product())->find($id) : false;

        if (!$product) {
            http_response_code(404);
            exit('Produit introuvable.');
        }

        require __DIR__ . '/../views/products/form.php';
    }

    // Enregistrer un produit
    public function save()
    {
        Auth::requireManager();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        $prix = filter_var(
            $_POST['prix'] ?? null,
            FILTER_VALIDATE_FLOAT
        );

        $stock = filter_var(
            $_POST['stock'] ?? null,
            FILTER_VALIDATE_INT
        );

        $data = [
            'nom' => trim($_POST['nom'] ?? ''),
            'reference' => trim($_POST['reference'] ?? ''),
            'categorie' => trim($_POST['categorie'] ?? ''),
            'prix' => $prix,
            'stock' => $stock
        ];

        if (
            $data['nom'] === '' ||
            $data['reference'] === '' ||
            $prix === false ||
            $prix < 0 ||
            $stock === false ||
            $stock < 0
        ) {
            header('Location: /mvc/Flight-MVC/public/products?error=' . urlencode('Veuillez vérifier les informations du produit.'));
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        try {
            $ok = (new Product())->save($data, $id ?: null);
        } catch (PDOException $e) {
            $ok = false;
        }

        $message = $ok
            ? 'Produit enregistré avec succès'
            : 'Enregistrement impossible. Vérifiez la référence du produit.';

        $type = $ok ? 'success' : 'error';

        header('Location: /mvc/Flight-MVC/public/products?' . $type . '=' . urlencode($message));
        exit;
    }

    // Supprimer un produit
    public function delete()
    {
        Auth::requireManager();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            header('Location: /mvc/Flight-MVC/public/products?error=Identifiant invalide');
            exit;
        }

        try {
            $ok = (new Product())->delete($id);
        } catch (PDOException $e) {
            $ok = false;
        }

        $message = $ok
            ? 'Produit supprimé avec succès'
            : 'Suppression impossible. Ce produit est peut-être lié à une commande.';

        $type = $ok ? 'success' : 'error';

        header('Location: /mvc/Flight-MVC/public/products?' . $type . '=' . urlencode($message));
        exit;
    }
}