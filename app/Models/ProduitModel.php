<?php

namespace app\Models;

use Flight;
use PDO;

class ProduitModel
{
    public function __construct(private PDO $db)
    {
    }

    // Récupérer un produit par son ID (instance)
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM produit WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $produit = $stmt->fetch(PDO::FETCH_ASSOC);
        return $produit ?: null;
    }

    // Supprimer un produit
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM produit WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    // Récupérer tous les produits avec leur catégorie
    public function findAllAvecCategorie(): array
    {
        $sql = "SELECT p.*, c.nom AS categorie_nom
                FROM produit p
                JOIN categorie c ON c.id = p.categorie_id
                ORDER BY p.id DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Insérer un produit
    public function insert(string $nom, float $prix, string $description, int $note, ?string $photo, int $categorieId): int
    {
        $sql = "INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES (?, ?, ?, ?, ?, ?)";
        $st = $this->db->prepare($sql);
        $st->execute([$nom, $prix, $description, $note, $photo, $categorieId]);
        return (int) $this->db->lastInsertId();
    }

    // Mettre à jour un produit
    public function update(int $id, string $nom, float $prix, string $description, int $note, ?string $photo, int $categorieId): bool
    {
        $sql = "UPDATE produit
                SET nom = ?, prix = ?, description = ?, note = ?, photo = ?, categorie_id = ?
                WHERE id = ?";
        $st = $this->db->prepare($sql);
        return $st->execute([$nom, $prix, $description, $note, $photo, $categorieId, $id]);
    }

    // Récupérer les produits d'une catégorie
    public function findByCategorie(int $categorieId): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, c.nom AS categorie_nom
             FROM produit p
             LEFT JOIN categorie c ON c.id = p.categorie_id
             WHERE p.categorie_id = :categorie_id
             ORDER BY p.id DESC'
        );
        $stmt->execute(['categorie_id' => $categorieId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Méthodes statiques utilisées par ProduitController
    public static function getAll(): array
    {
        $db = Flight::db();

        $sql = "SELECT p.*, c.nom AS categorie
                FROM produit p
                JOIN categorie c ON p.categorie_id = c.id";

        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById(int $id): ?array
    {
        $db = Flight::db();

        $sql = "SELECT p.*, c.nom AS categorie
                FROM produit p
                JOIN categorie c ON p.categorie_id = c.id
                WHERE p.id = :id";

        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $produit = $stmt->fetch(PDO::FETCH_ASSOC);
        return $produit ?: null;
    }
}