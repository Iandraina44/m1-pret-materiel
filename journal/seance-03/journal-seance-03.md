# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU002453 |
| **Nom et prénom** | RABARISOA RANAIVO Iandraina ARivonjy |
| **Date** | 23/12/2026 et 28/12/2026 |
| **Durée réelle** | Environ 2 h 50, sans les pauses |
| **Dépôt public** | https://github.com/Iandraina44/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | `19d994b` |
| **Système et version de PHP** | Windows 11 Pro, PHP 8.3.13 (extension `pdo_sqlite` activée) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | x | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | x | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | x | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | x | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | x | ☐ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. On doit mettre `include` header et footer sur chaque page.
2. Code mal organisé : dans un même fichier, on a la logique métier et la gestion du frontend.
3. Code éparpillé : si jamais le nom d'une table change, on édite beaucoup plus de fichiers par rapport à un framework.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 23/12, 21:32 - 21:45 | 1 | Affiché la méthode, l'URI et le chemin dans `public/index.php` ; complété `chemin_courant()` dans `src/helpers.php` et déplacé `e()` ; créé `src/config.php` (3 constantes) et `src/db.php` (connexion ouverte une seule fois) | Constantes écrites sans `const`, donc erreur de syntaxe ; `RACINE` mise à `/` au lieu du dossier du projet ; condition inversée dans `connecter()` (`!== null`) ; confusion entre `inc/db.php` et `src/db.php` | `const` pour les valeurs simples, `define()` avec `dirname(__DIR__)` pour `RACINE` ; `static $pdo = null` et `=== null` : le 2e appel renvoie la même connexion. |
| 23/12, 21:49 - 22:31 | 2 | Complété les motifs de `src/routes.php` et les trous de `src/router.php` ; créé 6 actions provisoires dans `src/actions.php` et une fonction `erreur()` provisoire ; `public/index.php` charge les fichiers et appelle `repartir()` | Comprendre comment `$action(...)` peut appeler une fonction | `$action` contient le nom d'une fonction (par exemple `action_detail`), et PHP appelle la fonction qui porte ce nom |
| 28/12, 10:53 - 12:29 | 3 | Migré les pages une par une : SQL et vérifications dans `src/actions.php`, HTML dans `templates/`, mise en page commune dans `layout.php` avec `vue()` ; ajouté `url()`, `rediriger()`, `classe_etat()` et la page d'erreur ; créé le retour d'un prêt | `Cannot redeclare action_accueil()` :  liens vers des adresses qui n'existent pas (`/prets/formulaire`, `/prets/enregistrer`) probleme autocomplete ; | Desactiver l'auto complete (copilot) |
| 28/12, 12:25 - 12:30 | 4 | Testé les 9 requêtes du tableau, avec le code HTTP de chacune | Quel code renvoyer pour un prêt déjà rendu : l'adresse et la méthode sont bonnes | Code 409 (conflit) avec le message « Ce prêt est déjà rendu. » ; aucune autre correction nécessaire |
| 28/12, 14:43 - 15:01 | 5 | Sur une copie locale du projet, mis la base dans `public/` et testé `/pret.sqlite`, puis remis la base dans `data/` et testé les fichiers protégés | Aucune, pas de nouveau code à écrire | Le projet n'a pas été modifié : la base reste dans `data/` |
| 28/12, 15:01 - 15:08 | 6 | Défi B : message « Prêt enregistré. » ou « Retour enregistré. » affiché une seule fois, grâce à la session PHP | Garder le message après la redirection, car une variable normale est perdue entre deux pages | Message mis dans `$_SESSION` avant `rediriger()` ; `vue()` le copie dans `$confirmation`, puis le supprime de la session avec `unset` |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : avant `rtrim`, `/equipements` et `/equipements/` sont deux chemins différents : le second ne correspondrait pas à la route `/equipements` et donnerait une erreur 404. Après `rtrim`, la barre finale est enlevée et les deux donnent `/equipements`.
>
> Avec `public/` comme racine, le navigateur ne peut accéder qu'aux fichiers de ce dossier. Si la racine était `seance-03/`, on pourrait ouvrir directement `/src/db.php` ou télécharger la base avec `/data/pret.sqlite`.
>
> Observation des 4 adresses (`/`, `/equipements`, `/equipements/3?q=cam`, `/n-importe-quoi`) : l'URI et le chemin changent à chaque fois. La méthode reste `GET`. La requête est vide sauf pour `/equipements/3?q=cam`, où elle vaut `q=cam` : l'URI contient ce paramètre, mais pas le chemin. `index.php` répond à toutes les adresses, même à `/n-importe-quoi`.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` sort les valeurs d'un tableau pour les donner une par une à la fonction. Pour `/equipements/3`, le tableau vaut `[3]` et PHP appelle `action_detail(3)`. Si le tableau est vide, la fonction est appelée sans paramètre, comme `action_liste()`.
>
> 404 veut dire que l'adresse n'existe pas (`/equipements/abc`). 405 veut dire que l'adresse existe, mais pas avec cette méthode (`POST /equipements`). On sait donc si l'erreur vient de l'adresse ou de la méthode.
>
> Ce qui est capturé dans l'adresse est du texte (`'3'`). En le convertissant dans le routeur, on le fait une seule fois pour toutes les routes, et chaque action reçoit directement un entier (`int $id`). En séance 2, il fallait écrire `(int)` dans chaque page.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul, `public/index.php`. Les autres fichiers PHP sont dans `src/` et `templates/`, en dehors de `public/`, donc le navigateur ne peut pas les ouvrir.
>
> Chaque ancienne page contenait le chargement de `db.php`, l'ouverture de la connexion, `$titre` et `$page`, et les `require` de l'en-tête et du pied de page. Maintenant, `index.php` charge les fichiers une fois et `vue()` ajoute la mise en page. La couleur de l'état, écrite dans la liste et dans le détail, est aussi dans une seule fonction, `classe_etat()`.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : ils ne doivent jamais être dans le dossier public. On y met seulement ce que le navigateur doit recevoir : `index.php`, le CSS, les images. Il ne faut pas non plus mettre les mots de passe et la base sur GitHub, d'où la ligne `data/*.sqlite` dans `.gitignore`.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil | Oui |
| `GET /equipements/` | 200, la liste : `rtrim` enlève la barre finale | Oui |
| `GET /equipements/3?q=x` | 200, page du Raspberry Pi 4 : `?q=x` ne fait pas partie du chemin | Oui |
| `GET /equipements/999` | 404, « Équipement introuvable » : la route existe mais pas l'équipement | Oui |
| `GET /equipements/abc` | 404, « Page introuvable. » : `\d+` accepte seulement des chiffres | Oui |
| `POST /equipements` | 405 : l'adresse existe seulement en GET | Oui |
| `GET /prets/3/retour` | 405 : l'adresse existe seulement en POST | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 409, « Ce prêt est déjà rendu. », rien n'est modifié | Oui |
| `GET /index.php` | 404 : aucune route pour cette adresse | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite`, code 200. Le serveur envoie toute la base (20 Ko), et on peut y lire les noms et les e-mails, par exemple `rakoto@example.com`.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois. `/pret.sqlite` donne aussi 404.
- **Explication du risque** : si l'adresse est connue ou devinée, n'importe qui peut télécharger la base sans se connecter. Le serveur envoie le fichier directement, sans passer par `index.php`, donc aucun contrôle du code ne peut l'empêcher.
- **Règle d'architecture retenue** : le serveur pointe seulement sur `public/`. Le code, la configuration et la base sont à côté, et PHP peut quand même les lire.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « Explique ça : `$action(...array_map('intval', $trouve));`. Cette ligne appelle la fonction, PHP cherche une fonction existante avec ce nom ? »
- **Réponse retenue (résumé)** : oui. `$action` contient un texte, par exemple `'action_detail'`, et PHP appelle la fonction qui porte ce nom. `intval` transforme le texte `'3'` en nombre, et `...` sort la valeur du tableau : on obtient `action_detail(3)`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : `/equipements/3` affiche bien `action_detail 3`.
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « Que fait cette ligne : `if (preg_match($motif, $chemin, $trouve) !== 1) { continue; }` ? »
- **Réponse retenue (résumé)** : si l'adresse ne correspond pas au motif, on passe à la route suivante. `preg_match` renvoie 1 si ça correspond, et remplit `$trouve` avec ce qui est capturé.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : `/equipements/3` appelle bien `action_detail`, et `/equipements/abc` donne une erreur 404.
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Pas de message PHP : le formulaire de recherche envoyait vers `liste.php`, qui n'a plus de route (404) | Ancienne adresse gardée dans `templates/liste.php` | Remplacé par `url('/equipements')` | Chercher `.php"` dans `templates/` après la migration |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, message de confirmation.
- **Démarche suivie** :
  - `session_start()` est au début de `public/index.php`, car il envoie un cookie et doit passer avant tout affichage. Comme c'est le seul point d'entrée, il est écrit une seule fois.
  - `action_enregistrer()` et `action_retour()` mettent le message dans `$_SESSION['confirmation']` après le `commit()` : il n'y a donc pas de message si l'enregistrement échoue.
  - `vue()` copie le message dans une variable, puis supprime seulement la clé `confirmation`. Il ne reste rien pour la page suivante.
  - `layout.php` affiche le message avec `e()`. Il est dans la mise en page, donc il marche sur toutes les pages, et le gabarit ne lit pas la session.
- **Résultat** (captures dans `journal/seance-03/captures/`) : le message s'affiche après un prêt et après un retour, et disparaît quand on actualise la page. Il n'apparaît pas quand le formulaire contient des erreurs.

  ![Message de confirmation après un prêt](captures/message-confirmation.png)

- **Limites constatées** : un seul message à la fois, le dernier remplace le précédent. Si une autre page est ouverte dans un autre onglet juste après l'enregistrement, c'est elle qui peut afficher le message.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Toutes les requêtes passent par un seul fichier, `public/index.php`. Il charge le code commun, puis le routeur choisit l'action selon la méthode et le chemin.
>
> En séance 2, chaque page était un point d'entrée : `liste.php`, `detail.php` et `formulaire.php` répétaient chacune le chargement de `db.php`, l'en-tête et le pied de page. Un changement commun, comme `session_start()`, s'écrit maintenant une seule fois.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Le serveur peut envoyer au navigateur tout fichier du dossier exposé. On y met donc seulement `index.php` et le CSS. Le code, la configuration et la base sont à côté : PHP peut les lire, mais aucune adresse n'y mène. Dans la partie 5, la base placée dans `public/` se téléchargeait (code 200) ; remise dans `data/`, elle donne 404.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Elle contient l'adresse demandée, sans le nom du serveur, avec les paramètres : par exemple `/equipements/3?q=cam`. On isole le chemin avec `parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)`, qui donne `/equipements/3`. Ensuite, `rtrim` enlève la barre finale, sauf pour `/`. C'est le rôle de `chemin_courant()`.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 : rien ne correspond à l'adresse, soit parce qu'aucune route n'existe (`/equipements/abc`), soit parce que l'équipement n'existe pas (`/equipements/999`). 405 : l'adresse existe, mais pas avec cette méthode, par exemple `GET /prets/3/retour`, prévue seulement en POST.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` met l'affichage de côté, en mémoire, au lieu de l'envoyer au navigateur. Le gabarit est alors exécuté, puis `ob_get_clean()` renvoie le HTML produit et vide la mémoire. Ce HTML est mis dans `$contenu`, que `layout.php` affiche entre l'en-tête et le pied de page.
>
> Sans `ob_start()`, le HTML du gabarit partirait tout de suite, avant le `<!DOCTYPE html>` de la mise en page, et `$contenu` serait vide.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> - **Le SQL est dans les actions** : la requête des équipements disponibles est écrite deux fois, dans `action_formulaire()` et `action_enregistrer()`. Si une table change, il faut corriger plusieurs fonctions, et on ne peut pas tester le SQL séparément.
> - **Les actions sont des fonctions globales dans un seul fichier** : deux fonctions ne peuvent pas avoir le même nom (j'ai eu l'erreur `Cannot redeclare action_accueil()`), et `actions.php` grossit à chaque nouvelle page. Des classes par sujet (équipements, prêts) régleraient ce problème.

---

## 9. Bilan

- **Une notion maintenant claire** : le message affiché une seule fois avec la session : on le copie dans une variable, puis on le supprime avec `unset`.
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `src/routes.php`, ligne 5 : `['GET', '#^/equipements/(\d+)$#', 'action_detail']`, surtout les caractères `$#` à la fin du motif.
- **Part du travail assistée par l'IA** (estimation en %) : 30%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Le SQL est écrit directement dans les actions, et la requête des équipements disponibles est écrite deux fois (affichage et enregistrement du formulaire).
  2. `action_enregistrer()` fait trop de choses : lire le formulaire, vérifier, enregistrer et réafficher la page.
  3. Toutes les actions sont des fonctions globales dans un seul fichier, qui grossit à chaque nouvelle page.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | x |
| Écrire une expression régulière simple | ☐ | ☐ | x | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | x |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | x | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | x |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
