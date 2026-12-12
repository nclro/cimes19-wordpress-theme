#!/bin/sh
# Vérifie le thème avant de le committer ; la CI de GitHub (.github/workflows/ci.yml) le lance aussi à chaque envoi :
# - cimes-19-theme.zip contient exactement les fichiers suivis de cimes-19/ (sinon : local/installer-theme.sh le
#   refait ; un fichier ajouté au dossier doit d'abord être ajouté à git) ;
# - la même version dans style.css et readme.txt, de la forme X.Y.Z ;
# - sous PHP 7.4 (le plus ancien que le thème accepte) et le dernier PHP, par Docker : la syntaxe de chaque fichier
#   PHP, theme.json lisible, et le test des mises à jour depuis GitHub (tests/mises-a-jour.php) ;
# - le hook commit-msg, sur les messages de tests/commit-msg.sh.
# Usage : local/verifier.sh
export MSYS_NO_PATHCONV=1  # Git Bash sous Windows : ne pas réécrire les chemins passés à Docker
cd "$(dirname "$0")/.." || exit 1
echoue=0

echo "== zip"
python=python3
"$python" -c '' 2>/dev/null || python=python  # Windows : python3 n'y est souvent qu'un raccourci vers le Microsoft Store
git ls-files cimes-19 | "$python" -I -c '
import os, sys, zipfile
zip = zipfile.ZipFile("cimes-19-theme.zip")
dans_zip = {n: zip.read(n) for n in zip.namelist() if not n.endswith("/")}
suivis = {f: open(f, "rb").read() for f in sys.stdin.read().split() if os.path.exists(f)}
ecarts = [f"absent du zip : {f}" for f in suivis if f not in dans_zip]
ecarts += [f"en trop dans le zip : {f}" for f in dans_zip if f not in suivis]
ecarts += [f"différent dans le zip : {f}" for f in suivis if f in dans_zip and dans_zip[f] != suivis[f]]
print("\n".join(ecarts) or f"{len(suivis)} fichiers, identiques au dossier")
sys.exit(1 if ecarts else 0)' || echoue=1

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
