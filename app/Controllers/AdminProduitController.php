<?php

namespace App\Controllers;

use App\Models\CategorieModel;
use App\Models\PhotoModel;
use App\Models\ProduitModel;
use Flight;

class AdminProduitController
{
    private ProduitModel $produitModel;
    private CategorieModel $categorieModel;
    private PhotoModel $photoModel;
    private string $publicDir;
    private string $uploadDir;

    public function __construct()
    {
        $db = Flight::db();
        $this->produitModel = new ProduitModel($db);
        $this->categorieModel = new CategorieModel($db);
        $this->photoModel = new PhotoModel($db);
        $this->publicDir = realpath(dirname(__DIR__, 2) . '/public') ?: dirname(__DIR__, 2) . '/public';
        $this->uploadDir = $this->publicDir . '/uploads/';
    }

    public function liste(): void
    {
        $produits = $this->produitModel->findAllAvecCategorie();
        Flight::render('admin/produits/liste', ['produits' => $produits]);
    }

    public function ajoutForm(): void
    {
        Flight::render('admin/produits/form', [
            'produit' => null,
            'categories' => $this->categorieModel->findAll(),
        ]);
    }

    public function ajoutTraitement(): void
    {
        $d = Flight::request()->data;

        $photo = $this->uploadSinglePhoto($_FILES['photo'] ?? null);

        $produitId = $this->produitModel->insert(
            trim($d->nom ?? ''),
            (float) ($d->prix ?? 0),
            trim($d->description ?? ''),
            (int) ($d->note ?? 0),
            $photo,
            (int) ($d->categorie_id ?? 0)
        );

        if (!empty($_FILES['photos']) && $produitId) {
            $this->saveUploadedPhotos((int) $produitId, $_FILES['photos']);
        }

        Flight::redirect('/admin/produits');
    }

    public function delete(int $id): void
    {
        if ($id <= 0) {
            Flight::redirect('/admin/produits');
            return;
        }

        $photos = $this->photoModel->getByProduit($id);
        foreach ($photos as $photo) {
            if (!empty($photo['chemin'])) {
                $this->removeFileFromDisk($photo['chemin']);
            }
        }

        $this->photoModel->deleteByProduit($id);
        $this->produitModel->delete($id);

        Flight::redirect('/admin/produits');
    }

    public function deletePhoto(int $photoId): void
    {
        $photo = $this->photoModel->findById($photoId);

        if ($photo) {
            if (!empty($photo['chemin'])) {
                $this->removeFileFromDisk($photo['chemin']);
            }
            $this->photoModel->delete($photoId);
            Flight::redirect('/admin/produits/' . (int) $photo['produit_id'] . '/edit');
            return;
        }

        Flight::redirect('/admin/produits');
    }

    private function uploadSinglePhoto(?array $file): ?string
    {
        if (empty($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0775, true);
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = uniqid('p_', true) . '.' . $ext;

        if (move_uploaded_file($file['tmp_name'], $this->uploadDir . $filename)) {
            return $filename;
        }

        return null;
    }

    public function saveUploadedPhotos(int $produitId, array $files): void
    {
        if (empty($files['name']) || !is_array($files['name'])) {
            return;
        }

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0775, true);
        }

        $allowedMime = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        $count = count($files['name']);
        for ($i = 0; $i < $count; $i++) {
            if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                continue;
            }

            $tmpName = $files['tmp_name'][$i];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $tmpName);
            finfo_close($finfo);

            if (!isset($allowedMime[$mime])) {
                continue;
            }

            $extension = $allowedMime[$mime];
            $filename = uniqid('prod_' . $produitId . '_', true) . '.' . $extension;

            if (move_uploaded_file($tmpName, $this->uploadDir . $filename)) {
                $this->photoModel->add($produitId, 'uploads/' . $filename);
            }
        }
    }

    private function removeFileFromDisk(string $relativePath): void
    {
        $cleanPath = ltrim($relativePath, '/');
        $fullPath = $this->publicDir . '/' . $cleanPath;
        $realFullPath = realpath($fullPath);
        $realPublicDir = realpath($this->publicDir);

        if (
            $realFullPath !== false &&
            $realPublicDir !== false &&
            str_starts_with($realFullPath, $realPublicDir . DIRECTORY_SEPARATOR) &&
            is_file($realFullPath)
        ) {
            unlink($realFullPath);
        }
    }

    public function editForm(int $id): void
    {
        $produit = $this->produitModel->findById($id);
        if (!$produit) {
            Flight::redirect('/admin/produits');
            return;
        }

        Flight::render('admin/produits/form', [
            'produit'    => $produit,
            'categories' => $this->categorieModel->findAll(),
            'photos'     => $this->photoModel->getByProduit($id),
        ]);
    }

    public function editTraitement(int $id): void
    {
        $produit = $this->produitModel->findById($id);
        if (!$produit) {
            Flight::redirect('/admin/produits');
            return;
        }

        $d = Flight::request()->data;
        $photo = $produit['photo'] ?? null;

        // Remplacement éventuel de la photo principale
        $nouvellePhoto = $this->uploadSinglePhoto($_FILES['photo'] ?? null);
        if ($nouvellePhoto !== null) {
            if (!empty($photo)) {
                $this->removeFileFromDisk('uploads/' . $photo);
            }
            $photo = $nouvellePhoto;
        }

        $this->produitModel->update(
            $id,
            trim($d->nom ?? ''),
            (float) ($d->prix ?? 0),
            trim($d->description ?? ''),
            (int) ($d->note ?? 0),
            $photo,
            (int) ($d->categorie_id ?? 0)
        );

        // Ajout de nouvelles photos multiples
        if (!empty($_FILES['photos'])) {
            $this->saveUploadedPhotos($id, $_FILES['photos']);
        }

        Flight::redirect('/admin/produits/' . $id . '/edit');
    }
}