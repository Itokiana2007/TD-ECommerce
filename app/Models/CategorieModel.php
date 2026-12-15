<?php

namespace App\Models;

use PDO;

class CategorieModel
{
    public function __construct(private PDO $db) {}

    // READ : récupérer toutes les catégories
    public function findAll(): array
    {
        return $this->db
            ->query('SELECT * FROM categorie ORDER BY id')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    // READ : récupérer une catégorie par son ID
    public function findById(int $id): array|false
    {
        $sql = 'SELECT * FROM categorie WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CREATE : ajouter une catégorie
    public function create(string $nom): bool
    {
        $sql = 'INSERT INTO categorie (nom) VALUES (:nom)';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nom' => $nom
        ]);
    }

    // UPDATE : modifier une catégorie
    public function update(int $id, string $nom): bool
    {
        $sql = 'UPDATE categorie SET nom = :nom WHERE id = :id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'nom' => $nom
        ]);
    }

    // DELETE : supprimer une catégorie
    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM categorie WHERE id = :id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id
        ]);
    }
}