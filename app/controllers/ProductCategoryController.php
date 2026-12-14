<?php

require_once __DIR__ . '/../models/ProductCategory.php';
require_once __DIR__ . '/../securite/Auth.php';

class ProductCategoryController
{
    private function checkAccess()
    {
        Auth::requireManager();
    }

    // Afficher les catégories
    public function index()
    {
        $this->checkAccess();

        $categoryModel = new ProductCategory();
        $categories = $categoryModel->all();

        require __DIR__ . '/../views/product-categories/index.php';
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        $this->checkAccess();

        $category = [
            'id' => '',
            'nom' => ''
        ];

        $title = 'Ajouter une catégorie';
        $action = 'store';

        require __DIR__ . '/../views/product-categories/form.php';
    }

    // Enregistrer une nouvelle catégorie
    public function store()
    {
        $this->checkAccess();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/product-categories');
            exit;
        }

        $nom = trim($_POST['nom'] ?? '');

        if ($nom === '' || strlen($nom) > 100) {
            header('Location: /mvc/Flight-MVC/public/product-categories/create?error=Nom invalide');
            exit;
        }

        $categoryModel = new ProductCategory();

        if ($categoryModel->exists($nom)) {
            header('Location: /mvc/Flight-MVC/public/product-categories/create?error=Cette catégorie existe déjà');
            exit;
        }

        try {
            $categoryModel->create($nom);

            header('Location: /mvc/Flight-MVC/public/product-categories?success=Catégorie ajoutée avec succès');
            exit;

        } catch (PDOException $e) {
            header('Location: /mvc/Flight-MVC/public/product-categories/create?error=Impossible d’ajouter cette catégorie');
            exit;
        }
    }

    // Afficher le formulaire de modification
    public function edit()
    {
        $this->checkAccess();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            header('Location: /mvc/Flight-MVC/public/product-categories?error=Identifiant invalide');
            exit;
        }

        $categoryModel = new ProductCategory();
        $category = $categoryModel->find($id);

        if (!$category) {
            header('Location: /mvc/Flight-MVC/public/product-categories?error=Catégorie introuvable');
            exit;
        }

        $title = 'Modifier une catégorie';
        $action = 'update';

        require __DIR__ . '/../views/product-categories/form.php';
    }

    // Enregistrer les modifications
    public function update()
    {
        $this->checkAccess();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/product-categories');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $nom = trim($_POST['nom'] ?? '');

        if (!$id || $nom === '' || strlen($nom) > 100) {
            header('Location: /mvc/Flight-MVC/public/product-categories?error=Informations invalides');
            exit;
        }

        $categoryModel = new ProductCategory();

        if (!$categoryModel->find($id)) {
            header('Location: /mvc/Flight-MVC/public/product-categories?error=Catégorie introuvable');
            exit;
        }

        if ($categoryModel->exists($nom, $id)) {
            header('Location: /mvc/Flight-MVC/public/product-categories/edit?id=' . $id . '&error=Cette catégorie existe déjà');
            exit;
        }

        try {
            $categoryModel->update($id, $nom);

            header('Location: /mvc/Flight-MVC/public/product-categories?success=Catégorie modifiée avec succès');
            exit;

        } catch (PDOException $e) {
            header('Location: /mvc/Flight-MVC/public/product-categories/edit?id=' . $id . '&error=Impossible de modifier cette catégorie');
            exit;
        }
    }

    // Supprimer une catégorie
    public function delete()
    {
        $this->checkAccess();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/product-categories');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            header('Location: /mvc/Flight-MVC/public/product-categories?error=Identifiant invalide');
            exit;
        }

        $categoryModel = new ProductCategory();

        if (!$categoryModel->find($id)) {
            header('Location: /mvc/Flight-MVC/public/product-categories?error=Catégorie introuvable');
            exit;
        }

        if ($categoryModel->isUsed($id)) {
            header('Location: /mvc/Flight-MVC/public/product-categories?error=Cette catégorie est utilisée par un produit');
            exit;
        }

        $categoryModel->delete($id);

        header('Location: /mvc/Flight-MVC/public/product-categories?success=Catégorie supprimée avec succès');
        exit;
    }
}