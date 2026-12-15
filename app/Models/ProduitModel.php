<?php
namespace App\Models;

use PDO;

class ProduitModel
{
    public function __construct(private PDO $db)
    {
    }
    
    // supp
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM produits WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    // get tous les produits avec leur categorie
    public function findAllAvecCategorie(): array
    {
        $sql = "SELECT p.*, c.nom AS categorie_nom
            FROM produit p JOIN categorie c ON c.id = p.categorie_id
            ORDER BY p.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    // insert un produit
    public function insert(string $nom, float $prix, string $description, int $note, ?string $photo, int $categorieId): int
    {
        $sql = "INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES (?,?,?,?,?,?)";
        $st = $this->db->prepare($sql);
        $st->execute([$nom, $prix, $description, $note, $photo, $categorieId]);
        return (int) $this->db->lastInsertId();
    }
}