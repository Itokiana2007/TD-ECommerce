<?php

class Produit
{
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
}