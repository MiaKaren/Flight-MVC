<?php

require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/TaskHistory.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../securite/Auth.php';

class TaskController
{
    private function requirePost()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        Auth::requireValidCsrf();
    }

    private function validTaskData($titre, $description, $priorite, $statut)
    {
        return is_string($titre)
            && is_string($description)
            && is_string($priorite)
            && is_string($statut)
            && trim($titre) !== ''
            && in_array($priorite, ['basse', 'moyenne', 'haute'], true)
            && in_array($statut, ['en attente', 'en cours', 'terminée'], true);
    }

    private function validDate($date)
    {
        if ($date === null || $date === '') {
            return true;
        }

        if (!is_string($date)) {
            return false;
        }

        $parsed = DateTime::createFromFormat('!Y-m-d', $date);
        $errors = DateTime::getLastErrors();

        return $parsed !== false
            && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
            && $parsed->format('Y-m-d') === $date;
    }

    private function validCategory($categoryId, $userId)
    {
        if ($categoryId === null || $categoryId === '') {
            return true;
        }

        $categoryId = filter_var($categoryId, FILTER_VALIDATE_INT);

        if (!$categoryId || $categoryId < 1) {
            return false;
        }

        foreach ((new Category())->getAllByUser($userId) as $category) {
            if ((int) $category['id'] === (int) $categoryId) {
                return true;
            }
        }

        return false;
    }

    public function index()
    {
        Auth::requireLogin();

        $taskModel = new Task();

        if (Auth::isAdmin()) {
            $tasks = $taskModel->getAll();
        } else {
            $tasks = $taskModel->getAllByUser($_SESSION['user_id']);
        }

        require __DIR__ . '/../views/tasks/index.php';
    }

    public function create()
    {
        Auth::requireLogin();

        $categories = (new Category())->getAllByUser($_SESSION['user_id']);

        require __DIR__ . '/../views/tasks/create.php';
    }

    public function store()
    {
        Auth::requireLogin();
        $this->requirePost();

        $titre = $_POST['titre'] ?? '';
        $description = $_POST['description'] ?? '';
        $priorite = $_POST['priorite'] ?? 'moyenne';
        $statut = $_POST['statut'] ?? 'en attente';
        $dateLimite = $_POST['date_limite'] ?? null;
        $categoryId = $_POST['category_id'] ?? null;

        if (
            !$this->validTaskData($titre, $description, $priorite, $statut) ||
            !$this->validDate($dateLimite) ||
            !$this->validCategory($categoryId, $_SESSION['user_id'])
        ) {
            http_response_code(400);
            exit('Informations de tâche invalides.');
        }

        $data = [
            'titre' => trim($titre),
            'description' => trim($description),
            'priorite' => $priorite,
            'statut' => $statut,
            'date_limite' => $dateLimite ?: null,
            'user_id' => $_SESSION['user_id'],
            'category_id' => $categoryId ?: null
        ];

        if ((new Task())->create($data)) {
            header('Location: /mvc/Flight-MVC/public/tasks');
            exit;
        }

        http_response_code(500);
        exit("Impossible d'ajouter la tâche.");
    }

    public function edit()
    {
        Auth::requireLogin();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Identifiant invalide.');
        }

        $taskModel = new Task();
        $task = $taskModel->findById($id, $_SESSION['user_id']);

        if (!$task) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }

        $categories = (new Category())->getAllByUser($_SESSION['user_id']);

        require __DIR__ . '/../views/tasks/edit.php';
    }

    public function update()
    {
        Auth::requireLogin();
        $this->requirePost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        $titre = $_POST['titre'] ?? '';
        $description = $_POST['description'] ?? '';
        $priorite = $_POST['priorite'] ?? 'moyenne';
        $statut = $_POST['statut'] ?? 'en attente';
        $dateLimite = $_POST['date_limite'] ?? null;
        $categoryId = $_POST['category_id'] ?? null;

        if (
            !$id || $id < 1 ||
            !$this->validTaskData($titre, $description, $priorite, $statut) ||
            !$this->validDate($dateLimite) ||
            !$this->validCategory($categoryId, $_SESSION['user_id'])
        ) {
            http_response_code(400);
            exit('Informations de tâche invalides.');
        }

        $taskModel = new Task();
        $task = $taskModel->findById($id, $_SESSION['user_id']);

        if (!$task) {
            http_response_code(404);
            exit('Tâche introuvable.');
        }

        $data = [
            'titre' => trim($titre),
            'description' => trim($description),
            'priorite' => $priorite,
            'statut' => $statut,
            'date_limite' => $dateLimite ?: null,
            'category_id' => $categoryId ?: null
        ];

        if ($taskModel->update($id, $_SESSION['user_id'], $data)) {
            (new TaskHistory())->create($id, 'Tâche modifiée');

            header('Location: /mvc/Flight-MVC/public/tasks');
            exit;
        }

        http_response_code(500);
        exit('Impossible de modifier la tâche.');
    }

    public function delete()
    {
        Auth::requireLogin();
        $this->requirePost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Identifiant invalide.');
        }

        if ((new Task())->delete($id, $_SESSION['user_id'])) {
            (new TaskHistory())->create($id, 'Tâche mise à la corbeille');
        }

        header('Location: /mvc/Flight-MVC/public/tasks');
        exit;
    }

    public function show()
    {
        Auth::requireLogin();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Identifiant invalide.');
        }

        $task = (new Task())->findById($id, $_SESSION['user_id']);

        if (!$task) {
            http_response_code(404);
            exit('Tâche introuvable.');
        }

        require __DIR__ . '/../views/tasks/show.php';
    }

    public function trash()
    {
        Auth::requireLogin();

        $tasks = (new Task())->getTrash($_SESSION['user_id']);

        require __DIR__ . '/../views/tasks/trash.php';
    }

    public function restore()
    {
        Auth::requireLogin();
        $this->requirePost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Identifiant invalide.');
        }

        if ((new Task())->restore($id, $_SESSION['user_id'])) {
            (new TaskHistory())->create($id, 'Tâche restaurée');
        }

        header('Location: /mvc/Flight-MVC/public/tasks/trash');
        exit;
    }

    public function forceDelete()
    {
        Auth::requireLogin();
        $this->requirePost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Identifiant invalide.');
        }

        (new Task())->forceDelete($id, $_SESSION['user_id']);

        header('Location: /mvc/Flight-MVC/public/tasks/trash');
        exit;
    }
}
