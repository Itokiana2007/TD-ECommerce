<?php


namespace app\Controllers;
use Flight;
use app\Models\ProduitModel;

require_once __DIR__ . '/../Models/ProduitModel.php';

class ProduitController
{
    public function index()
    {
        $produits = ProduitModel::getAll();

        Flight::render('produits', [
            'produits' => $produits
        ]);
    }
    // Afficher la fiche d'un produit
    public function show($id){
        $produit = ProduitModel::getById($id);
        if (!$produit) {
            Flight::notFound();
            return;
        }
        Flight::render('fiche', [
            'produit' => $produit
        ]);
    }
}