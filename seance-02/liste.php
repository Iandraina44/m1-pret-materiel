<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

$titre = 'Équipements';
$page = 'liste';
require __DIR__ . '/inc/header.php';

?>


  <main class="container my-4">
    <h2>Équipements</h2>
    <div class="table-responsive">
      <table class="table table-hover table-striped">
        <thead>
          <tr>
            <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($equipements)): ?>
            <tr>
              <td colspan="4">Aucun équipement disponible.</td>
            </tr>
          <?php endif; ?>
          <?php foreach ($equipements as $eq): ?>
          <?php $couleur = match ($eq['etat']) {
                'Disponible' => 'success',
                'Prêté' => 'warning',
                'En panne' => 'danger'
            }; ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td><span class="badge text-bg-<?= $couleur ?>"><?= e($eq['etat']) ?></span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
