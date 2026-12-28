<?php

function chemin_courant(): string
{
    return (new App\Core\Request())->chemin();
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