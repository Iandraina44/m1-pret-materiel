<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre ?? 'Accueil') ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
      <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link <?= ($page ?? '') === 'liste' ? 'active' : '' ?>" href="liste.php" <?= ($page ?? '') === 'liste' ? 'aria-current="page"' : '' ?>>Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= ($page ?? '') === 'formulaire' ? 'active' : '' ?>" href="formulaire.php" <?= ($page ?? '') === 'formulaire' ? 'aria-current="page"' : '' ?>>Nouveau prêt</a>
            </li>
          </ul>
          <button id="theme" class="btn btn-outline-secondary" type="button">Thème</button>
        </div>
      </div>
    </nav>
  </header>
