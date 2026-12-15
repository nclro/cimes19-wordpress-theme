# À faire

Chaque entrée porte sa priorité : **P1** bientôt, **P2** utile, **P3** un jour.

## Sur le site

Le thème 1.1.1 est en service le 15/12/2026, installé depuis GitHub, avec l'extension Cimes 19 1.3.0, qui vide le
cache après une mise à jour. Ce qui reste à faire sur le site pour les deux est dans
`../cimes19-wordpress/docs/a-faire.md`. Ici :

- **P1** activer la double authentification sur le compte GitHub `nclro`, s'il ne l'a pas : qui contrôle ce
  compte peut installer du code sur le site ;
- **P2** décider d'activer ou non les mises à jour automatiques du thème (Apparence > Thèmes > Cimes 19).

## Améliorations

- **P3** **Parties de modèle non déclarées** (`docs/analyse.md`) : déclarer `on-grimpe-ici` et `en-quelques-mots` dans
  `theme.json` (`templateParts`, avec un titre) ; l'éditeur les range sinon dans « Général », avec un titre
  automatique (« On Grimpe Ici »).
- **P3** **Easy Table of Contents** : si l'extension est supprimée du site (désactivée depuis le 01/12/2026), retirer le
  style `#ez-toc-container` (section 4 de `style.css`) et le paragraphe Easy TOC de `readme.txt`.
