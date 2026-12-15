<?php

namespace App\Models;

use PDO;

class PhotoModel
{
    public function __construct(private PDO $db) {}

    public function getByProduit(int $produitId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM produit_photos WHERE produit_id = :produit_id ORDER BY id ASC'
        );
        $stmt->execute(['produit_id' => $produitId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM produit_photos WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $photo = $stmt->fetch(PDO::FETCH_ASSOC);
        return $photo ?: null;
    }

    public function add(int $produitId, string $chemin): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO produit_photos (produit_id, chemin) VALUES (:produit_id, :chemin)'
        );
        $stmt->execute([
            'produit_id' => $produitId,
            'chemin'     => $chemin,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM produit_photos WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function deleteByProduit(int $produitId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM produit_photos WHERE produit_id = :produit_id');
        return $stmt->execute(['produit_id' => $produitId]);
    }
}