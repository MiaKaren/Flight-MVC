<?php

require_once __DIR__ . '/../models/ProductCategory.php';
require_once __DIR__ . '/../securite/Auth.php';
require_once __DIR__ . '/../../config/database.php';

class ProductAdminController
{
    private $conn;

    public function __construct()
    {
        $this->conn = (new Database())->connect();
    }

    private function checkAccess()
    {
        Auth::requireManager();
    }

    private function redirect($url)
    {
        header('Location: ' . $url);
    }

    // Récupérer les catégories disponibles
    private function getCategories()
    {
        $categoryModel = new ProductCategory();

        return $categoryModel->all();
    }

    // Vérifier les informations du produit
    private function validateProduct($data, $id = null)
    {
        $nom = trim($data['nom'] ?? '');
        $reference = trim($data['reference'] ?? '');
        $categoryId = filter_var(
            $data['category_id'] ?? '',
            FILTER_VALIDATE_INT
        );
        $prix = $data['prix'] ?? '';
        $stock = $data['stock'] ?? '';

        if ($nom === '' || strlen($nom) > 150) {
            return 'Le nom du vêtement est invalide.';
        }

        if ($reference === '' || strlen($reference) > 100) {
            return 'La référence est invalide.';
        }

        if (!$categoryId) {
            return 'Veuillez sélectionner une catégorie.';
        }

        $categoryModel = new ProductCategory();

        if (!$categoryModel->find($categoryId)) {
            return 'La catégorie sélectionnée n’existe pas.';
        }

        if (!is_numeric($prix) || (float) $prix < 0) {
            return 'Le prix doit être un nombre positif ou nul.';
        }

        if (
            filter_var($stock, FILTER_VALIDATE_INT) === false
            || (int) $stock < 0
        ) {
            return 'Le stock doit être un nombre entier positif ou nul.';
        }

        $sql = "
            SELECT COUNT(*)
            FROM products
            WHERE reference = :reference
        ";

        $params = [
            ':reference' => $reference
        ];

        if ($id !== null) {
            $sql .= " AND id != :id";
            $params[':id'] = $id;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        if ((int) $stmt->fetchColumn() > 0) {
            return 'Cette référence est déjà utilisée.';
        }

        return null;
    }

    // Enregistrer une image envoyée par le formulaire
    private function uploadImage()
    {
        if (!isset($_FILES['image'])) {
            return null;
        }

        if ($_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException("Erreur pendant l'envoi de l'image.");
        }

        if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            throw new RuntimeException("L'image ne doit pas dépasser 5 Mo.");
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['image']['tmp_name']);

        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($extensions[$mime])) {
            throw new RuntimeException(
                "Format invalide. Utilisez JPG, PNG ou WEBP."
            );
        }

        if (getimagesize($_FILES['image']['tmp_name']) === false) {
            throw new RuntimeException("Le fichier envoyé n'est pas une image valide.");
        }

        $directory = __DIR__ . '/../../public/uploads/products';

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = bin2hex(random_bytes(16));
        $filename .= '.' . $extensions[$mime];

