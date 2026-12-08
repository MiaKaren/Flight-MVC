<?php

require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../securite/Auth.php';

class DashboardController
{
    public function index()
    {
        // Page publique pour les visiteurs
        if (!Auth::check()) {
            require __DIR__ . '/../views/dashboard/visitor.php';
            return;
        }

        $taskModel = new Task();

        if (Auth::isAdmin()) {
            $tasks = $taskModel->getAll();
        } else {
            $tasks = $taskModel->getAllByUser($_SESSION['user_id']);
        }

        $total = count($tasks);
        $completed = 0;
        $pending = 0;
        $inProgress = 0;
        $overdue = 0;

        $today = date('Y-m-d');

        foreach ($tasks as $task) {
            if ($task['statut'] === 'terminée') {
                $completed++;
            } elseif ($task['statut'] === 'en cours') {
                $inProgress++;
            } elseif ($task['statut'] === 'en attente') {
                $pending++;
            }

            if (
                !empty($task['date_limite']) &&
                $task['date_limite'] < $today &&
                $task['statut'] !== 'terminée'
            ) {
                $overdue++;
            }
        }

        require __DIR__ . '/../views/dashboard/index.php';
    }
}