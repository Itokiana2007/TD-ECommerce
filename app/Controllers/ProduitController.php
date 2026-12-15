<?php

require_once __DIR__ . '/../Models/ProduitModel.php';

class ProduitController
{
    public function index()
    {
        $produits = Produit::getAll();

        Flight::render('produits', [
            'produits' => $produits
        ]);
    }
    // Afficher la fiche d'un produit
    public function show($id){
        $produit = Produit::getById($id);
        if (!$produit) {
            Flight::notFound();
            return;
        }
        Flight::render('fiche', [
            'produit' => $produit
        ]);
    }
}