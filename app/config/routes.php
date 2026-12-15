<?php

use App\Controllers\HomeController;
use App\Controllers\AdminProduitController;

Flight::route('GET /', [HomeController::class, 'index']);

// liste des produits
Flight::route('GET /admin/produits',        [AdminProduitController::class, 'liste']);

// ajout d'un produit
Flight::route('GET /admin/produits/ajout',  [AdminProduitController::class, 'ajoutForm']);

// traitement de l'ajout d'un produit 
Flight::route('POST /admin/produits/ajout', [AdminProduitController::class, 'ajoutTraitement']);

// supp un produit
Flight::route('POST admin/produits/@id/supprimer', [AdminProduitController::class, 'delete']);


// ajout de photos
Flight::route('POST /admin/produits/@id/photos', [AdminProduitController::class, 'uploadSinglePhoto']);

// supp photo
Flight::route('POST /admin/produits/photos/@photoId/supprimer', [AdminProduitController::class, 'deletePhoto']);

require_once __DIR__ . '/../Controllers/ProduitController.php';
require_once __DIR__ . '/../Controllers/HomeController.php';

Flight::route('GET /', [HomeController::class, 'index']);

$produitController = new ProduitController();
// liste produits
Flight::route('GET /produits', [$produitController, 'index']);

// Fiche d'un produit
Flight::route('GET /produit/@id:[0-9]+', [$produitController, 'show']);
