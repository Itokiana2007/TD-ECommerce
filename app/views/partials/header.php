<?php foreach ($categories as $c): ?>
  <li><a href="/categorie/<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></a></li>
<?php endforeach; ?>