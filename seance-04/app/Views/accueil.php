<main class="container my-4">
    <h1>Prêt de matériel</h1>
    <p>Consultez les équipements et enregistrez un prêt.</p>
    <a href="<?= url('/equipements') ?>" class="btn btn-primary">Voir les équipements</a>
    <a href="<?= url('/prets/nouveau') ?>" class="btn btn-outline-primary">Nouveau prêt</a>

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
