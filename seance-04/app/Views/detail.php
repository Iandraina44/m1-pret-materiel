<main class="container my-4">

    <p><a href="<?= url('/equipements') ?>" class="btn btn-outline-primary">&larr; Retour à la liste</a></p>
    <div class="card">
        <div class="card-body">
          <?php if (!$equipement): ?>
            <p>Équipement introuvable.</p>
          <?php else: ?>
          <?php $couleur = classe_etat($equipement['etat']); ?>
            <h2 class="card-title"><?= e($equipement['reference']) ?> <?= e($equipement['designation']) ?> <span class="badge text-bg-<?= $couleur ?>"> <?= e($equipement['etat']) ?></span></h2>
            <?php if ($equipement['etat'] === 'Disponible') { ?>
            <a href="<?= url('/prets/nouveau?equipement=' . (int) $equipement['id']) ?>" class="btn btn-primary">Emprunter</a>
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
        <form action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>" method="post" class="d-inline">
          <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
        </form>
      <?php endif; ?> </li>
      <?php endforeach; ?>
    </ul>

  </main>
