<?php

require_once __DIR__ . '/../models/Category.php';

class CategoryController
{
    private function checkAuth()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /mvc/Flight-MVC/public/login');
            exit;
        }
    }

    // Ajouter une catégorie
    public function store()
    {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/tasks');
            exit;
        }

        $nom = trim($_POST['nom'] ?? '');

        if ($nom !== '') {
            $categoryModel = new Category();
            $categoryModel->create($nom, $_SESSION['user_id']);
        }

        header('Location: /mvc/Flight-MVC/public/tasks');
        exit;
    }

    // Modifier une catégorie
    public function update()
    {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/tasks');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $nom = trim($_POST['nom'] ?? '');

        if ($id && $nom !== '') {
            $categoryModel = new Category();
            $categoryModel->update($id, $nom, $_SESSION['user_id']);
        }

        header('Location: /mvc/Flight-MVC/public/tasks');
        exit;
    }

    // Supprimer une catégorie
    public function delete()
    {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/tasks');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $categoryModel = new Category();
            $categoryModel->delete($id, $_SESSION['user_id']);
        }

        header('Location: /mvc/Flight-MVC/public/tasks');
        exit;
    }
}