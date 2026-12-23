<?php
require __DIR__ . '/inc/db.php';

$id = (int) ($_GET['id'] ?? 0);

$pdo = connecter();
$equipement = $pdo->prepare("SELECT * FROM equipements WHERE id = ?");
$equipement->execute([$id]);
$equipement = $equipement->fetch();

if (!$equipement) {
    http_response_code(404);
}

$prets = $pdo->prepare("SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC");
$prets->execute([$id]);
$prets = $prets->fetchAll();

$titre = 'Détail';
$page = 'detail';
require __DIR__ . '/inc/header.php';
?>

  <main class="container my-4">

    <p><a href="liste.php" class="btn btn-outline-primary">&larr; Retour à la liste</a></p>
    <div class="card">
        <div class="card-body">
          <?php if (!$equipement): ?>
            <p>Équipement introuvable.</p>
          <?php else: ?>
          <?php $couleur = match ($equipement['etat']) {
                'Disponible' => 'success',
                'Prêté' => 'warning',
                'En panne' => 'danger'
            }; ?>
            <h2 class="card-title"><?= e($equipement['reference']) ?> <?= e($equipement['designation']) ?> <span class="badge text-bg-<?= $couleur ?>"> <?= e($equipement['etat']) ?></span></h2>
            <!-- <p class="card-text">Salle B12 · acheté en 2023</p> -->
            <?php if ($equipement['etat'] === 'Disponible') { ?>
            <a href="formulaire.php?equipement=<?= $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
            <?php } ?>
          <?php endif; ?>
        </div>
    </div>
    <h3 class="mt-4">Historique des prêts</h3>
    <ul class="list-group">
      <?php foreach ($prets as $pret): ?>
      <li class="list-group-item"><?= e($pret['emprunteur']) ?>: <?= e($pret['date_sortie']) ?> 
      <?php if ($pret['date_retour_effective']): ?>
        rendu le <?= e($pret['date_retour_effective']) ?>
      <?php else: ?>
        en cours, retour prévu le <?= e($pret['date_retour_prevue']) ?>
      <?php endif; ?> </li>
      <?php endforeach; ?>
    </ul>

  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
