<?php
namespace App\Models;

use PDO;

class CategorieModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM categorie ORDER BY id')->fetchAll();
    }
}