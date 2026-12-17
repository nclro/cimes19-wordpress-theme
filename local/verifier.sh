#!/bin/sh
# Vérifie le thème avant de le committer ; la CI de GitHub (.github/workflows/ci.yml) le lance aussi à chaque envoi :
# - aucun fichier de cimes-19/ hors de git : le zip publié par la CI n'a que les fichiers suivis, alors que celui de
#   local/installer-theme.sh, testé dans la copie locale, a tout le dossier ;
# - la même version dans style.css et readme.txt, de la forme X.Y.Z ;
# - sous PHP 7.4 (le plus ancien que le thème accepte) et le dernier PHP, par Docker : la syntaxe de chaque fichier
#   PHP, theme.json lisible, et le test des mises à jour depuis GitHub (tests/mises-a-jour.php) ;
# - le hook commit-msg, sur les messages de tests/commit-msg.sh.
# Usage : local/verifier.sh
export MSYS_NO_PATHCONV=1  # Git Bash sous Windows : ne pas réécrire les chemins passés à Docker
cd "$(dirname "$0")/.." || exit 1
echoue=0

echo "== fichiers dans git"
hors_git=$(git ls-files --others --exclude-standard cimes-19)
if [ -z "$hors_git" ]; then
  echo "tous les fichiers de cimes-19/ sont suivis"
else
  echo "Hors de git, donc absents du zip publié (git add, ou les supprimer) :"
  echo "$hors_git"
  echoue=1
fi

echo "== version"
set -- $(sed -n 's/^Version: *//p' cimes-19/style.css cimes-19/readme.txt)
if [ $# -eq 2 ] && [ "$1" = "$2" ] && echo "$1" | grep -qE '^[0-9]+\.[0-9]+\.[0-9]+$'; then
  echo "$1"
else
  echo "Pas la même version dans style.css et readme.txt, ou pas de la forme X.Y.Z : $*"
  echoue=1
fi

echo "== hook commit-msg"
sh tests/commit-msg.sh || echoue=1

if docker info >/dev/null 2>&1; then
  for image in php:7.4-cli php:cli; do
    echo "== $image"
    docker run --rm -v "$PWD":/app:ro -w /app "$image" sh -c '
      for fichier in $(find cimes-19 tests -name "*.php"); do resultat=$(php -l "$fichier" 2>&1) || { echo "$resultat"; exit 1; }; done
      php -r "json_decode(file_get_contents(\"cimes-19/theme.json\"), false, 512, JSON_THROW_ON_ERROR);" && echo "PHP et theme.json valides" &&
        php tests/mises-a-jour.php' \
      || echoue=1
  done
else
  echo "== PHP : Docker ne répond pas, démarrer Docker Desktop d'abord."
  echoue=1
fi
exit $echoue
