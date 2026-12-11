# À faire

## Mise en service du thème 1.0.0 (sans les fonctions)

Le thème a quitté le dépôt `cimes19-wordpress` le 11/12/2026 ; ses fonctions sont dans l'extension
Cimes 19, de ce dépôt-là. Les étapes communes aux deux (test dans la copie locale, ordre d'installation
sur le site, page « README : notes techniques ») sont dans `../cimes19-wordpress/docs/a-faire.md`, « Séparer le
thème et l'extension ». Ici :

- cloner `nclro/cimes19-wordpress-theme` (public) à côté de `cimes19-wordpress` sur le poste Linux ;
- si le commit d'`annonces-forum` (dépôt `cimes19-wordpress`, poste Linux) touche `cimes-19/`, le rejouer ici : les
  chemins sont les mêmes (`git format-patch -1 906ee20` là-bas, `git am --include='cimes-19/*'` ici) ;
- poser l'étiquette `v1.0.0` sur le dernier commit du thème, une fois testé dans la copie locale et avant de
  l'installer sur le site (étape 4 de `CLAUDE.md`) ; la CI crée alors la version GitHub que le site lira ;
- après la première installation à la main, essayer une mise à jour depuis GitHub (une 1.0.1, par exemple), puis
  décider d'activer ou non les mises à jour automatiques du thème (Apparence > Thèmes > Cimes 19) ;
- activer la double authentification sur le compte GitHub `nclro`, s'il ne l'a pas : qui contrôle ce compte peut
  installer du code sur le site.

## Améliorations

- **Parties de modèle non déclarées** (`docs/analyse.md`) : déclarer `on-grimpe-ici` et `en-quelques-mots` dans
  `theme.json` (`templateParts`, avec un titre) ; l'éditeur les range sinon dans « Général », avec un titre
  automatique (« On Grimpe Ici »).
- **Easy Table of Contents** : si l'extension est supprimée du site (désactivée depuis le 01/12/2026), retirer le
  style `#ez-toc-container` (section 4 de `style.css`) et le paragraphe Easy TOC de `readme.txt`.
