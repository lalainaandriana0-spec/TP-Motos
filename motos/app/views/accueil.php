<?php ob_start(); ?>
<h1>Coopérative de livraison à moto</h1>
<p>Gestion des tournées, des pannes et des salaires des livreurs.</p>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
