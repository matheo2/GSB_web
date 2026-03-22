<?php

require_once 'config/Database.php';

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getUserByLogin($login)
    {
        $query = 'SELECT * FROM users WHERE login = :login AND actif = 1 LIMIT 1';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['login' => $login]);

        return $stmt->fetch();
    }

    public function authenticate($login, $password)
    {
        $user = $this->getUserByLogin($login);

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);

            return $user;
        }

        return false;
    }

    public function getUserById($id)
    {
        $query = 'SELECT id, login, nom, prenom, email, role, manager_id, actif, created_at, updated_at
                  FROM users
                  WHERE id = :id
                  LIMIT 1';
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    public function getSubordinates($managerId)
    {
        $query = 'SELECT id, login, nom, prenom, email
                  FROM users
                  WHERE role = :role AND manager_id = :manager_id AND actif = 1
                  ORDER BY nom ASC, prenom ASC';
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'role' => 'visiteur_medical',
            'manager_id' => $managerId,
        ]);

        return $stmt->fetchAll();
    }

    public function countSubordinates($managerId)
    {
        $query = 'SELECT COUNT(*) FROM users WHERE role = :role AND manager_id = :manager_id AND actif = 1';
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'role' => 'visiteur_medical',
            'manager_id' => $managerId,
        ]);

        return (int) $stmt->fetchColumn();
    }

    public function getRoleCounts()
    {
        $query = 'SELECT role, COUNT(*) AS total
                  FROM users
                  WHERE actif = 1
                  GROUP BY role';

        $rows = $this->db->query($query)->fetchAll();
        $counts = [
            'visiteur_medical' => 0,
            'responsable_secteur' => 0,
            'service_administratif' => 0,
        ];

        foreach ($rows as $row) {
            $counts[$row['role']] = (int) $row['total'];
        }

        return $counts;
    }
}
