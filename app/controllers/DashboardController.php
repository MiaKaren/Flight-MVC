<?php

require_once __DIR__ . '/../models/Task.php';

class DashboardController
{
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /mvc/Flight-MVC/public/login');
            exit;
        }

        $taskModel = new Task();

        $tasks = $taskModel->getAllByUser($_SESSION['user_id']);

        $total = count($tasks);
        $completed = 0;
        $pending = 0;
        $inProgress = 0;

        foreach ($tasks as $task) {
            if ($task['statut'] === 'terminée') {
                $completed++;
            } elseif ($task['statut'] === 'en cours') {
                $inProgress++;
            } elseif ($task['statut'] === 'en attente') {
                $pending++;
            }
        }

        require __DIR__ . '/../views/dashboard/index.php';
    }
}