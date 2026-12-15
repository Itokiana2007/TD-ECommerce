<?php
namespace App\Controllers;
use App\Models\CategorieModel;
use App\Models\ProduitModel;
use Flight;

class AdminProduitController
{
    public function liste(): void
    {
        $produits = (new ProduitModel(Flight::db()))->findAllAvecCategorie();
        Flight::render('admin/produits/liste', ['produits' => $produits]);
    }

    // public function ajoutForm(): void
    // {
    //     Flight::render('admin/produits/form', [
    //         'categories' => (new CategorieModel(Flight::db()))->findAll(),
    //     ]);
    // }
    public function ajoutForm(): void
    {
        Flight::render('admin/produits/form', [
            'produit' => null,
            'categories' => (new CategorieModel(Flight::db()))->findAll(),
        ]);
    }


    public function ajoutTraitement(): void
    {
        $d = Flight::request()->data;

        $photo = null;
        if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            $photo = uniqid('p_', true) . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/../../public/uploads/' . $photo);
        }

        $produit = new ProduitModel(Flight::db());
        ($produit)->insert(
            trim($d->nom ?? ''),
            (float) ($d->prix ?? 0),
            trim($d->description ?? ''),
            (int) ($d->note ?? 0),
            $photo,
            (int) ($d->categorie_id ?? 0)
        );

        Flight::redirect('/admin/produits');
    }
}