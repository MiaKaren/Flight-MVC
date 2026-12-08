<?php

require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/TaskHistory.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../securite/Auth.php';

class TaskController
{
    // Vérifier que l'utilisateur est connecté
    private function checkAuth()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /mvc/Flight-MVC/public/login');
            exit;
        }
    }

    // Afficher les tâches
    // Afficher les tâches
public function index()
{
    $this->checkAuth();

    $taskModel = new Task();

    if (Auth::isAdmin()) {
        // L'administrateur voit toutes les tâches
        $tasks = $taskModel->getAll();
    } else {
        // L'utilisateur voit uniquement ses tâches
        $tasks = $taskModel->getAllByUser($_SESSION['user_id']);
    }

    require __DIR__ . '/../views/tasks/index.php';
}

    // Afficher le formulaire d'ajout
    public function create()
    {
        $this->checkAuth();

        $categoryModel = new Category();
        $categories = $categoryModel->getAllByUser($_SESSION['user_id']);

        require __DIR__ . '/../views/tasks/create.php';
    }

    // Enregistrer une nouvelle tâche
    public function store()
    {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/tasks/create');
            exit;
        }

        $data = [
            'titre' => trim($_POST['titre'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'priorite' => $_POST['priorite'] ?? 'normale',
            'statut' => $_POST['statut'] ?? 'en_attente',
            'date_limite' => $_POST['date_limite'] ?? null,
            'user_id' => $_SESSION['user_id'],
            'category_id' => $_POST['category_id'] ?? null
        ];

        if ($data['titre'] === '') {
            $error = "Le titre est obligatoire.";

            $categoryModel = new Category();
            $categories = $categoryModel->getAllByUser($_SESSION['user_id']);

            require __DIR__ . '/../views/tasks/create.php';
            return;
        }

        $taskModel = new Task();

        if ($taskModel->create($data)) {
            header('Location: /mvc/Flight-MVC/public/tasks');
            exit;
        }

        $error = "Impossible d'ajouter la tâche.";
        require __DIR__ . '/../views/tasks/create.php';
    }

    // Afficher le formulaire de modification
    public function edit()
    {
        $this->checkAuth();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        $taskModel = new Task();
        $task = $taskModel->findById($id, $_SESSION['user_id']);

        if (!$task) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }

        $categoryModel = new Category();
        $categories = $categoryModel->getAllByUser($_SESSION['user_id']);

        require __DIR__ . '/../views/tasks/edit.php';
    }

    // Enregistrer les modifications
    public function update()
    {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /mvc/Flight-MVC/public/tasks');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        $data = [
            'titre' => trim($_POST['titre'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'priorite' => $_POST['priorite'] ?? 'normale',
            'statut' => $_POST['statut'] ?? 'en_attente',
            'date_limite' => $_POST['date_limite'] ?? null,
            'category_id' => $_POST['category_id'] ?? null
        ];

        if (!$id || $data['titre'] === '') {
            header('Location: /mvc/Flight-MVC/public/tasks');
            exit;
        }

        $taskModel = new Task();

        if ($taskModel->update($id, $_SESSION['user_id'], $data)) {
            $historyModel = new TaskHistory();
            $historyModel->create($id, 'Tâche modifiée');

            header('Location: /mvc/Flight-MVC/public/tasks');
            exit;
        }

        $error = "Impossible de modifier la tâche.";
        $task = $taskModel->findById($id, $_SESSION['user_id']);

        $categoryModel = new Category();
        $categories = $categoryModel->getAllByUser($_SESSION['user_id']);

        require __DIR__ . '/../views/tasks/edit.php';
    }

    // Supprimer une tâche (corbeille)
    public function delete()
    {
        $this->checkAuth();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            header('Location: /mvc/Flight-MVC/public/tasks');
            exit;
        }

        $taskModel = new Task();

        if ($taskModel->delete($id, $_SESSION['user_id'])) {
            $historyModel = new TaskHistory();
            $historyModel->create($id, 'Tâche mise à la corbeille');
        }

        header('Location: /mvc/Flight-MVC/public/tasks');
        exit;
    }
    public function show()
{
    $this->checkAuth();

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id) {
        header('Location: /mvc/Flight-MVC/public/tasks');
        exit;
    }

    $taskModel = new Task();
    $task = $taskModel->findById($id, $_SESSION['user_id']);

    if (!$task) {
        http_response_code(404);
        echo "Tâche introuvable.";
        exit;
    }

    require __DIR__ . '/../views/tasks/show.php';
}
public function trash()
{
    $this->checkAuth();

    $taskModel = new Task();
    $tasks = $taskModel->getTrash($_SESSION['user_id']);

    require __DIR__ . '/../views/tasks/trash.php';
}

    // Restaurer une tâche
    public function restore()
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            header('Location: /mvc/Flight-MVC/public/tasks/trash');
            exit;
        }

        $model = new Task();

        if ($model->restore($id, $_SESSION['user_id'])) {
            (new TaskHistory())->create($id, 'Tâche restaurée');
        }

        header('Location: /mvc/Flight-MVC/public/tasks/trash');
        exit;
    }

    // Supprimer définitivement une tâche
    public function forceDelete()
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            header('Location: /mvc/Flight-MVC/public/tasks/trash');
            exit;
        }

        $model = new Task();

        $model->forceDelete($id, $_SESSION['user_id']);

        header('Location: /mvc/Flight-MVC/public/tasks/trash');
        exit;
    }
}