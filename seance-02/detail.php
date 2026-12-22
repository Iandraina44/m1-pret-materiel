<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail | Prêt de matériel</title>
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
            <a class="nav-link" href="liste.php">Équipements</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" aria-current="page" href="formulaire.php">Nouveau prêt</a>
          </li>
        </ul>
        <button id="theme" class="btn btn-outline-secondary" type="button">Thème</button>  
      </div>
    </div>
  </nav>
  </header>

  <main class="container my-4">

    <p><a href="liste.php" class="btn btn-outline-primary">&larr; Retour à la liste</a></p>
    <div class="card">
        <div class="card-body">
            <h2 class="card-title">VP-001 Video Projecteur <span class="badge text-bg-success">Disponible</span></h2>
            <p class="card-text">Salle B12 · acheté en 2023</p>
            <a href="formulaire.php" class="btn btn-primary">Emprunter</a>
        </div>
    </div>
    <h3 class="mt-4">Historique des prêts</h3>
    <ul class="list-group">
      <li class="list-group-item">Rakoto: 12/11 &rarr; 14/11 </li>
    <li class="list-group-item">Rabe: 15/11 &rarr; 17/11 </li>
    </ul>

  </main>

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
