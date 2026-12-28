<main class="container my-4">
  <h1>Erreur <?= (int) $code ?></h1>
  <p><?= e($message) ?></p>
  <a href="<?= url('/') ?>" class="btn btn-primary">Retour à l'accueil</a>
</main>