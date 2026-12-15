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
}