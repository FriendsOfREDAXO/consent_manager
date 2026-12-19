#!/usr/bin/env bash
# Claude-Code-Hook (PostToolUse auf Edit/Write): prüft die gerade geänderte Datei.
# Exit 2 meldet Claude einen Fehler zurück, damit er ihn sofort behebt.

input="$(cat)"
file="$(printf '%s' "$input" | grep -oE '"file_path" *: *"[^"]*"' | head -1 | sed -E 's/.*: *"(.*)"/\1/')"
[ -n "$file" ] && [ -f "$file" ] || exit 0

root="$(git -C "$(dirname "$file")" rev-parse --show-toplevel 2>/dev/null)" || exit 0
rel="${file#"$root"/}"

case "$rel" in
    *.php)
        if command -v php >/dev/null 2>&1; then
            out="$(php -l "$file" 2>&1)" || { echo "PHP-Syntaxfehler in $rel: $out" >&2; exit 2; }
        fi
        ;;
    assets/consent_manager_frontend.js)
        if command -v node >/dev/null 2>&1; then
            node --check "$file" 2>&1 >/dev/null || { echo "JS-Syntaxfehler in $rel" >&2; exit 2; }
            if [ -x "$root/node_modules/.bin/terser" ]; then
                (cd "$root" && npm run --silent minify >/dev/null 2>&1) \
                    || { echo "npm run minify ist fehlgeschlagen" >&2; exit 2; }
            else
                echo "Hinweis: consent_manager_frontend.min.js muss neu gebaut werden ('npm ci && npm run minify')." >&2
                exit 2
            fi
        fi
        ;;
    assets/*.min.js)
        echo "Minifizierte Dateien nicht von Hand ändern – Quelldatei bearbeiten und 'npm run minify' ausführen." >&2
        exit 2
        ;;
    assets/*.js)
        if command -v node >/dev/null 2>&1; then
            node --check "$file" 2>&1 >/dev/null || { echo "JS-Syntaxfehler in $rel" >&2; exit 2; }
        fi
        ;;
    lang/*.lang)
        echo "Hinweis: Neue oder geänderte Schlüssel in allen Sprachdateien pflegen (de_de, en_gb, sv_se)." >&2
        ;;
esac
exit 0