        $destination = $directory . '/' . $filename;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
            throw new RuntimeException("Impossible d'enregistrer l'image.");
        }

        return 'uploads/products/' . $filename;
    }

    // Supprimer une ancienne image
    private function deleteImage($image)
    {
        if ($image === null || $image === '') {
            return;
        }

        $filename = basename($image);
        $path = __DIR__ . '/../../public/uploads/products/' . $filename;

        if (is_file($path)) {
            unlink($path);
        }
    }

    // Afficher le catalogue administratif
    public function index()
    {
        $this->checkAccess();

        $stmt = $this->conn->query("
            SELECT *
            FROM products
            ORDER BY created_at DESC, id DESC
        ");

        $products = $stmt->fetchAll();

        require __DIR__ . '/../views/admin-products/index.php';
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        $this->checkAccess();

        $product = [
            'id' => '',
            'nom' => '',
            'reference' => '',
            'categorie' => '',
            'prix' => '',
            'stock' => '',
            'image' => ''
        ];

        $categories = $this->getCategories();
        $title = 'Ajouter un vêtement';
        $action = 'store';

        require __DIR__ . '/../views/admin-products/form.php';
    }

    // Enregistrer un nouveau vêtement
    public function store()
    {
        $this->checkAccess();

        $error = $this->validateProduct($_POST);

        if ($error !== null) {
            $this->redirect(
                '/mvc/Flight-MVC/public/admin/products/create?error='
                . urlencode($error)
            );
            return;
        }

        $categoryModel = new ProductCategory();
        $category = $categoryModel->find((int) $_POST['category_id']);

        $image = null;

        try {
            $image = $this->uploadImage();

            $stmt = $this->conn->prepare("
                INSERT INTO products
                (nom, reference, categorie, prix, stock, image)
                VALUES
                (:nom, :reference, :categorie, :prix, :stock, :image)
            ");

            $stmt->execute([
                ':nom' => trim($_POST['nom']),
                ':reference' => trim($_POST['reference']),
                ':categorie' => $category['nom'],
                ':prix' => (float) $_POST['prix'],
                ':stock' => (int) $_POST['stock'],
                ':image' => $image
            ]);

            $this->redirect(
                '/mvc/Flight-MVC/public/admin/products?success='
                . urlencode('Vêtement ajouté avec succès.')
            );
            return;

        } catch (PDOException $e) {
            if ($image !== null) {
                $this->deleteImage($image);
            }

            error_log('ERREUR AJOUT VETEMENT : ' . $e->getMessage());

            $this->redirect(
                '/mvc/Flight-MVC/public/admin/products/create?error='
                . urlencode("Impossible d'ajouter ce vêtement.")
            );
            return;

        } catch (RuntimeException $e) {
            $this->redirect(
                '/mvc/Flight-MVC/public/admin/products/create?error='
                . urlencode($e->getMessage())
            );
            return;
        }
    }

    // Afficher le formulaire de modification
    public function edit()
    {
        $this->checkAccess();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            $this->redirect('/mvc/Flight-MVC/public/admin/products?error=Identifiant invalide');
            return;
        }

        $stmt = $this->conn->prepare("
            SELECT *
            FROM products
            WHERE id = :id
        ");

        $stmt->execute([':id' => $id]);
        $product = $stmt->fetch();

        if (!$product) {
            $this->redirect('/mvc/Flight-MVC/public/admin/products?error=Vêtement introuvable');
            return;
        }

        $categories = $this->getCategories();
        $title = 'Modifier un vêtement';
        $action = 'update';

        require __DIR__ . '/../views/admin-products/form.php';
    }

    // Enregistrer les modifications d'un vêtement
    public function update()
    {
        $this->checkAccess();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            $this->redirect('/mvc/Flight-MVC/public/admin/products?error=Identifiant invalide');
            return;
        }

        $stmt = $this->conn->prepare("
            SELECT *
            FROM products
            WHERE id = :id
        ");

        $stmt->execute([':id' => $id]);
        $oldProduct = $stmt->fetch();

        if (!$oldProduct) {
            $this->redirect('/mvc/Flight-MVC/public/admin/products?error=Vêtement introuvable');
            return;
        }

        $error = $this->validateProduct($_POST, $id);

        if ($error !== null) {
            $this->redirect(
                '/mvc/Flight-MVC/public/admin/products/edit?id=' . $id
                . '&error=' . urlencode($error)
            );
            return;
        }

        $categoryModel = new ProductCategory();
        $category = $categoryModel->find((int) $_POST['category_id']);

        $newImage = null;
        $image = $oldProduct['image'];
        $removeImage = isset($_POST['supprimer_image']);

        try {
            $newImage = $this->uploadImage();

            if ($newImage !== null) {
                $image = $newImage;
            } elseif ($removeImage) {
                $image = null;
            }

            $stmt = $this->conn->prepare("
                UPDATE products
                SET nom = :nom,
                    reference = :reference,
                    categorie = :categorie,
                    prix = :prix,
                    stock = :stock,
                    image = :image
                WHERE id = :id
            ");

            $stmt->execute([
                ':nom' => trim($_POST['nom']),
                ':reference' => trim($_POST['reference']),
                ':categorie' => $category['nom'],
                ':prix' => (float) $_POST['prix'],
                ':stock' => (int) $_POST['stock'],
                ':image' => $image,
                ':id' => $id
            ]);

            if (($newImage !== null || $removeImage) && !empty($oldProduct['image'])) {
                $this->deleteImage($oldProduct['image']);
            }

            $this->redirect(
                '/mvc/Flight-MVC/public/admin/products?success='
                . urlencode('Vêtement modifié avec succès.')
            );
            return;

        } catch (PDOException $e) {
            if ($newImage !== null) {
                $this->deleteImage($newImage);
            }

            error_log('ERREUR MODIFICATION VETEMENT : ' . $e->getMessage());

            $this->redirect(
                '/mvc/Flight-MVC/public/admin/products/edit?id=' . $id
                . '&error=' . urlencode('Impossible de modifier ce vêtement.')
            );
            return;

        } catch (RuntimeException $e) {
            $this->redirect(
                '/mvc/Flight-MVC/public/admin/products/edit?id=' . $id
                . '&error=' . urlencode($e->getMessage())
            );
            return;
        }
    }
}
