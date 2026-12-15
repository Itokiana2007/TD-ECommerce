<?php

use app\Controllers\AdminCategorieController;
use app\Controllers\AdminProduitController;
use app\Controllers\CategorieController;
use app\Controllers\HomeController;
use app\Controllers\ProduitController;

require_once __DIR__ . '/../Controllers/ProduitController.php';
require_once __DIR__ . '/../Controllers/HomeController.php';


Flight::route('GET /', [HomeController::class, 'index']);


Flight::route('GET /categorie/@id:[0-9]+', [$categorieController, 'show']);

$produitController = new ProduitController();

Flight::route('GET /produits', [$produitController, 'index']);

Flight::route('GET /produit/@id:[0-9]+', [$produitController, 'show']);



Flight::route('GET /admin/produits', [AdminProduitController::class, 'liste']);

Flight::route('GET /admin/produits/ajout', [AdminProduitController::class, 'ajoutForm']);

Flight::route('POST /admin/produits/ajout', [AdminProduitController::class, 'ajoutTraitement']);

Flight::route('GET /admin/produits/@id:[0-9]+/edit', [AdminProduitController::class, 'editForm']);
Flight::route('POST /admin/produits/@id:[0-9]+/edit', [AdminProduitController::class, 'editTraitement']);

Flight::route('POST /admin/produits/@id:[0-9]+/supprimer', [AdminProduitController::class, 'delete']);

Flight::route('POST /admin/produits/@id:[0-9]+/photos', [AdminProduitController::class, 'saveUploadedPhotos']);

Flight::route('POST /admin/produits/photos/@photoId:[0-9]+/supprimer', [AdminProduitController::class, 'deletePhoto']);


Flight::route('GET /admin/categories', [AdminCategorieController::class, 'liste']);
Flight::route('GET /admin/categories/ajout', [AdminCategorieController::class, 'ajoutForm']);
Flight::route('POST /admin/categories/ajout', [AdminCategorieController::class, 'ajoutTraitement']);
Flight::route('GET /admin/categories/@id:[0-9]+/edit', [AdminCategorieController::class, 'editForm']);
Flight::route('POST /admin/categories/@id:[0-9]+/edit', [AdminCategorieController::class, 'editTraitement']);
Flight::route('POST /admin/categories/@id:[0-9]+/supprimer', [AdminCategorieController::class, 'delete']);