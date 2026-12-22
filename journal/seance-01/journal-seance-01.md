# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU002453 |
| **Nom et prénom** | RABARISOA RANAIVO Iandraina ARivonjy |
| **Date** | 21-12-2026 et 22-12-2026|
| **Durée réelle** | 3h |
| **Dépôt public** | https://github.com/Iandraina44/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | `41f992b` |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | x | ☐ |
| Formulaire HTML | ☐ | ☐ | x | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | x | ☐ | ☐ |
| Grille Bootstrap | ☐ | x | ☐ | ☐ |
| Tests responsive | ☐ | x | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 21:30 | 1 | Complété les trous de liste.html ajouté 3 équipements (Prêté, En panne, Disponible) | Ne savais pas quelles balises mettre autour du h1 et des liens ;  | Recherche  exmple de page pour debutant sur google et copie du contenu en recherchant leur utilite; recherche des balises manquantes et de ce qu'elles font sur google (AI summary) |
| 22:00 | 2 | Complété les trous de formulaire.html (name, type email, type date, type submit), ajouté les 3 nouveaux équipements dans le select | Au départ le fichier ne contenait que le formulaire, sans le squelette de la page (head, header, nav, main, footer), et il manquait `</html>` | Repris le squelette de liste.html et ajout des hauts et bas de page   |
|21:45 | 3 |ajout des classes bootstrap sur les differents composant html | proleme pour consulter la documentation (prends trop de temps a chercher une element specifique) | demander a l'ia un resume de tt ce qui pourait etre utile par rappor au besoin ex la classe et ce que ca fait puis implementation manuelle sur chaque div selon les besoins  |
| 22:00| 4 | Captures des 2 pages à 360, 768 et 1280 px  ; ajout de `table-responsive` dans liste.html | À 360 px le tableau débordait à droite (page de 390 px au lieu de 360) ; essai de `table-responsive` directement sur le `<table>` sans effet | `<div class="table-responsive">` autour du tableau : seul le tableau défile ; capture refaite (avant : liste-360-avant.png, après : liste-360.png) |
| 22:15 | 5 | Création de detail.html à partir du squelette de formulaire.html : lien retour, carte (`card`, `card-title`, `card-text`) avec badge d'état et bouton « Emprunter » vers formulaire.html, historique en `list-group` | `<--` dans le texte (erreur au validateur), `mb3` au lieu de `mb-3`, marge sans effet sur un `<a>`, badge qui passait à la ligne sous le titre, `<br>` pour la mise en page | Flèche `&larr;`, lien placé dans un `<p>`, badge mis dans le `<h2>`, `<br>` remplacés par `card-title` / `card-text`, `mt-4` sur le titre de l'historique ; points relevés par la relecture de l'IA |
| 22:35| 6 | Ajout bouton mode sombre | faible notion en javacript natifs | regarder un tuto youtube  |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : Permet a la page de s'afficher comme il faut sur mobile :le téléphone fait comme si l'écran était large, et tout devient petit.
>
> `thead` :tete de tableau, `tbody` corps du tableau
> Permet de separer les styles du tableau differents styles 

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**
>Réponse : id utilise par css , javacript et les lien (#id) pour identifiacation  d'un element meme chose pour html ex `<label for id>` puis dans l'input on met le meme id que dans le label 
name c'est le nom du champs si on envoi une requette PHP ou autres vers le serveur on la recupere via $_POST["name"]

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie en dessous de 992 px (point de rupture `lg` de Bootstrap) : à 768 px on voit le bouton ☰, à 1280 px les liens sont affichés. C'est la classe `navbar-expand-lg` sur le `<nav>` qui fixe ce seuil ; avec `navbar-expand-md` elle se replierait seulement en dessous de 768 px.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 3
- **Essai seul avant le prompt**  25min
- **Prompt envoyé** : analyse le code et par rapport au besoin redige moi un document base sur la documentation officie de bootstrap sur ce que fait chaque classe 
- **Réponse retenue**  docs avec tt les classe necessair ex btn-primary ect 
- **Réponse rejetée ou modifiée**, avec la raison : aucune
- **Vérification effectuée** : test direct apres copie et demande a la fin de ce que j'ai rate
- **Apprentissage**  : au lieu de demander a l'ia de coder elle facilite mon travail grace a une documentation plus compacte qui m'evite de perder du temps en fouillant dans la documentation officielle


---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Sur mobile, les liens de la navbar ont disparu et rien ne permet de les afficher | Le `div collapse` cache les liens sous `lg`, mais il manquait le bouton qui les ouvre | Ajout du `<button class="navbar-toggler">` avec `data-bs-target` qui pointe vers l'`id` du `div collapse` | Tester la page en fenêtre étroite dès qu'on copie un exemple de la doc |
| `<button>` placé dans un `<a>` pour le lien « Voir » | Le HTML interdit un élément cliquable dans un autre (erreur au validateur) | Suppression du `<button>`, classes `btn btn-outline-primary btn-sm` mises directement sur le `<a>` | Un lien qui doit ressembler à un bouton reste un `<a>` avec la classe `btn` |
| Le tableau dépasse à droite à 360 px (page de 390 px) | Un `<table>` s'élargit pour contenir ses colonnes et ne peut pas défiler ; `table-responsive` mis sur le `<table>` n'a aucun effet | `<div class="table-responsive">` autour du `<table>` : seul le tableau défile | Tester chaque page à 360 px et envelopper les tableaux dans `table-responsive` |
| `<--` dans le texte de detail.html | Le `<` est lu comme le début d'une balise (erreur au validateur) | Remplacé par l'entité `&larr;` (←) | Écrire `&lt;` ou la vraie flèche au lieu de `<` dans le texte, et passer le validateur |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Suiver eun tuto youtube
- **Résultat**  : le bouton « Thème » bascule entre sombre et clair sur les 3 pages (captures à 1280 px dans `journal/seance-01/captures/`)

  | Liste | Formulaire | Détail |
  |---|---|---|
  | ![Liste en mode sombre](captures/liste-sombre.png) | ![Formulaire en mode sombre](captures/formulaire-sombre.png) | ![Détail en mode sombre](captures/detail-sombre.png) |
- **Limites constatées** : scripr recopie sur chaque page devrait etre mis dans un fichier script.js

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> <nav>	 zone avec des liens de navigation.
> <footer>	le pied de page 
> <header>	en-tête d'une page 
> <main>	contenu principal de la page.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> cliquer sur le libele permet de selectionner le champ

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> a 500 px:occupe 100% de la largeur
> 900 px occupe 50% de l'ecran

**4. Différence entre `container` et `container-fluid`**

> container fluide prend 100% de la la argeur de l'ecran alors que container prend sune largeur limitee

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> ca depends de qu'est ce qui est charge en dernier style.css ou bootstrap le dernier est prioritaire sauf si on  met !importnat

**6. Intérêt et coût d'un framework CSS**

> interet: gain de temps:pas beslin de definir chaque style car il y ades cpmposants deja defini ; responsive:adaptation facile selon les appareils
> incovenient:plus difficile apersonaliser; apprentissage plus long 

---

## 7. Bilan

- **Une notion maintenant claire** : structure d'une page html avec css bootstrap (lohiqe container card card body ect )
- **Une notion encore floue** : faire coexister le css et bootstarp et le snotion de css
- **Une ligne de code que je ne saurais pas expliquer**  : lignes du navbar  <button class="navbar-toggler" ... data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="..." aria-expanded="false" aria-label="..."> juste copie sur le site officiel bootsatrap
- **Part du travail assistée par l'IA**  : 20%
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | x |
| Formulaire HTML | ☐ | ☐ | ☐ | x |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | x | ☐ |
| Grille Bootstrap | ☐ | ☐ | x | ☐ |
| Tests responsive | ☐ | ☐ | x | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
