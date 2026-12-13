# À faire

## Mise en service du thème 1.0.0 (sans les fonctions)

Le thème a quitté le dépôt `cimes19-wordpress` le 11/12/2026 ; ses fonctions sont dans l'extension
Cimes 19, de ce dépôt-là. Les étapes communes aux deux (test dans la copie locale, ordre d'installation
sur le site, page « README : notes techniques ») sont dans `../cimes19-wordpress/docs/a-faire.md`, « Séparer le
thème et l'extension ». Ici :

- le commit d'`annonces-forum` (`906ee20`, dépôt `cimes19-wordpress`, poste Linux) touche bien `cimes-19/` (vu le
  11/12/2026) : `functions.php` y charge un nouveau fichier, `inc/annonces-forum.php`, qui fait toutes les heures des
  annonces du forum FSGT des articles brouillons. C'est une fonction, pas de l'apparence : elle se reprend dans
  l'extension Cimes 19, depuis le dépôt `cimes19-wordpress`. Rien à rejouer ici ;
- la mise à jour depuis GitHub marche : la 1.1.0 a été installée ainsi sur le site le 11/12/2026. Reste à décider
  d'activer ou non les mises à jour automatiques du thème (Apparence > Thèmes > Cimes 19) ;
- la 1.1.1 (publiée le 13/12/2026) et les suivantes ne vident plus le cache : l'extension Cimes 19 1.1.0 ou plus le
  fait. Ne les installer sur le site qu'après elle (`../cimes19-wordpress/docs/a-faire.md`) ;
- activer la double authentification sur le compte GitHub `nclro`, s'il ne l'a pas : qui contrôle ce compte peut
  installer du code sur le site.

## Améliorations

- **Parties de modèle non déclarées** (`docs/analyse.md`) : déclarer `on-grimpe-ici` et `en-quelques-mots` dans
  `theme.json` (`templateParts`, avec un titre) ; l'éditeur les range sinon dans « Général », avec un titre
  automatique (« On Grimpe Ici »).
- **Easy Table of Contents** : si l'extension est supprimée du site (désactivée depuis le 01/12/2026), retirer le
  style `#ez-toc-container` (section 4 de `style.css`) et le paragraphe Easy TOC de `readme.txt`.
