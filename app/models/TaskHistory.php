<?php

require_once __DIR__ . '/../../config/database.php';

class TaskHistory
{
    private $conn;
    private $table = 'task_history';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Enregistrer une action sur une tâche
    public function create($taskId, $action)
    {
        $sql = "INSERT INTO {$this->table} (task_id, action)
                VALUES (:task_id, :action)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':task_id' => $taskId,
            ':action' => $action
        ]);
    }

    // Récupérer l'historique d'une tâche
    public function getByTask($taskId)
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE task_id = :task_id
                ORDER BY date_action DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':task_id' => $taskId]);

        return $stmt->fetchAll();
    }
}