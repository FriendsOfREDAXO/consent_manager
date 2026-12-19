#!/usr/bin/env bash
# Claude-Code-Hook (PreToolUse auf Bash): vor `gh pr create` die PR-Prüfungen laufen lassen.
# Bei Fehlern wird das Anlegen des PR blockiert (Exit 2), die Meldungen gehen an Claude.

input="$(cat)"
printf '%s' "$input" | grep -qE 'gh +pr +create' || exit 0

dir="$(cd "$(dirname "$0")" && pwd)"
if ! out="$("$dir/pr-check.sh" 2>&1)"; then
    {
        echo "PR-Prüfung fehlgeschlagen – erst beheben, dann den PR anlegen:"
        echo "$out"
    } >&2
    exit 2
fi

# Hinweise mitgeben, aber nicht blockieren
echo "$out" | grep -q '^HINWEIS' && echo "$out" >&2
exit 0
