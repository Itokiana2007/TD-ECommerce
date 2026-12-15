<?php

namespace app\Controllers;

use app\Models\CategorieModel;
use app\Models\ProduitModel;
use Flight;

class CategorieController
{
    public function show(int $id): void
    {
        $db = Flight::db();
        $categorieModel = new CategorieModel($db);
        $produitModel = new ProduitModel($db);

        $categorie = $categorieModel->findById($id);
        if (!$categorie) {
            Flight::notFound();
            return;
        }

        $produits = $produitModel->findByCategorie($id);
        Flight::render('produits', [
            'categorie' => $categorie,
            'produits'  => $produits,
        ]);
    }
}