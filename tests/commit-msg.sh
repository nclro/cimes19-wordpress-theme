#!/bin/sh
# Essaie local/git-hooks/commit-msg sur des messages qu'il doit laisser passer ou refuser. À relancer après toute
# modification du hook : sh tests/commit-msg.sh (local/verifier.sh le lance aussi).

hook="$(dirname "$0")/../local/git-hooks/commit-msg"
message=$(mktemp) || exit 1
trap 'rm -f "$message"' EXIT
echec=0

# attendu passe|refus MESSAGE : le hook, à qui MESSAGE est donné comme par git commit -m, doit le laisser passer ou le
# refuser.
attendu() {
  printf '%s\n' "$2" > "$message"
  if GIT_EDITOR=: sh "$hook" "$message" 2>/dev/null; then obtenu=passe; else obtenu=refus; fi
  [ "$obtenu" = "$1" ] || { echo "ÉCHEC : $1 attendu pour « $2 »"; echec=1; }
}

# 65 caractères : avec « docs: », 71.
long=$(printf '%065d' 0)
attendu passe "feat(topo): donner le style du site à l'extension Quickdrawn"
attendu passe "fix: corriger la couleur des Lilas"
attendu passe "feat(à-faire)!: essai"
attendu passe "docs: ${long}é"
attendu passe "Merge branch 'topo'"
attendu refus "[thème] Topo : style"
attendu refus "ajout: essai"
attendu refus "docs : espace avant les deux-points"
attendu refus "docs(deux mots): partie avec une espace"
attendu refus "docs: ${long}éx"
attendu refus "$(printf 'docs: essai\n\nCo-Authored-By: X <x@exemple.fr>')"

[ "$echec" -eq 0 ] && echo "commit-msg : tout est bon"
exit "$echec"
