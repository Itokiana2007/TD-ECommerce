<?php ob_start(); ?>
<div class="d-flex justify-content-between mb-3">
  <h1>Produits</h1>
  <a class="btn btn-primary align-self-center" href="/admin/produits/ajout">+ Ajouter</a>
</div>
<table class="table table-striped">
  <tr><th>ID</th><th>Nom</th><th>Prix</th><th>Catégorie</th><th>Actions</th></tr>
  <?php foreach ($produits as $p): ?>
  <tr>
    <td><?= (int) $p['id'] ?></td>
    <td><?= htmlspecialchars($p['nom'] ?? '') ?></td>
    <td><?= number_format((float) ($p['prix'] ?? 0), 2) ?></td>
    <td><?= htmlspecialchars($p['categorie_nom'] ?? '') ?></td>
    <td>
      <form action="/admin/produits/<?= (int) $p['id'] ?>/supprimer" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce produit et toutes ses photos ?');">
        <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>