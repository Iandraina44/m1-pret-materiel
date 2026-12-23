<?php
require __DIR__ . '/inc/db.php';

$equipement_selectionne_id = (int) ($_GET['equipement'] ?? 0);

$pdo = connecter();
$equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

$erreurs = [];
$emprunteur = $email = $date_sortie = $date_retour = $remarques = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipement_selectionne_id = (int) ($_POST['equipement'] ?? 0);
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');

    if ($emprunteur === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if (!date_valide($date_sortie)) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!date_valide($date_retour)) {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    if (date_valide($date_sortie) && date_valide($date_retour) && $date_retour < $date_sortie) {
        $erreurs[] = 'Le retour prévu ne peut pas être avant la sortie.';
    }
    if (!in_array($equipement_selectionne_id, array_column($equipements, 'id'), true)) {
        $erreurs[] = "Cet équipement n'est pas disponible.";
    }

    // Étape 3 : si $erreurs est vide, enregistrer le prêt puis rediriger
    if (empty($erreurs)) {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$equipement_selectionne_id, $emprunteur, $email, $date_sortie, $date_retour, $remarques]);

        // Mettre à jour l'état de l'équipement à "Prêté"
        $stmt = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
        $stmt->execute(['Prêté', $equipement_selectionne_id]);

        $pdo->commit();
        header('Location: detail.php?id=' . $equipement_selectionne_id);
        exit;
    }
}

$titre = 'Nouveau prêt';
$page = 'formulaire';
require __DIR__ . '/inc/header.php';
?>

  <main class="container my-4">
    <h2>Nouveau prêt</h2>
    <?php if ($erreurs): ?>
    <div class="alert alert-danger" role="alert">
      <ul class="mb-0">
        <?php foreach ($erreurs as $erreur): ?>
        <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
    <form action="formulaire.php" method="post">

      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
      </div>

      <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select class="form-select" id="equipement" name="equipement">
          <?php foreach ($equipements as $eq): ?>
          <option value="<?= (int) $eq['id'] ?>" <?= $eq['id'] === $equipement_selectionne_id ? 'selected' : '' ?>><?= e($eq['designation']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($date_sortie) ?>" required>
        </div>

        <div class="col-md-6 mb-3">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($date_retour) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
