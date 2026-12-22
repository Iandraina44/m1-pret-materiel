# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU002453 |
| **Nom et prénom** | RABARISOA RANAIVO Iandraina ARivonjy |
| **Date** | 22-12-2026 |
| **Système** | Windows 11 Pro |

## 1. Version installée

PHP était déjà installé sur la machine, dans `D:\Software_ako\php-8-3-13`.

```text
> php -v
PHP 8.3.13 (cli) (built: Oct 22 2024 21:07:34) (NTS Visual C++ 2019 x64)
```

La séance 2 demande PHP 8.2 ou plus : la version 8.3.13 convient.

## 2. Problème rencontré

L'extension `pdo_sqlite`, nécessaire en séance 2, n'était pas chargée : `php -m` affichait seulement `PDO`, `pdo_mysql` et `pdo_pgsql`.

**Cause** : dans `D:\Software_ako\php-8-3-13\php.ini`, les lignes de l'extension étaient commentées (le `;` en début de ligne désactive la ligne). Le fichier `ext\php_pdo_sqlite.dll` était pourtant bien présent.

```ini
;extension=pdo_sqlite
;extension=sqlite3
```

## 3. Correction

- Sauvegarde du fichier de configuration : `php.ini.bak`
- Suppression du `;` devant les deux lignes dans `php.ini` :

```ini
extension=pdo_sqlite
extension=sqlite3
```

## 4. Vérification

```text
> php -m | findstr /i sqlite
pdo_sqlite
sqlite3

> php -r "new PDO('sqlite::memory:'); echo 'SQLite OK';"
SQLite OK
```

Test du serveur intégré avec une page `index.php` qui affiche la version de PHP :

```text
> php -S localhost:8765
(dans le navigateur) http://localhost:8765/  →  Serveur OK - PHP 8.3.13
```

PHP et SQLite sont prêts pour la séance 2.

## 5. Usage de l'IA

L'activation de l'extension et les vérifications ont été assiste par l'IA (Claude) à ma demande, après le diagnostic : PHP présent, `pdo_sqlite` absent. J'ai retenu que les extensions PHP s'activent dans `php.ini`, et qu'une ligne qui commence par `;` est un commentaire.
