<?php ob_start(); ?>
<h1><?= $produit ? 'Modifier' : 'Ajouter' ?> un produit</h1>
<!-- <h1>Ajouter un produit</h1> -->
<form method="post" enctype="multipart/form-data">
  <div class="mb-3"><label class="form-label">Nom</label>
    <input class="form-control" name="nom" value="<?= htmlspecialchars($produit['nom'] ?? '') ?>"></div>
  <div class="mb-3"><label class="form-label">Prix</label>
    <input class="form-control" name="prix" value="<?= htmlspecialchars((string) ($produit['prix'] ?? '')) ?>"></div>
  <div class="mb-3"><label class="form-label">Description</label>
    <textarea class="form-control" name="description"><?= htmlspecialchars($produit['description'] ?? '') ?></textarea></div>
  <div class="mb-3"><label class="form-label">Note (1 à 5)</label>
    <input class="form-control" type="number" min="1" max="5" name="note" value="<?= (int) ($produit['note'] ?? 3) ?>"></div>
  <div class="mb-3"><label class="form-label">Catégorie</label>
    <select class="form-select" name="categorie_id">
      <?php foreach ($categories as $c): ?>
        <option value="<?= (int) $c['id'] ?>" <?= ($produit['categorie_id'] ?? null) == $c['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($c['nom']) ?>
        </option>
      <?php endforeach; ?>
    </select></div>
  <div class="mb-3"><label class="form-label">Photo</label>
    <input class="form-control" type="file" name="photo"></div>
  <button class="btn btn-success">Enregistrer</button>
  <a class="btn btn-secondary" href="/admin/produits">Annuler</a>
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>