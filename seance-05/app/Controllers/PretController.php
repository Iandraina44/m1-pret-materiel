<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'equipement_selectionne_id' => (int) $this->requete->get('equipement'),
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
            'equipement_selectionne_id' => (int) $this->requete->post('equipement'),
            'emprunteur' => $this->requete->post('emprunteur'),
            'email' => $this->requete->post('email'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour' => $this->requete->post('date_retour'),
            'remarques' => $this->requete->post('remarques'),
        ];

        $erreurs = Pret::valider($valeurs);
        if ($erreurs) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        $_SESSION['confirmation'] = 'Prêt enregistré.';
        $this->rediriger('/equipements/' . $valeurs['equipement_selectionne_id']);
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);
        if (!$pret) {
            $this->erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective']) {
            $this->erreur(409, 'Ce prêt est déjà rendu.');
        }

        Pret::rendre($id);
        $_SESSION['confirmation'] = 'Retour enregistré.';
        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }

    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        $this->vue('formulaire', $valeurs + [
            'equipements' => Equipement::disponibles(),
            'erreurs' => $erreurs,
        ], 'Nouveau prêt');
    }
}