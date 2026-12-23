<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
// Donne un tableau état => nombre, par exemple ['Disponible' => 2, 'Prêté' => 1]
$nombres = $pdo->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')->fetchAll(PDO::FETCH_KEY_PAIR);

// GROUP BY ne renvoie pas les états sans équipement : on part de la liste complète
$couleurs = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

$titre = 'Accueil';
$page = 'accueil';
require __DIR__ . '/inc/header.php';
?>

  <main class="container my-4">
    <h1>Prêt de matériel</h1>
    <p>Consultez les équipements et enregistrez un prêt.</p>
    <a href="liste.php" class="btn btn-primary">Voir les équipements</a>
    <a href="formulaire.php" class="btn btn-outline-primary">Nouveau prêt</a>

    <h2 class="mt-4">Équipements par état</h2>
    <div class="row g-3">
      <?php foreach ($couleurs as $etat => $couleur): ?>
      <div class="col-sm-4">
        <div class="card text-center">
          <div class="card-body">
            <p class="fs-1 mb-0"><?= (int) ($nombres[$etat] ?? 0) ?></p>
            <span class="badge text-bg-<?= $couleur ?>"><?= e($etat) ?></span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
