=== Cimes 19 ===
Thème enfant de Twenty Twenty-Five pour le site du club Cimes 19 (cimes19.fr).
Requires at least: 6.7
Version: 1.2.0
License: GPLv3 or later

Ce thème porte l'apparence du site. Ce que fait le site (correctifs de l'agenda Event Post, pastilles d'Actus & sorties,
sorties terminées, Calendrier de la grimpe, cache vidé à l'enregistrement d'un menu) est dans l'extension
Cimes 19, à installer avec lui (mode d'emploi dans son readme.txt) ; sans elle, l'administration le
signale. Le thème met en forme ce que l'extension affiche (style.css sections 7 à 9 et 11).

== Où modifier quoi ==

* Couleurs, polices, tailles des titres, liens, boutons : theme.json
  (ou Apparence > Éditeur > Styles ; les réglages faits là passent devant theme.json).
* Menu : Apparence > Éditeur > Navigation, menu « Primary navigation » (adresse interne primary-navigation), relié à
  l'en-tête par functions.php : le renommer ne gêne pas, le supprimer rendrait l'en-tête au choix de WordPress (le
  menu publié le plus récent). Le cache de WP Fastest Cache est vidé tout seul à l'enregistrement d'un menu
  (extension Cimes 19).
* En-tête et pied de page : parts/header.html (menu + loupe de recherche), parts/footer.html
  (texte, année du copyright calculée automatiquement et lien « Accès admin » : patterns/pied.php).
* Thème « Cimes 19 », dossier « cimes-19 » (dans l'ancienne numérotation, de 1.0.0 à 1.1.3, dossier « cimes-2026 » ;
  la 1.5.10 est repartie à 1.0.0 le 10/12/2026). Renommer le dossier en fait un autre thème pour WordPress, à
  installer puis activer.
* Modèles :
  - templates/front-page.html : accueil (logo, intro, « A la une », « Dernières actus », « On grimpe ici »,
    « En quelques mots », « Les sorties ») ;
  - templates/page-news.html : page Actus & sorties (adresse « news », ne pas la changer) : contenu de la page
    (le bandeau « Bandeau », mis dans la page et non dans ce modèle), pastilles de filtre, cartes ;
  - templates/archive.html : catégories, étiquettes, mois ; en tête, bandeau avec la même photo que le bandeau
    de la page Actus & sorties (functions.php), « Actus & sorties » au-dessus du nom (texte écrit dans ce fichier),
    puis la description de la catégorie ; ensuite les pastilles de filtre (pages de catégorie et d'étiquette) et les cartes ;
  - templates/single.html : articles, avec en tête un bandeau (image mise en avant, catégories, titre, date) ;
    fond noir si l'article n'a pas d'image mise en avant ou si elle fait moins de 1000 px de large (functions.php) ;
  - templates/page.html : pages ;
  - templates/search.html : résultats de recherche (bandeau photo d'Actus & sorties, champ pour relancer, cartes) ; templates/index.html : liste par défaut ; templates/404.html.
* Pastilles de filtre d'Actus & sorties (« Tout », Vie du club, FSGT… Récits) : faites par l'extension
  Cimes 19, d'après le menu « Pastilles Actus & sorties » (Apparence > Éditeur > Navigation). Le thème
  leur réserve leur place (groupe vide de patterns/filtres-actu.php, dans page-news.html et archive.html) et les met en
  forme (style.css section 7).
* Carte d'article des listes (Actus & sorties, catégories, recherche) : inc/carte-article.php, un seul endroit.
  Cartes compactes sur 2 colonnes (vignette, date, titre, catégories), 1 colonne sous 900 px.
  Elle est utilisée par les compositions patterns/liste-actu.php et patterns/liste-articles.php.
* Bandeau photo en tête des pages (rubrique + titre sur la photo) : composition synchronisée « Bandeau »
  (Apparence > Éditeur > Compositions > Mes compositions), la même sur toutes les pages. On la met en tout premier
  bloc de la page et on y tape la rubrique et le titre (remplacements activés) ; la photo et les réglages se changent
  une seule fois, dans la composition (le cache est vidé tout seul à l'enregistrement, par l'extension). La page Actus & sorties
  l'utilise aussi : les catégories, archives et la recherche reprennent sa photo et son cadrage (functions.php ; leur
  assombrissement est réglé dans archive.html et search.html). Style : classe c19-entete, style.css section 4.
* Calendrier de la grimpe (page d'adresse calendrier-des-referents) : fait par l'extension Cimes 19, à
  partir du groupe de classe « c19-calendrier » de la page ; mis en forme par style.css section 9 (couleur de chaque
  mur : classe c19-cal__lieu--<cle>, cle : celle du lieu dans LIEUX, en tête du script de l'extension).
* Topo des voies (page « Le topo », extension quickdrawn) : couleurs du thème et écart des traits des voies sur le
  plan, donnés à l'extension (variables --quickdrawn-…), et allure de l'ancienne extension Cimes 19 – Voies :
  style.css section 10. Après une mise à jour de l'extension, vérifier la page Le topo (ses classes quickdrawn-…
  peuvent changer).
* Bandeau d'information en haut de toutes les pages (fermeture exceptionnelle du mur…) : fait par l'extension
  Cimes 19 (Réglages > Cimes 19) ; mis en forme par style.css section 11 (classe c19-alerte).
* Tout le reste du style (encadrés, cartes, agenda Event Post) : style.css.
* Logo : assets/images/logo-cimes19.png (330 px de large, fourni avec le thème, indépendant de la Médiathèque).
* functions.php : chargement de style.css et du script du carrousel de l'accueil (assets/js/carrousel.js, seulement
  sur l'accueil), avertissement si l'extension Cimes 19 manque, tailles d'images, bandeaux des articles et des
  catégories, préchargement de la police, classe c19-page-<adresse> sur les pages, menu de l'en-tête relié au menu
  principal, boucles de l'accueil (catégorie choisie par son adresse, sans doublon), mises à jour depuis GitHub
  (inc/mises-a-jour.php).

« A la une » (accueil) : catégorie d'adresse « a-la-une » (réglage "c19Categorie" dans front-page.html).
« Dernières actus » (accueil) : sans les articles déjà affichés dans « A la une » (réglage "c19SansDoublon").
Pages Tutos : reconnues par leur adresse, qui commence par « formation-tutos ».
Bouton « Toute l'actu → » sous les cartes de l'accueil : vers la page d'adresse « news » (patterns/bouton-actu.php).
« On grimpe ici » et « En quelques mots » (accueil) : parties de modèle parts/on-grimpe-ici.html et
parts/en-quelques-mots.html, texte modifiable dans Apparence > Modèles > Cimes 19 > Page d'accueil ; contenu de
départ dans patterns/.
Titre « On grimpe ici (et là) » : « ici » mène à Ladoumègue (/le-mur/), « là » aux Lilas (/le-mur/les-lilas/).
Lien « Calendrier de la grimpe → » (même partie) : vers la page du calendrier (/le-mur/calendrier-des-referents/).
« Les sorties » (accueil) : 4 derniers articles de la catégorie d'adresse « sortie » (réglage "c19Categorie"),
sans ceux déjà affichés plus haut ("c19SansDoublon"), bouton « Toutes les sorties → » (patterns/bouton-sorties.php) ;
la bande disparaît s'il n'y a aucune sortie à afficher.
Sorties terminées (chaque nuit, de « Sorties » à « On y était ») : extension Cimes 19.

Forum FSGT : le thème ne publie rien sur le forum. L'extension WP Discourse reste installée : y laisser
« Auto Publish » décoché (Réglages > WP Discourse), sinon tous les articles partiraient sur le forum.

Table des matières (Easy TOC) : pour que le titre visé ne passe pas sous le menu collant, régler dans
Easy TOC le « décalage du défilement fluide » (Smooth Scroll Offset) à environ 70 px.

== Installer une nouvelle version ==

Les nouvelles versions viennent du dépôt GitHub du thème (versions publiées, « releases », de
github.com/nclro/cimes19-wordpress-theme) : WordPress les propose dans Tableau de bord > Mises à jour et Apparence >
Thèmes (dans les 12 heures, ou tout de suite avec « Vérifier à nouveau »), et les installe en un clic, ou tout seul si
les mises à jour automatiques du thème sont activées (Apparence > Thèmes > Cimes 19). Code : inc/mises-a-jour.php,
d'après la ligne « Update URI » de style.css. Après l'installation, l'extension Cimes 19 vide toute seule le cache de WP
Fastest Cache, CSS/JS minifiés compris (sinon le style.css minifié, dont le nom ne dépend pas de la version, resterait
l'ancien).
Le lien « Voir les détails de la version » ouvre une fenêtre vide (GitHub refuse d'y être affiché) : les notes de la
version sont sur sa page GitHub.

À la main (première installation, ou si GitHub ne répond pas) : Apparence > Thèmes > Ajouter un thème > Téléverser un
thème > choisir le .zip > « Remplacer l'actuel par la version téléversée » (fichier cimes-19-theme.zip, qui contient le
dossier cimes-19). Pour remplacer le thème d'avant l'extension (jusqu'à la 1.5.10) : installer et activer d'abord
l'extension Cimes 19, puis ce thème ; le site n'est ainsi jamais sans les fonctions.

== Crédits ==

Police Lato par Łukasz Dziedzic, licence SIL Open Font License 1.1 : texte complet dans assets/fonts/OFL.txt
(fichiers de Fontsource).
Twenty Twenty-Five : WordPress.org, GPLv2 or later.
