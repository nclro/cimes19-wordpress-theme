#!/bin/sh
# Reconstruit cimes-19-theme.zip à partir du dossier cimes-19/, puis l'installe dans la copie locale du site
# (http://localhost:8088), comme « Téléverser » sur le site : le thème installé est remplacé. Démarre la copie si besoin.
# La copie locale est le projet Docker « cimes19 » du dépôt du site (cimes19-wordpress) : Docker sait où est sa
# configuration, une fois la copie créée (local/importer-sauvegarde.sh, dans ce dépôt-là).
# Usage : local/installer-theme.sh
set -e
export MSYS_NO_PATHCONV=1  # Git Bash sous Windows : ne pas réécrire les chemins passés à Docker
cd "$(dirname "$0")/.."
command -v zip >/dev/null || { echo "Commande zip introuvable : l'installer d'abord (Info-ZIP)."; exit 1; }
docker info >/dev/null 2>&1 || { echo "Docker ne répond pas : démarrer Docker Desktop d'abord."; exit 1; }
# Fichier(s) de configuration de la copie, séparés par des virgules s'il y en a plusieurs.
COPIE=$(docker inspect -f '{{index .Config.Labels "com.docker.compose.project.config_files"}}' cimes19-wordpress-1 2>/dev/null) \
  && [ -f "${COPIE%%,*}" ] \
  || { echo "Copie locale introuvable (projet Docker cimes19) : la créer d'abord, depuis le dépôt cimes19-wordpress."; exit 1; }
export COMPOSE_FILE="$COPIE" COMPOSE_PATH_SEPARATOR=,

# Supprimer d'abord le zip, sinon zip garderait les fichiers retirés du dossier. Les fichiers de travail (copies de
# sauvegarde, d'éditeur, de fusion, vignettes de Windows et de macOS) restent hors du zip.
rm -f cimes-19-theme.zip
zip -qr cimes-19-theme.zip cimes-19 -x '*~' '*.swp' '*.orig' '*Thumbs.db' '*desktop.ini' '*.DS_Store'

docker compose up -d --wait
# --skip-themes : un thème installé cassé (erreur fatale) n'empêche pas de le remplacer.
docker compose run --rm -T -v "$PWD":/depot:ro wpcli theme install /depot/cimes-19-theme.zip --force --skip-themes=cimes-19
version=$(docker compose run --rm -T wpcli theme get cimes-19 --field=version 2>/dev/null) \
  || { echo "Le site local plante (erreur fatale) après l'installation : voir http://localhost:8088."; exit 1; }
echo "Thème installé dans la copie locale : $version"
