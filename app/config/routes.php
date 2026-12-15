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

