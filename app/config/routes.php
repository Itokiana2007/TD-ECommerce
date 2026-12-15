<?php

use App\Controllers\HomeController;

require_once __DIR__ . '/../Controllers/ProduitController.php';
require_once __DIR__ . '/../Controllers/HomeController.php';

Flight::route('GET /', [HomeController::class, 'index']);

$produitController = new ProduitController();
// liste produits
Flight::route('GET /produits', [$produitController, 'index']);

// Fiche d'un produit
Flight::route('GET /produit/@id:[0-9]+', [$produitController, 'show']);