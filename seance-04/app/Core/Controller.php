<?php
namespace App\Core;

class Controller
{
    public function __construct(protected Request $requete)
    {
    }

    protected function vue(string $gabarit, array $donnees, string $titre): void
    {
        extract($donnees);
        ob_start();
        require RACINE . '/app/Views/' . $gabarit . '.php';
        $confirmation = $_SESSION['confirmation'] ?? null;
        unset($_SESSION['confirmation']);
        $contenu = ob_get_clean();
        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $chemin): never
    {
       header('Location: ' . url($chemin));
       exit;
    }

    public function erreur(int $code, string $message): never
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
        exit;
    }
    protected function json(array $donnees): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }
}