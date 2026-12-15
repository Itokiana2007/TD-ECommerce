<?php
$isEdit = !empty($produit['id']);
$actionUrl = $isEdit
    ? '/admin/produits/' . (int) $produit['id'] . '/edit'
    : '/admin/produits/ajout';
?>
<?php ob_start(); ?>
<div class="d-flex justify-content-between mb-3">
  <h1><?= $isEdit ? 'Modifier le produit' : 'Ajouter un produit' ?></h1>
  <a class="btn btn-secondary align-self-center" href="/admin/produits">Retour</a>
</div>

<form action="<?= htmlspecialchars($actionUrl) ?>" method="POST" enctype="multipart/form-data">
  <div class="mb-3">
    <label for="nom" class="form-label">Nom</label>
    <input type="text" id="nom" name="nom" class="form-control" value="<?= htmlspecialchars($produit['nom'] ?? '') ?>" required>
  </div>

  <div class="mb-3">
    <label for="prix" class="form-label">Prix</label>
    <input type="number" step="0.01" id="prix" name="prix" class="form-control" value="<?= htmlspecialchars((string) ($produit['prix'] ?? '')) ?>" required>
  </div>

  <div class="mb-3">
    <label for="categorie_id" class="form-label">Catégorie</label>
    <select id="categorie_id" name="categorie_id" class="form-select" required>
      <?php foreach ($categories as $c): ?>
        <option value="<?= (int) $c['id'] ?>" <?= ((int) ($produit['categorie_id'] ?? 0) === (int) $c['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($c['nom']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea id="description" name="description" class="form-control" rows="3"><?= htmlspecialchars($produit['description'] ?? '') ?></textarea>
  </div>

  <div class="mb-3">
    <label for="photo" class="form-label">Photo principale</label>
    <input type="file" id="photo" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp">
  </div>

  <div class="mb-3">
    <label for="photos" class="form-label">Photos supplémentaires (sélection multiple)</label>
    <input type="file" id="photos" name="photos[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
  </div>

  <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Mettre à jour' : 'Enregistrer' ?></button>
</form>

<?php if (!empty($photos)): ?>
  <hr class="my-4">
  <h5>Photos supplémentaires actuelles</h5>
  <div class="d-flex flex-wrap gap-3 mt-2">
    <?php foreach ($photos as $ph): ?>
      <div class="border p-2 text-center">
        <img src="/<?= htmlspecialchars(ltrim($ph['chemin'], '/')) ?>" alt="Photo" style="width:120px; height:120px; object-fit:cover;" class="d-block mb-2">
        <form action="/admin/produits/photos/<?= (int) $ph['id'] ?>/supprimer" method="POST" onsubmit="return confirm('Supprimer cette photo ?');">
          <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>