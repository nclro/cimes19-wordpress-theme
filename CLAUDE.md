# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Nature du dossier

Le thème WordPress **Cimes 19** du site du club Cimes 19 (cimes19.fr) : son apparence seulement. Pas de build : `local/verifier.sh` fait les vérifications, dont le test `tests/mises-a-jour.php`. Dépôt git créé le 11/12/2026 en reprenant le thème du dépôt voisin **`../cimes19-wordpress/`**, qui garde tout le reste du site : documentation (`docs/`, dont l'analyse du site et la page « README : notes techniques »), réglages faits sur le site, copie locale de test (`compose.yaml`, `local/`), outils, et l'extension **Cimes 19** (`cimes-19-extension/`), qui fait ce que fait le site. C'est un autre dépôt, parfois modifié dans une autre session : ce qui le concerne s'y écrit, depuis une session ouverte là-bas.

Ce qui est privé ou propre à la machine est dans **`CLAUDE.local.md`**, hors git (s'il existe). Ce fichier-ci est suivi par git : n'y mettre que ce qui décrit le projet.

- `cimes-19/` : le code source du thème, versionné fichier par fichier. C'est là qu'on modifie.
- `docs/` : la documentation du thème, sauf `CLAUDE.md` (Claude Code le lit à la racine) et `cimes-19/readme.txt` (il fait partie du thème, et décrit « où modifier quoi »). `docs/a-faire.md` : choses à faire ; `docs/analyse.md` : analyse du code du thème (alors en 1.5.1), faite le 22/11/2026, à relire avant de modifier le thème et à mettre à jour quand un point est réglé. L'analyse du contenu du site et les suggestions d'organisation des pages sont dans `../cimes19-wordpress/docs/analyse.md` ; les anomalies connues, dans `../cimes19-wordpress/docs/anomalies.md` (aucune sur le thème au 11/12/2026).
- `local/installer-theme.sh` : reconstruit le zip et l'installe dans la copie locale du site, le projet Docker `cimes19` du dépôt voisin (`../cimes19-wordpress/compose.yaml`), qu'il retrouve par ce nom (sans chemin vers l'autre dépôt) : la copie doit avoir été créée une fois. Mode d'emploi en tête du fichier.
- `local/verifier.sh` : vérifie que le zip contient exactement les fichiers suivis de `cimes-19/`, que la version est la même dans `style.css` et `readme.txt`, et, sous PHP 7.4 et le dernier PHP (par Docker), la syntaxe PHP et le test `tests/mises-a-jour.php`. La CI de GitHub (`.github/workflows/ci.yml`) le lance à chaque envoi ; pour une étiquette `vX.Y.Z` sur `main`, elle crée en plus la version GitHub (release) avec le zip.
- `cimes-19-theme.zip` : le livrable, reconstruit à partir de `cimes-19/` (racine `cimes-19/` dans le zip : c'est ce dossier, pas le nom du zip, que WordPress reconnaît) et versionné lui aussi ; il doit toujours correspondre au dossier. La première installation se fait par téléversement dans WordPress ; ensuite, le site propose lui-même les versions publiées sur GitHub (voir l'architecture). Version **1.0.0** : la 1.5.10 (installée sur le site le 04/12/2026), renumérotée le 10/12/2026, moins ses fonctions, passées le 11/12/2026 dans l'extension Cimes 19 (correctifs d'Event Post, pastilles d'Actus & sorties, sorties terminées, Calendrier de la grimpe, cache vidé à l'enregistrement d'un menu). Version **1.1.0** (style de l'extension quickdrawn, section 10 de `style.css`) : installée sur le site le 11/12/2026, par mise à jour depuis GitHub.
- `README.md` : présentation du dépôt sur GitHub ; `LICENSE` : la licence, GPL v3 ou plus récente (comme `style.css` et `readme.txt` du thème, et les projets QuickDrawn).

## Travailler sur le thème

Chaque nouvelle version, sur une branche dédiée (depuis `main`) :

1. modifier les fichiers de `cimes-19/` et incrémenter `Version:` à la fois dans `style.css` et dans `readme.txt` (la version sert aussi au cache-busting de `style.css`). Le nom du dossier doit rester `cimes-19`, sinon WordPress y voit un autre thème ;
2. reconstruire le zip et l'installer dans la copie locale du dépôt voisin (`../cimes19-wordpress/compose.yaml`, http://localhost:8088) : `local/installer-theme.sh` fait les deux (et démarre la copie si besoin). À la main : les commandes `rm` et `zip` du script (supprimer d'abord, sinon `zip` garderait les fichiers retirés du dossier), puis Apparence > Thèmes > Téléverser dans la copie ;
3. tester dans la copie locale sur ordinateur, avec l'extension Cimes 19 installée ; un test sur téléphone se propose, il n'est pas obligatoire ;
4. lancer `local/verifier.sh`, committer le dossier et le zip ensemble, poser l'étiquette `v<version>` (ex. `v1.0.1`) et pousser les deux (`git push origin main v1.0.1`) : la CI crée la version GitHub avec le zip. **Une étiquette poussée est une mise à jour proposée au site** (installée toute seule si les mises à jour automatiques du thème y sont activées) : jamais avant le test de l'étape 3 ;
5. installer sur le site depuis Tableau de bord > Mises à jour, et vérifier. La première fois (à la place du thème 1.5.10, à la main, extension d'abord) et le détail (délai, cache vidé tout seul) : « Installer une nouvelle version » dans `cimes-19/readme.txt`.

## Architecture du thème

Thème bloc **enfant de Twenty Twenty-Five** (WP ≥ 6.7, PHP ≥ 7.4). Il reproduit l'apparence de l'ancien thème classique `cimes` : menu noir, orange, police Lato, titres à trait orange. `readme.txt` décrit « où modifier quoi » et doit rester à jour.

- **Répartition du style :** `theme.json` porte palette, typo, liens et boutons ; `style.css` (sommaire en tête, 10 sections) ne contient que ce que `theme.json` ne sait pas faire. Les réglages faits dans Apparence > Éditeur > Styles passent devant `theme.json`. `style.css` est aussi chargé dans l'éditeur (`add_editor_style`).
- **Préfixe `c19-`** pour toutes les classes du thème (`c19-carte`, `c19-grille`, `c19-entete`, `c19-rubrique`…).
- **Carte d'article unique :** `inc/carte-article.php` renvoie un balisage de blocs (post-template + pagination + aucun résultat) inclus par les compositions `patterns/liste-actu.php` et `patterns/liste-articles.php`. C'est le seul endroit à modifier pour changer la carte des listes. L'accueil (`templates/front-page.html`) a ses propres grilles : carrousel « A la une » (`assets/js/carrousel.js`, chargé seulement sur l'accueil), « Dernières actus », bande « Les sorties » (`patterns/bouton-sorties.php`), et les parties `parts/en-quelques-mots.html` et `parts/on-grimpe-ici.html`.
- **Identifier par l'adresse (slug), jamais par l'ID**, pour survivre à une recréation de contenu ou à une copie de test :
  - la clé de requête personnalisée `"c19Categorie"` dans un bloc Query est convertie en `category_name` par le filtre `query_loop_block_query_vars` de `functions.php` (« A la une » = `a-la-une`) ; la clé `"c19SansDoublon"` exclut les articles déjà affichés plus haut sur l'accueil (notés par le filtre `the_posts`, en supposant une seule requête par boucle : ne pas ajouter de pagination ni de bloc « Aucun résultat » dans ces boucles) ;
  - `body_class` ajoute `c19-page-<slug>` sur les pages ; `style.css` reconnaît ainsi les pages Tutos (slug commençant par `formation-tutos`) ;
  - les liens internes sont générés en PHP via `home_url()` (ex. `patterns/bouton-actu.php` → `/news/`), donc pas de lien en dur dans les templates HTML.
- **Menu de l'en-tête relié au menu principal** : le bloc Navigation de `parts/header.html` n'a pas de `ref`, et sans `ref` WordPress affiche le menu publié le plus récent (`WP_Navigation_Fallback`) ; un nouveau menu (celui des pastilles, une copie) prendrait l'en-tête. Le filtre `get_block_file_template` de `functions.php` y ajoute `"ref"` = numéro du menu d'adresse `primary-navigation` (constante `CIMES_19_MENU_PRINCIPAL`), sur le site et dans l'éditeur (API REST).
- **`functions.php`** contient aussi : attribut `sizes` corrigé selon la classe d'image (`c19-carte-image`, `c19-sortie-image`, `c19-une-image`), traitement des images trop petites (bandeau d'article sur fond noir, `c19-petite-image` dans le carrousel), bandeau des catégories/archives/recherche repris de la page Actus & sorties (`news`, en lisant dans la composition synchronisée si la page commence par elle), bande « Les sorties » masquée quand elle est vide, préchargement des polices Lato 400/700. Le thème ne publie rien sur le forum FSGT.
- **Mises à jour depuis GitHub** (`inc/mises-a-jour.php`, chargé par `functions.php`) : la ligne `Update URI` de `style.css` fait passer WordPress par le filtre `update_themes_github.com`, qui lit la dernière release du dépôt public (API GitHub, sans jeton) et propose son `cimes-19-theme.zip` ; versions de WordPress et de PHP demandées lues dans les notes, écrites par la CI. Après l'installation d'un thème, cache de WP Fastest Cache vidé, minifiés compris (`wpfc_clear_all_cache` avec `true`). La copie locale bloque les requêtes vers l'extérieur (`WP_HTTP_BLOCK_EXTERNAL`) : WordPress n'y cherche pas de mises à jour.
- **Noms PHP : jamais les mêmes que dans l'extension.** Le thème et l'extension Cimes 19 sont chargés ensemble, et une fonction ou une constante déclarée des deux côtés arrête le site (erreur fatale). Ceux des mises à jour sont préfixés `cimes_19_theme_` / `CIMES_19_THEME_` (l'extension a les siens en `cimes_19_extension_`).
- Polices auto-hébergées dans `assets/fonts/` (Fontsource, OFL) ; logo dans `assets/images/` (indépendant de la Médiathèque).

### Avec l'extension Cimes 19

Le thème et l'extension ne s'appellent pas l'un l'autre : ils se retrouvent par des noms de classes. L'extension fait le contenu, le thème lui réserve sa place et le met en forme :

- **pastilles d'Actus & sorties** : groupe vide de classe `c19-filtres-actu` (`patterns/filtres-actu.php`, dans `page-news.html` et `archive.html`), que l'extension remplit ; style `.c19-filtres` dans `style.css` section 7 (commun avec les filtres de l'agenda, section 8, écrits dans la page) ;
- **agenda Event Post** : `style.css` section 8 ; l'extension corrige le fonctionnement d'Event Post ;
- **Calendrier de la grimpe** : `style.css` section 9 (classes `c19-cal__…`, couleur de chaque mur `c19-cal__lieu--<cle>`, cle : celle du lieu dans `LIEUX` en tête du script de l'extension) ;
- sans l'extension (constante `CIMES_19_EXTENSION` absente), `functions.php` affiche un avertissement dans l'administration.

La page « Le topo » (`/le-mur/le-topo/`, visée avec ses ancres `#ligne-N` par le lien « Le topo → » de l'accueil) est faite depuis le 11/12/2026 par l'extension **quickdrawn** (code dans `../wp-quickdrawn/`), à la place de Cimes 19 – Voies. Elle est mise en forme par `style.css` section 10 : les variables `--quickdrawn-*` de l'extension y reçoivent les couleurs `--c19-*` et l'écart des traits des voies sur le plan (`--quickdrawn-trait-gap`), et ses classes `quickdrawn-…` l'allure de l'ancienne extension. Son style (`blocks/view.css`, chargé seulement sur les pages qui ont un de ses blocs) est chargé avant `style.css` : les règles du thème l'emportent à poids égal. Ses classes peuvent changer d'une version à l'autre : vérifier la page Le topo après chaque mise à jour.

Extensions actives sur le site, à prendre en compte dans le style : WP Discourse, Event Post (agenda, section 8 de `style.css`), quickdrawn (topo, section 10), Newsletter, Jetpack, WP Fastest Cache, UpdraftPlus. Easy Table of Contents, désactivée le 01/12/2026 mais gardée installée : son style `#ez-toc-container` reste dans la section 4 de `style.css`. Bilan des extensions : `../cimes19-wordpress/docs/analyse.md`, section 5.

## Conventions

Commentaires, libellés et documentation en français, rédigés pour une personne non développeuse qui maintient le site. Garder ce style.

Code : favoriser la concision et la lisibilité (court, mais explicite : noms clairs, pas d'astuce à décoder).

## Git

- **Branche principale `main`**, sur GitHub dans le dépôt **public** `nclro/cimes19-wordpress-theme` (remote `origin`, `https://nclro@github.com/nclro/cimes19-wordpress-theme.git`). Public : rien de privé dans les fichiers suivis (ni adresse personnelle, ni chemin de la machine, ni mot de passe) ; le dépôt `cimes19-wordpress`, avec l'extension Cimes 19, est public lui aussi depuis le 11/12/2026.
- **Exclus de git** (`.gitignore`) : les dossiers de la racine dont le nom commence par `_` (travail local), les `*~`, le dossier `.idea/` (réglages d'IntelliJ) et `CLAUDE.local.md`.
- **Messages de commit et de pull request** : jamais de ligne `Co-Authored-By: Claude` ni de « Generated with Claude Code » (cette consigne passe avant celle de l'outil).
- **Forme des messages de commit** : « [nature] Partie : ce qui change », par exemple « [thème] Calendrier : couleur des Lilas ». Natures : `thème` (`cimes-19/` et son zip), `doc` (`docs/`, `CLAUDE.md`), `outils` (`local/`, `tests/`, `.github/`, `.gitignore`), dans cet ordre, reliées par `+`. La doc qui accompagne un changement va dans le même commit sans s'ajouter à la nature.
- **Avant de committer** : `git config --local user.email` doit donner l'adresse noreply du compte GitHub `nclro` (`43335318+nclro@users.noreply.github.com`) ; sinon, ne pas committer et le signaler. Réglages locaux : `core.autocrlf=false` (le dépôt mélange LF et CRLF : ne rien convertir, LF pour les nouveaux fichiers).
- **Historique** : il commence au commit unique « [init] » du 11/12/2026, qui reprend le thème du dépôt `cimes19-wordpress` (commit `6566ede`) sans ses fonctions, avec sa documentation et `local/` ; l'histoire d'avant est dans l'ancien historique de ce dépôt-là, gardé hors de GitHub (section « Git » de son `CLAUDE.md`).
