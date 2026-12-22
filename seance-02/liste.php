<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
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
            <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
          </li> 
        </ul>  
        <button id="theme" class="btn btn-outline-secondary" type="button">Thème</button>  
      </div>
    </div>
  </nav>
  </header>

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
          <tr>
            <td>VP-001</td><td>Vidéoprojecteur</td><td><span class="badge text-bg-success">Disponible</span></td>
            <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
          </tr>
          <tr>
            <td>SB-001</td><td>Subwoofer</td><td><span class="badge text-bg-warning">Prêté</span></td>
            <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
          </tr>
          <tr>
            <td>SO-001</td><td>Sonorisation</td><td><span class="badge text-bg-danger">En panne</span></td>
            <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
          </tr>
          <tr>
            <td>EP-002</td><td>Écran Plat</td><td><span class="badge text-bg-success">Disponible</span></td>
            <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>

  <footer class="text-center text-body-secondary border-top py-3">
    <p>© 2026 ITUniversity</p>
  </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script >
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
