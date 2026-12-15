# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe |19|
| Date du TD |15/12/26|
| Dépôt Git (URL) |https://github.com/sitrakaAdriano/ecommerce-20261215.git|
| Branche rendue | `main` |
| Dernier commit rendu (hash) ||
| Lien vers le dépôt public ou accès donné à l'enseignant | |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | RAMANJATOMANITRA | Ando Heritiana | 4807 | andoramanjatomanitrah@gmail.com | Ando-Rasyy |
| 2 |RAKOTONDRAVAO |Sitraka Adriano |4673 |Sitrakaa09@gmail.com |sitrakaAdriano|

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` |Sitraka|Ando|terminé|9d0c49f|
| 1 | Table `categorie`, menu issu de la base | Ando | Sitraka | terminé |3f44bed |
| 2 | Table `produit`, liste des produits d'une catégorie | sitraka| Ando|terminé||
| 3 | Fiche produit | | | | |
| 4 | Backoffice : ajout et liste | | | | |
| 5 | Backoffice : modification | | | | |
| 6 | Backoffice : suppression, photos multiples | | | | |
| 7 | CRUD catégorie, validations | | | | |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| *Exemple* 15/12/2026 | 08:30 | 09:10 | Prénom NOM | 1 | Création de `categorie`, fonction `liste_categories()`, menu en boucle | `sql/schema.sql`, `app/models/categorie.php`, `app/views/partials/header.php` | `a1b2c3d` | OK |
|15/12/2026|15:02|15:45|Sitraka RAKOTONDRAVAO| 0 | Installation FlightPHP, layout,chemins /assets |`/app/views/layout.php`|installation|Ok|
|15/12/2026|15:45|16:20|Ando RAMANJATOMANITRA| 0 | header,footer | `app/views/partials/header.php`, `app/views/partials/footer.php` | adaptation de footer et header | OK |
|15/12/2026|16:20|16:35|Ando RAMANJATOMANITRA| 1 | Création de la table `categorie`, fonction `liste_categories()` et menu dynamique | `sql/schema.sql`, `app/models/categorie.php`, `app/views/partials/header.php`, `public/index.php`, `data/shop.db` | creation et dynamisation de la table categorie | OK |
|15/12/2026|16:35|16:46|Sitraka RAKOTONDRAVAO|2|Création de la table `produit`, insertion de trois produits par catégorie, création du modèle `produit.php`, de la route `/categorie/@id` et de la vue `produits.php`|`sql/schema.sql`, `app/models/categorie.php`, `app/models/produit.php`, `app/views/produits.php`, `public/index.php`, `data/shop.db`|produits d'une catégorie|OK |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :** 15/12/2026 à 16:53
- **Auteur :** Ando RAMANJATOMANITRA
- **Outil et modèle :** GitHub Copilot SDK dans VS Code
- **Étape concernée :** 0
- **Objectif visé :** Corriger la page blanche affichée sur `localhost:8000` et restaurer la page e-commerce.

**Prompt envoyé :**

```text
pourquoi page blanche dans localhost 8000 et non la page de ecommerce?
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> L'IA a contrôlé la syntaxe PHP, les modules SQLite et les fichiers nécessaires. Elle a constaté que `public/index.php` avait une taille de 0 octet. Le point d'entrée a été restauré avec l'autoload FlightPHP, l'inscription de la base SQLite, la fonction `page()` et la route `/`.

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** Le code a été ajouté dans `public/index.php` parce que le fichier était vide. Il fallait redéfinir les paramètres FlightPHP et la route principale pour que le serveur affiche une page.
- **Vérification :** Validation avec `php -l public/index.php`, lancement du serveur PHP sur le port 8000, puis requête HTTP sur `http://127.0.0.1:8000/`. La réponse contient désormais le layout, le header et la bannière Hexashop.
- **Fichier(s) et commit concernés :** `ecommerce/public/index.php` ; commit à créer.
- **Explication personnelle :** Le fichier `public/index.php` est le point d'entrée unique du projet. S'il est vide, PHP ne charge pas FlightPHP, les vues ni la route `/`, donc le serveur retourne une réponse vide. La restauration du fichier permet à FlightPHP de charger le layout et le contenu de l'accueil.

### Prompt n° 2

- **Date et heure :**
- **Auteur :**
- **Outil et modèle :**
- **Étape concernée :**
- **Objectif visé :**

**Prompt envoyé :**

```text
```

**Réponse de l'IA (résumé) :**

> ...

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :**
- **Vérification :**
- **Fichier(s) et commit concernés :**
- **Explication personnelle :**

*(ajouter autant de blocs que nécessaire)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | Ando RAMANJATOMANITRA | 0 | telle quelle | à créer |
| 2 | | | | |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| | | | | | | |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| | | | |
| | | | |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | | |
| 1 | | |
| 2 | | |
| 3 | | |
| 4 | | |
| 5 | | |
| 6 | | |
| 7 | | |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées

