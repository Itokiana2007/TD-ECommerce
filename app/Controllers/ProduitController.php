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
}