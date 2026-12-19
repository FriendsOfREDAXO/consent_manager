#!/usr/bin/env bash
# Prüfungen vor einem Pull Request. Auch ohne Claude nutzbar: `make pr-check`.
#
# Fehler (Exit 1): PHP-/JS-Syntax, veraltete consent_manager_frontend.min.js,
#                  Sprachschlüssel nicht in allen Sprachdateien.
# Hinweise:        CHANGELOG fehlt, mögliche Ausgabe ohne Escaping, <script>/<style> ohne Nonce,
#                  innerHTML mit Template-Werten, direkter Zugriff auf $_GET/$_POST/$_COOKIE.

set -u
cd "$(git rev-parse --show-toplevel)" || exit 1

BASE="${PR_CHECK_BASE:-origin/main}"
git rev-parse --verify -q "$BASE" >/dev/null || BASE="main"
MERGE_BASE="$(git merge-base "$BASE" HEAD 2>/dev/null || echo "$BASE")"

# Geänderte Dateien: Commits seit main plus Arbeitskopie
CHANGED="$( { git diff --name-only --diff-filter=ACMR "$MERGE_BASE"; git diff --name-only --diff-filter=ACMR; git ls-files --others --exclude-standard; } | sort -u)"

errors=0
warnings=0
err() { echo "FEHLER:  $*"; errors=$((errors + 1)); }
warn() { echo "HINWEIS: $*"; warnings=$((warnings + 1)); }

if [ -z "$CHANGED" ]; then
    echo "Keine Änderungen gegenüber $BASE."
    exit 0
fi

# PHP-Syntax
if command -v php >/dev/null 2>&1; then
    for f in $(echo "$CHANGED" | grep -E '\.php$'); do
        [ -f "$f" ] || continue
        out="$(php -l "$f" 2>&1)" || err "PHP-Syntax in $f: $(echo "$out" | head -1)"
    done
else
    warn "php nicht gefunden – PHP-Syntax nicht geprüft"
fi

# JS-Syntax (ohne minifizierte Dateien)
if command -v node >/dev/null 2>&1; then
    for f in $(echo "$CHANGED" | grep -E '^assets/.*\.js$' | grep -v '\.min\.js$'); do
        [ -f "$f" ] || continue
        node --check "$f" 2>/dev/null || err "JS-Syntax in $f"
    done
fi

# Minifizierte Datei muss zum Quelltext passen (wie die CI)
if echo "$CHANGED" | grep -qx 'assets/consent_manager_frontend.js'; then
    if [ -x node_modules/.bin/terser ]; then
        tmp="$(mktemp)"
        node_modules/.bin/terser assets/consent_manager_frontend.js --compress --mangle --comments false --output "$tmp" 2>/dev/null
        cmp -s "$tmp" assets/consent_manager_frontend.min.js || err "assets/consent_manager_frontend.min.js ist veraltet – 'npm run minify' ausführen"
        rm -f "$tmp"
    else
        warn "consent_manager_frontend.js geändert – 'npm ci && npm run minify' ausführen (terser fehlt)"
    fi
fi

# Sprachschlüssel: was in einer Sprache neu ist, muss es in allen geben
LANGS="lang/de_de.lang lang/en_gb.lang lang/sv_se.lang"
if echo "$CHANGED" | grep -q '^lang/'; then
    keys() { grep -oE '^[a-z0-9_]+ *=' "$1" | sed 's/ *=$//' | sort -u; }
    for a in $LANGS; do
        for b in $LANGS; do
            [ "$a" = "$b" ] && continue
            new_in_a="$(git diff "$MERGE_BASE" -- "$a" | grep -E '^\+[a-z0-9_]+ *=' | sed -E 's/^\+([a-z0-9_]+).*/\1/' | sort -u)"
            [ -z "$new_in_a" ] && continue
            missing="$(comm -23 <(echo "$new_in_a") <(keys "$b"))"
            [ -n "$missing" ] && err "In $b fehlen neue Schlüssel aus $a: $(echo $missing | tr '\n' ' ')"
        done
    done
fi

# CHANGELOG
if echo "$CHANGED" | grep -qE '^(lib|pages|fragments|assets|boot\.php|install\.php|update\.php)' \
    && ! echo "$CHANGED" | grep -qx 'CHANGELOG.md'; then
    warn "Code geändert, aber kein Eintrag in CHANGELOG.md"
fi

# Heuristiken für neu hinzugefügte Zeilen
ADDED="$(git diff -U0 "$MERGE_BASE" -- $(echo "$CHANGED" | grep -E '\.(php|js)$' | grep -v '\.min\.js$') 2>/dev/null; git diff -U0 -- $(echo "$CHANGED" | grep -E '\.(php|js)$' | grep -v '\.min\.js$') 2>/dev/null)"
# Kommentarzeilen und Zeilen, die das Problem schon lösen ($3), nicht melden
check() { # Muster, Text
    local hits
    hits="$(echo "$ADDED" | grep -E '^\+[^+]' | grep -vE '^\+\s*(//|#|\*|/\*)' | grep -E "$1" | { if [ -n "${3:-}" ]; then grep -viE "$3"; else cat; fi; } | head -3)"
    [ -n "$hits" ] && warn "$2"$'\n'"$(echo "$hits" | sed 's/^/           /')"
}
check '<(script|style)( |>)' "<script>/<style> ohne nonce=\"<?= rex_response::getNonce() ?>\"? (strikte CSP)" 'nonce|type="(application/(ld\+)?json|text/template)"'
check '\$_(GET|POST|REQUEST|COOKIE)\[' "Direkter Zugriff auf \$_GET/\$_POST/\$_COOKIE – rex_request::get()/post()/cookie() verwenden"
check '(innerHTML|insertAdjacentHTML)[^;]*\$\{' "innerHTML mit Template-Werten – Werte maskieren (escapeHtml) oder textContent verwenden"
check "<\?= *\\\$[a-zA-Z_]+(\[|->)?[^?]*\?>" "Ausgabe ohne rex_escape()? (nur ignorieren, wenn der Wert bewusst HTML ist)"
check "func.*=== *'delete'" "Löschaktion: CSRF-Token prüfen (\$csrf->isValid())" 'isValid' 

echo
echo "$errors Fehler, $warnings Hinweise (Basis: $BASE)."
[ "$errors" -eq 0 ]
