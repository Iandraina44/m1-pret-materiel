<?php

function chemin_courant(): string
{
    return rtrim(parse_url(Flight::request()->url, PHP_URL_PATH), '/') ?: '/';
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $chemin): string
{
    return $chemin;   
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'success',
        'Prêté' => 'warning',
        'En panne' => 'danger',
    };
}

function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

function afficher(string $gabarit, array $donnees, string $titre): void
{
    $confirmation = $_SESSION['confirmation'] ?? null;
    unset($_SESSION['confirmation']);

    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre, 'confirmation' => $confirmation]);
}

function erreur(int $code, string $message): never
{
    Flight::response()->status($code);
    afficher('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    Flight::stop();
    exit;
}