<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}
function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    exit;
}

function url(string $chemin): string
{
    return $chemin;   // un seul endroit à modifier si les adresses changent
}

function vue(string $gabarit, array $donnees, string $titre): void
{
    extract($donnees);
    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $confirmation = $_SESSION['confirmation'] ?? null;
    unset($_SESSION['confirmation']);
    $contenu = ob_get_clean();
    require RACINE . '/templates/layout.php';
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'success',
        'Prêté' => 'warning',
        'En panne' => 'danger',
    };
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}