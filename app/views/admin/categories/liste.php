<?php ob_start(); ?>
<div class="d-flex justify-content-between mb-3">
  <h1>Catégories</h1>
  <a class="btn btn-primary align-self-center" href="/admin/categories/ajout">+ Ajouter</a>
</div>
<table class="table table-striped">
  <tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Actions</th>
  </tr>
  <?php foreach ($categories as $c): ?>
  <tr>
    <td><?= (int) $c['id'] ?></td>
    <td><?= htmlspecialchars($c['nom'] ?? '') ?></td>
    <td>
      <a href="/admin/categories/<?= (int) $c['id'] ?>/edit" class="btn btn-sm btn-warning">Modifier</a>
      <form action="/admin/categories/<?= (int) $c['id'] ?>/supprimer" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cette catégorie ?');">
        <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>