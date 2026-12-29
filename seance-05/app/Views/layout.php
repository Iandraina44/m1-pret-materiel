<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre ?? 'Accueil') ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
      <div class="container-fluid">
        <a class="navbar-brand" href="<?= url('/') ?>">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link <?= (chemin_courant() ?? '') === '/equipements' ? 'active' : '' ?>" href="<?= url('/equipements') ?>" <?= (chemin_courant() ?? '') === '/equipements' ? 'aria-current="page"' : '' ?>>Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= (chemin_courant() ?? '') === '/prets/nouveau' ? 'active' : '' ?>" href="<?= url('/prets/nouveau') ?>" <?= (chemin_courant() ?? '') === '/prets/nouveau' ? 'aria-current="page"' : '' ?>>Nouveau prêt</a>
            </li>
          </ul>
          <button id="theme" class="btn btn-outline-secondary" type="button">Thème</button>
        </div>
      </div>
    </nav>
  </header>

  <?php if ($confirmation): ?>
    <div class="container mt-4">
      <div class="alert alert-success" role="alert"><?= e($confirmation) ?></div>
    </div>
  <?php endif; ?>

  <?= $contenu ?>


    <footer class="text-center text-body-secondary border-top py-3">
    <p>© 2026 ITUniversity</p>
  </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const bouton = document.getElementById("theme");
bouton.addEventListener("click", function () {
  const html = document.documentElement;
  if (html.getAttribute("data-bs-theme") === "dark") {
    html.setAttribute("data-bs-theme", "light");
  } else {
    html.setAttribute("data-bs-theme", "dark");
  }
});
</script>
</body>
</html>
