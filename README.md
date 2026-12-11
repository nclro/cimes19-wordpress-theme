# Thème WordPress Cimes 19

Le thème du site du club d'escalade Cimes 19 ([cimes19.fr](https://cimes19.fr)) : son apparence seulement (menu noir,
orange, police Lato, titres à trait orange). Thème bloc, enfant de Twenty Twenty-Five (WordPress 6.7 ou plus,
PHP 7.4 ou plus).

Ce que fait le site (correctifs de l'agenda Event Post, pastilles d'Actus & sorties, sorties terminées, Calendrier de
la grimpe) est dans l'extension Cimes 19, qui n'est pas dans ce dépôt. Sans elle, le thème s'affiche, et
l'administration signale qu'elle manque.

## Installer

Dans WordPress, avec le thème Twenty Twenty-Five installé : Apparence > Thèmes > Ajouter un thème > Téléverser un
thème, fichier `cimes-19-theme.zip` de la dernière version publiée (Releases), ou celui de la racine de ce dépôt. Ensuite, WordPress propose lui-même
les nouvelles versions publiées ici, dans Tableau de bord > Mises à jour.

## Modifier

- `cimes-19/` : le code du thème ; `cimes-19/readme.txt` dit où modifier quoi.
- `docs/` : analyse du code du thème et choses à faire.
- `local/installer-theme.sh` : reconstruit le zip et l'installe dans une copie locale du site (Docker).
- `local/verifier.sh` : vérifie le zip, la version et le PHP avant un commit ; la CI le lance à chaque envoi, et
  publie le zip pour chaque étiquette `vX.Y.Z` (c'est cette version publiée que les sites proposent en mise à jour).

## Licence

GPL v3 ou plus récente (`LICENSE`). Police Lato : SIL Open Font License (`cimes-19/assets/fonts/OFL.txt`).
