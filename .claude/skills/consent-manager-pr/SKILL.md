---
name: consent-manager-pr
description: Änderungen am consent_manager-AddOn so vorbereiten, dass daraus ein guter Pull Request wird – Kompatibilität, CSP, Sicherheit, Tests, Sprachdateien, minifiziertes JS, CHANGELOG und PR-Beschreibung. Verwenden, bevor Code für einen PR geändert oder ein PR angelegt wird.
---

# Pull Requests für consent_manager

consent_manager läuft auf vielen produktiven REDAXO-Seiten. Ein PR wird nur übernommen, wenn er
**nachvollziehbar getestet**, **rückwärtskompatibel** und **auf ein Thema beschränkt** ist.

## 1. Vor dem Ändern

- **Ein Thema pro PR.** Keine Nebenbei-Umbauten, keine Formatierungsänderungen an unbeteiligten Stellen.
- Das Problem erst **nachstellen** (lokale REDAXO-Instanz), dann ändern. Ohne nachgestellten Fehler kein Fix.
- Behauptungen prüfen: Gibt es die genannte Funktion, Option, Klasse wirklich? Wird der Code-Pfad überhaupt
  ausgeführt? (Mehrere PRs enthielten doppelte Registrierungen, Variablen ohne Wirkung oder Optionen, die es nicht gibt.)
- Vorhandene Helfer nutzen statt neue zu bauen: `Utility::cookieName()`, `Utility::cookieAttributes()`,
  `Utility::has_consent()`, `rex_response::getNonce()`.

## 2. Kompatibilität (Pflicht)

Nicht ändern oder entfernen ohne Übergangslösung:

- Konfigurationsschlüssel in `rex_config` und ihre Werteformate (gespeicherte Werte bestehender Seiten müssen weiter gelten)
- Fragmente unter `fragments/` und die Variablen, die sie erwarten (Seiten überschreiben sie im `project`-AddOn)
- öffentliche Methoden, Extension Points, JS-Globals (`consent_manager_parameters`, `consent_manager_showBox()` …)
- Cookie-Namen und -Format – ein geänderter Cookie bedeutet, dass alle Besucher erneut gefragt werden
- Datenbanktabellen und Spalten (Änderungen nur über `install.php`/`update.php`, idempotent)

Neue Optionen bekommen einen Standardwert, der das bisherige Verhalten beibehält.

## 3. Sicherheit und CSP

- Ausgaben escapen: `rex_escape()` in PHP, im JS `textContent` statt `innerHTML` für fremde Werte.
- Eingaben über `rex_request()`/`rex_get()`/`rex_post()` mit Typ, nie direkt `$_GET`/`$_POST`/`$_COOKIE`.
- Aktionen im Backend (speichern, löschen) mit CSRF-Prüfung (`rex_csrf_token`), APIs mit Rechteprüfung.
- Werte aus URLs/Medien-Links strikt prüfen (Allowlist statt Blocklist, z. B. Video-IDs per Regex).
- Strikte CSP muss funktionieren: `<script>`/`<style>` mit `nonce="<?= rex_response::getNonce() ?>"`,
  keine Inline-Event-Handler (`onclick=`), keine `style`-Attribute in neuen Templates.
  Die Nonce nie an Inhalte weitergeben, die Redakteure oder Besucher beeinflussen können.
- Sicherheitsrelevante Funde nicht öffentlich im PR beschreiben, sondern über
  „Security → Report a vulnerability“ im Repository melden.

## 4. Pflichtschritte vor dem PR

1. `assets/consent_manager_frontend.js` geändert → `npm ci && npm run minify` und die `.min.js` mitcommitten
   (die CI prüft das). Die `.min.js` nie von Hand bearbeiten.
2. Neue Texte in **allen** Sprachdateien anlegen: `lang/de_de.lang`, `lang/en_gb.lang`, `lang/sv_se.lang`.
3. `CHANGELOG.md`: Eintrag unter der obersten, unveröffentlichten Version (Abschnitte Behoben / Neu / Intern).
   Die Versionsnummer in `package.yml` nicht ändern – das macht der Maintainer beim Release.
4. `make pr-check` (oder `.claude/hooks/pr-check.sh`) ausführen und alle FEHLER beheben, HINWEISE begründen.
5. In einer REDAXO-Instanz testen: Box im Frontend (Standard-Theme und mindestens ein Framework-Theme),
   Zustimmung/Ablehnung/Widerruf, Backend-Seite der Änderung, Browser-Konsole ohne Fehler, falls relevant mit CSP.

## 5. PR-Beschreibung

Kurz und überprüfbar, auf Deutsch oder Englisch, mit diesen Abschnitten:

```markdown
## Problem
Was geht nicht, wie lässt es sich nachstellen? (Issue verlinken: Fixes #123)

## Lösung
Was wurde geändert und warum so? Welche Alternativen wurden verworfen?

## Kompatibilität
Ändert sich etwas für bestehende Installationen (Konfiguration, Fragmente, Cookies, JS-API)? Wenn ja: Übergang.

## Getestet
REDAXO-Version, PHP-Version, Browser; welche Fälle wurden durchgespielt (auch Fehlerfälle)?
```

Keine erfundenen Testergebnisse: Nur aufschreiben, was tatsächlich ausgeführt wurde.
