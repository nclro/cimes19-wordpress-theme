# Analyse du code du thème Cimes 19 (22 novembre 2026)

Partie « Le thème (code) » de l'analyse du 22/11/2026, faite sur le thème 1.5.1 (ancienne numérotation, repartie
à 1.0.0 le 10/12/2026), déplacée ici le 11/12/2026 avec le thème. Le reste de cette analyse (pages, articles,
extensions, suggestions sur le contenu et l'organisation des pages) est dans `../cimes19-wordpress/docs/analyse.md`.
Depuis le 11/12/2026, les fonctions du site (pastilles d'Actus & sorties, sorties terminées, Calendrier de la
grimpe, correctifs d'Event Post) sont dans l'extension Cimes 19, du dépôt `cimes19-wordpress`.

Priorités : **[À faire]** défaut visible ou lien cassé ; **[Conseillé]** amélioration utile ; **[Info]** à savoir.
Un point réglé reste noté, avec sa date ou sa version.

## Points solides
- Tout ce qui dépend du contenu est repéré par l'adresse (slug), jamais par le numéro : catégories
  `a-la-une` et `sortie`, page `news`, pages `formation-tutos…`. Liens internes calculés avec `home_url()`.
- Images : `sizes` ajusté selon l'emplacement, chargement différé des diapositives 2 et 3, préchargement de Lato.
- Images trop petites prises en charge : bandeau d'article sur fond noir sous 1000 px, image entière sur fond
  flou dans le carrousel sous 600 px.
- Carrousel accessible : points avec libellé, pause au survol et au clavier, pas de défilement automatique
  si le visiteur a demandé moins d'animations.
- Commentaires abondants, en français, compréhensibles sans être développeur.

## Points à surveiller
- **[Réglé en 1.5.2, installée le 22/11] Année du copyright figée** : `patterns/pied.php` écrivait « Copyright Cimes19 2026® ».
  L'année est désormais calculée (`wp_date( 'Y' )`) et le « ® » a été retiré.
- **[Réglé en 1.5.6] Liste des catégories « Sorties » en dur** dans `functions.php` (`is_category( array( 'sortie',
  'on-y-etait', 'recit-de-sortie' ) )`), qui affichait « Les sorties » au-dessus du titre de ces catégories :
  retirée. Actus et sorties étant regroupées sur une seule page à filtres, toutes les catégories ont la même
  rubrique « Actus & sorties », écrite telle quelle dans `templates/archive.html`.
- **[Réglé en 1.5.6] Remplacement de texte fragile** : le même filtre remplaçait `>L’actu</p>` dans
  `templates/archive.html` ; supprimé avec la liste ci-dessus.
- **[Info] Option anti-doublon de l'accueil** (`c19SansDoublon`) : elle suppose une seule requête par boucle.
  Ne pas ajouter de pagination ni de bloc « Aucun résultat » dans les boucles de l'accueil. C'est déjà noté
  dans le code.
- **[Info] Aperçu dans l'éditeur** : les réglages `c19Categorie` et `c19SansDoublon` ne s'appliquent que sur le
  site. Dans Apparence > Éditeur, « A la une » et « Les sorties » montrent les derniers articles, toutes
  catégories confondues : c'est normal.
- **[Réglé sur le site] Nombre d'articles par page** (Réglages > Lecture à 20) : L'actu en affiche 20. Les catégories, archives et résultats de recherche
  suivent le réglage de WordPress (Réglages > Lecture), actuellement 30, et non les 20 écrits dans
  `patterns/liste-articles.php`. Avec la 1.5.6 (pastilles de filtre), passer ce réglage à 20 pour que toutes les
  pastilles affichent le même nombre d'articles.
- **[Conseillé] Parties de modèle non déclarées** : `on-grimpe-ici` et `en-quelques-mots` ne sont pas déclarées
  dans `theme.json` (`templateParts`). L'éditeur les classe donc en « Général », avec un titre automatique
  (« On Grimpe Ici »).
- **[Réglé le 11/12/2026] Documentation interne en retard** : l'en-tête de `functions.php` parle de « trois petits
  réglages », et la ligne `functions.php` de `readme.txt` ne cite ni le carrousel, ni les images, ni les
  bandeaux, ni « Les sorties ».
- **[Info] Couleurs de l'agenda en dur** (`style.css` section 8) : elles sont rattachées aux slugs `vie-du-club`,
  `formation`, `fsgt` et `sortie`. Renommer l'un de ces slugs fait perdre la couleur et le filtre.
