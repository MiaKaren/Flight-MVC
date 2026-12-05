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

        $totalTasks = count($tasks);
        $completedTasks = 0;
        $pendingTasks = 0;
        $inProgressTasks = 0;

        foreach ($tasks as $task) {
            if ($task['statut'] === 'terminee') {
                $completedTasks++;
            } elseif ($task['statut'] === 'en_cours') {
                $inProgressTasks++;
            } else {
                $pendingTasks++;
            }
        }

        require __DIR__ . '/../views/dashboard/index.php';
    }
}