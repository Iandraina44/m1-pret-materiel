<?php
function chemin_courant(): string
{
    $chemin = ___($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : ___($chemin, '/');
}
