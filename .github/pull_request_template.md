## Problem

<!-- Was geht nicht, wie lässt es sich nachstellen? Issue verlinken, z. B. "Fixes #123". -->

## Lösung

<!-- Was wurde geändert und warum so? Bitte nur ein Thema pro PR. -->

## Kompatibilität

<!-- Ändert sich etwas für bestehende Installationen (Konfiguration, Fragmente, Cookies, JS-API)? Wenn ja: wie ist der Übergang? -->

## Getestet

<!-- REDAXO-, PHP-Version, Browser. Welche Fälle wurden tatsächlich durchgespielt (auch Fehlerfälle)? -->

## Checkliste

- [ ] `make pr-check` ohne Fehler
- [ ] `npm run minify` ausgeführt, falls `assets/consent_manager_frontend.js` geändert
- [ ] Neue Texte in `de_de`, `en_gb` und `sv_se`
- [ ] Eintrag in `CHANGELOG.md`
- [ ] Funktioniert mit strikter Content Security Policy (Nonce, keine Inline-Handler)

<!-- Sicherheitslücken bitte nicht hier, sondern über "Security → Report a vulnerability" melden. -->
