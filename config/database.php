<?php

class Database
{
    private $conn;

    public function connect()
    {
        try {
            $databasePath = __DIR__ . '/../database/taches.sqlite';

            $this->conn = new PDO('sqlite:' . $databasePath);

            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->conn->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            $this->conn->exec('PRAGMA foreign_keys = ON');

            return $this->conn;

        } catch (PDOException $e) {
            die("Erreur de connexion à SQLite : " . $e->getMessage());
        }
    }
}