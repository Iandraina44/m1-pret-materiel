<?php
require __DIR__ . '/inc/db.php';

$titre = 'Accueil';
$page = 'accueil';
require __DIR__ . '/inc/header.php';
?>

  <main class="container my-4">
    <h1>Prêt de matériel</h1>
    <p>Consultez les équipements et enregistrez un prêt.</p>
    <a href="liste.php" class="btn btn-primary">Voir les équipements</a>
    <a href="formulaire.php" class="btn btn-outline-primary">Nouveau prêt</a>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
