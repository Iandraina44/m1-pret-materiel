<?php
// Actions provisoires : elles affichent leur nom pour tester le routeur
function action_accueil(): void
{
    $nombres = connecter()->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')->fetchAll(PDO::FETCH_KEY_PAIR);
    $couleurs = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

    vue('accueil', ['nombres' => $nombres, 'couleurs' => $couleurs], 'Accueil');
}

function action_liste(): void
{
    $q = trim($_GET['q'] ?? '');

    $requete = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $requete->execute(['%' . $q . '%']);
    $equipements = $requete->fetchAll();

    vue('liste', ['equipements' => $equipements, 'q' => $q], 'Équipements');
}
function action_detail(int $id): void
{
    // echo 'action_detail ' . $id;

    $requete = connecter()->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch();
    
    if (!$equipement) {
        erreur(404, 'Équipement introuvable');
    }

    $prets = connecter()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $prets->execute([$id]);
    $prets = $prets->fetchAll();

    vue('detail', ['equipement' => $equipement, 'prets' => $prets], 'Détail de l\'équipement');

}

function action_formulaire(): void
{
    // echo 'action_formulaire';
    $equipements = connecter()->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
    vue('formulaire', [
        'equipements' => $equipements,
        'equipement_selectionne_id' => (int) ($_GET['equipement'] ?? 0),
        'erreurs' => [],
        'emprunteur' => '',
        'email' => '',
        'date_sortie' => '',
        'date_retour' => '',
        'remarques' => '',
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();
    $equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
    $erreurs = [];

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

    if (empty($erreurs)) {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$equipement_selectionne_id, $emprunteur, $email, $date_sortie, $date_retour, $remarques]);

        $stmt = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
        $stmt->execute(['Prêté', $equipement_selectionne_id]);

        $pdo->commit();
        $_SESSION['confirmation'] = 'Prêt enregistré.';
        rediriger('/equipements/' . $equipement_selectionne_id);
    }
    vue('formulaire', [
        'equipements' => $equipements,
        'equipement_selectionne_id' => $equipement_selectionne_id,
        'erreurs' => $erreurs,
        'emprunteur' => $emprunteur,
        'email' => $email,
        'date_sortie' => $date_sortie,
        'date_retour' => $date_retour,
        'remarques' => $remarques,
    ], 'Nouveau prêt');
}


    function action_retour(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmt->execute([$id]);  
    $pret = $stmt->fetch();

    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
    }
    if ($pret['date_retour_effective']) {
        erreur(409, 'Ce prêt est déjà rendu.');
    }

    $pdo->beginTransaction();
    $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
    $stmt->execute([date('Y-m-d'), $id]);
    $stmt = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
    $stmt->execute(['Disponible', $pret['equipement_id']]);
    $pdo->commit();
    $_SESSION['confirmation'] = 'Retour enregistré.';

    rediriger('/equipements/' . $pret['equipement_id']);
}
