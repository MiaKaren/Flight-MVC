<?php

require_once __DIR__ . '/../../config/database.php';

class Client
{
    private $conn;

    public function __construct()
    {
        $this->conn = (new Database())->connect();
    }

    // Rechercher, trier et paginer les clients
    public function paginate($search = '', $page = 1, $perPage = 10, $sort = 'nom', $direction = 'ASC')
    {
        $allowedSort = ['nom', 'prenom', 'email', 'created_at'];

        if (!in_array($sort, $allowedSort, true)) {
            $sort = 'nom';
        }

        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';

        $where = "
            WHERE nom LIKE :nom
            OR prenom LIKE :prenom
            OR email LIKE :email
            OR telephone LIKE :telephone
        ";

        $searchValue = '%' . $search . '%';

        $count = $this->conn->prepare(
            "SELECT COUNT(*) FROM clients $where"
        );

        $count->execute([
            ':nom' => $searchValue,
            ':prenom' => $searchValue,
            ':email' => $searchValue,
            ':telephone' => $searchValue
        ]);

        $total = (int) $count->fetchColumn();

        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, (int) $page), $pages);

        $offset = ($page - 1) * $perPage;

        $sql = "
            SELECT *
            FROM clients
            $where
            ORDER BY $sort $direction
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':nom', $searchValue);
        $stmt->bindValue(':prenom', $searchValue);
        $stmt->bindValue(':email', $searchValue);
        $stmt->bindValue(':telephone', $searchValue);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'pages' => $pages
        ];
    }

    // Rechercher un client par identifiant
    public function find($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM clients WHERE id = :id"
        );

        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // Ajouter ou modifier un client
    public function save($data, $id = null)
    {
        if ($id) {
            $sql = "
                UPDATE clients
                SET nom = :nom,
                    prenom = :prenom,
                    email = :email,
                    telephone = :telephone,
                    adresse = :adresse
                WHERE id = :id
            ";
        } else {
            $sql = "
                INSERT INTO clients
                (nom, prenom, email, telephone, adresse)
                VALUES
                (:nom, :prenom, :email, :telephone, :adresse)
            ";
        }

        $stmt = $this->conn->prepare($sql);

        $params = [
            ':nom' => $data['nom'],
            ':prenom' => $data['prenom'],
            ':email' => $data['email'],
            ':telephone' => $data['telephone'],
            ':adresse' => $data['adresse']
        ];

        if ($id) {
            $params[':id'] = $id;
        }

        return $stmt->execute($params);
    }

    // Supprimer un client
    public function delete($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM clients WHERE id = :id"
        );

        return $stmt->execute([':id' => $id]);
    }
}