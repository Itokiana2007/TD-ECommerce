<?php
namespace App\Models;

use PDO;
use Flight;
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
    public static function getAll()
    {
        $db = Flight::db();

        $sql = "SELECT 
                    p.*,
                    c.nom AS categorie
                FROM produit p
                JOIN categorie c ON p.categorie_id = c.id";

        $stmt = $db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function getById($id){
        $db = Flight::db();

        $sql = "SELECT 
                    p.*,
                    c.nom AS categorie
                FROM produit p
                JOIN categorie c ON p.categorie_id = c.id
                WHERE p.id = :id";

        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $produit = $stmt->fetch(PDO::FETCH_ASSOC);

        return $produit ?: null;
    }

    public function findByCategorie(int $categorieId): array
{
    $stmt = $this->db->prepare(
        'SELECT * FROM produits WHERE categorie_id = :categorie_id ORDER BY id DESC'
    );
    $stmt->execute(['categorie_id' => $categorieId]);
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}
}
    public static function getAll()
    {
        $db = Flight::db();

        $sql = "SELECT 
                    p.*,
                    c.nom AS categorie
                FROM produit p
                JOIN categorie c ON p.categorie_id = c.id";

        $stmt = $db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
    
 
