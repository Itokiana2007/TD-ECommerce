<?php ob_start(); ?>
 <!-- contenu de acceuil -->
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>