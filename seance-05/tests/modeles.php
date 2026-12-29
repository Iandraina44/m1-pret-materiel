<?php
define('DB_FILE', __DIR__ . '/../data/test-' . time() . '.sqlite');
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';
require RACINE . '/app/helpers.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;
    if ($condition) {
        echo "OK: $message\n";
    } else {
        echo "ÉCHEC: $message\n";
        $echecs++;
    }
}

Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

$valeurs = [
    'equipement_selectionne_id' => 3,
    'emprunteur' => 'Rabe',
    'email' => 'rabe@example.com',
    'date_sortie' => '2026-12-28',
    'date_retour' => '2026-12-30',
    'remarques' => '',
];

verifier(count(Equipement::tous()) === 4 && count(Equipement::tous('cam')) === 1, 'tous() sans et avec recherche');
verifier(Equipement::trouver(3)['reference'] === 'RP-003' && Equipement::trouver(999) === false, 'trouver() existant et inexistant');
verifier(count(Equipement::disponibles()) === 2, 'disponibles() renvoie 2 équipements');

verifier(Pret::valider($valeurs) === [], 'valider() accepte un prêt correct');
verifier(isset(Pret::valider(['email' => 'dadsadggsajdgsdas'] + $valeurs)['email']), 'valider() refuse un e-mail invalide');
verifier(isset(Pret::valider(['equipement_selectionne_id' => 2] + $valeurs)['equipement']), 'valider() refuse un équipement déjà prêté');

verifier(Pret::valider(['date_retour' => '2027-01-11'] + $valeurs) === [], 'valider() accepte un prêt de 14 jours');
verifier(isset(Pret::valider(['date_retour' => '2027-01-12'] + $valeurs)['date_retour']), 'valider() refuse un prêt de 15 jours');

Pret::enregistrer($valeurs);
verifier(Equipement::trouver(3)['etat'] === 'Prêté', 'enregistrer() passe l\'équipement à « Prêté »');

Pret::rendre(4); // schema.sql crée déjà 3 prêts
verifier(Equipement::trouver(3)['etat'] === 'Disponible', 'rendre() repasse l\'équipement à « Disponible »');

echo $echecs === 0 ? "Tous les tests passent.\n" : "$echecs échec(s).\n";

Database::fermer();
unlink(DB_FILE);
exit($echecs === 0 ? 0 : 1);
