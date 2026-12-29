<?php
namespace App\Controllers;

use Flight;
use App\Models\Equipement;
use App\Models\Pret;

class PretController 
{
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'equipement_selectionne_id' => (int) (Flight::request()->query->equipement ?? 0),
            'emprunteur' => '',
            'email' => '',
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
        ], []);
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'equipement_selectionne_id' => (int) (Flight::request()->data->equipement ?? 0),
            'emprunteur' => trim((string) (Flight::request()->data->emprunteur ?? '')),
            'email' => trim((string) (Flight::request()->data->email ?? '')),
            'date_sortie' => trim((string) (Flight::request()->data->date_sortie ?? '')),
            'date_retour' => trim((string) (Flight::request()->data->date_retour ?? '')),
            'remarques' => trim((string) (Flight::request()->data->remarques ?? '')),
        ];

        $erreurs = Pret::valider($valeurs);
        if ($erreurs) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        $_SESSION['confirmation'] = 'Prêt enregistré.';
        Flight::redirect('/equipements/' . $valeurs['equipement_selectionne_id']);
    }

    public function retour(string $id): void
    {
        $id = (int) $id;
        $pret = Pret::trouver($id);
        if (!$pret) {
            erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective']) {
            erreur(409, 'Ce prêt est déjà rendu.');
        }

        Pret::rendre($id);
        $_SESSION['confirmation'] = 'Retour enregistré.';
        Flight::redirect('/equipements/' . $pret['equipement_id']);
    }

    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        afficher('formulaire', $valeurs + [
            'equipements' => Equipement::disponibles(),
            'erreurs' => $erreurs,
        ], 'Nouveau prêt');
    }
}