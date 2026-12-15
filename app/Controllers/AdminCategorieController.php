<?php

namespace App\Controllers;

use App\Models\CategorieModel;
use Flight;

class AdminCategorieController
{
    private CategorieModel $categorieModel;

    public function __construct()
    {
        $this->categorieModel = new CategorieModel(Flight::db());
    }

    public function liste(): void
    {
        Flight::render('admin/categories/liste', [
            'categories' => $this->categorieModel->findAll(),
        ]);
    }

    public function ajoutForm(): void
    {
        Flight::render('admin/categories/form', ['categorie' => null]);
    }

    public function ajoutTraitement(): void
    {
        $nom = trim(Flight::request()->data->nom ?? '');
        if ($nom !== '') {
            $this->categorieModel->insert($nom);
        }
        Flight::redirect('/admin/categories');
    }

    public function editForm(int $id): void
    {
        $categorie = $this->categorieModel->findById($id);
        if (!$categorie) {
            Flight::redirect('/admin/categories');
            return;
        }
        Flight::render('admin/categories/form', ['categorie' => $categorie]);
    }

    public function editTraitement(int $id): void
    {
        $nom = trim(Flight::request()->data->nom ?? '');
        if ($nom !== '') {
            $this->categorieModel->update($id, $nom);
        }
        Flight::redirect('/admin/categories');
    }

    public function delete(int $id): void
    {
        $this->categorieModel->delete($id);
        Flight::redirect('/admin/categories');
    }
}