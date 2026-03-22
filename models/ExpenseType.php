<?php

require_once 'config/Database.php';

class ExpenseType
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllActive()
    {
        $query = 'SELECT id, code, libelle, description, plafond_recommande
                  FROM types_frais
                  WHERE actif = 1
                  ORDER BY libelle ASC';

        return $this->db->query($query)->fetchAll();
    }
}
