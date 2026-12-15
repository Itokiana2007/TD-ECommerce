<?php

use App\Controllers\HomeController;

require_once __DIR__ . '/../Controllers/ProduitController.php';
require_once __DIR__ . '/../Controllers/HomeController.php';

Flight::route('GET /', [HomeController::class, 'index']);

$produitController = new ProduitController();

Flight::route('GET /produits', [$produitController, 'index']);