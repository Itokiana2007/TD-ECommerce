<?php ob_start(); ?>
<h1>Ajouter un produit</h1>
<form method="post" action="/admin/produits/ajout" enctype="multipart/form-data">
  <div class="mb-3"><label class="form-label">Nom</label>
    <input class="form-control" name="nom"></div>
  <div class="mb-3"><label class="form-label">Prix</label>
    <input class="form-control" name="prix"></div>
  <div class="mb-3"><label class="form-label">Description</label>
    <textarea class="form-control" name="description"></textarea></div>
  <div class="mb-3"><label class="form-label">Note (1 à 5)</label>
    <input class="form-control" type="number" min="1" max="5" name="note" value="3"></div>
  <div class="mb-3"><label class="form-label">Catégorie</label>
    <select class="form-select" name="categorie_id">
      <?php foreach ($categories as $c): ?>
        <option value="<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="mb-3"><label class="form-label">Photo</label>
    <input class="form-control" type="file" name="photo"></div>
  <button class="btn btn-success">Enregistrer</button>
  <a class="btn btn-secondary" href="/admin/produits">Annuler</a>
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>