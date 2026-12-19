# Consent Manager für REDAXO CMS

> **Projektleitung (Lead) gesucht:** Für consent_manager suchen wir eine neue Projektleitung, die das AddOn weiterentwickelt, Issues und Pull Requests betreut und Releases verantwortet. Interesse? Bitte in [#530](https://github.com/FriendsOfREDAXO/consent_manager/issues/530) oder im REDAXO-Slack (`#consent-manager`) melden.

![Logo](https://github.com/FriendsOfREDAXO/consent_manager/blob/assets/consent_manager-logo2.png?raw=true)

## Überblick

Der Consent Manager bietet eine DSGVO-konforme Lösung für die Einholung und Verwaltung von Einwilligungen zu Cookies und externen Diensten.

### Kernfunktionen

- Datenschutz-Opt-In-Banner für Dienste und Cookies
- Flexible Gruppierung von Diensten
- Nachträgliche Änderung der Einstellungen durch Besucher
- Mehrsprachig und Multi-Domain-fähig
- Eindeutige Dienstvarianten für domainabhängige Skripte
- Pro Sprache wahlweise geerbte oder eigene Dienstzuweisungen je Gruppe
- IDN-/Umlaut-Domains werden robust unterstützt (UTF-8/Punycode)
- Automatische Frontend-Einbindung (Auto-Inject)
- Inline-Consent für Embeds (YouTube, Vimeo, Maps etc.)
- Google Consent Mode v2
- Framework-First Support (UIkit, Bootstrap, Tailwind, Bulma)

![Screenshot](https://github.com/FriendsOfREDAXO/consent_manager/blob/assets/consent_manager.png?raw=true)

## Rechtlicher Hinweis

Die mitgelieferten Texte und Cookie-Definitionen sind Beispiele ohne Gewähr. Betreiber sind selbst verantwortlich für die rechtskonforme Integration und sollten Inhalte rechtlich prüfen lassen.

### Stand der rechtlichen Anforderungen

Ein Abgleich mit der DSK-Orientierungshilfe Digitale Dienste (11/2024), den EDSA-Vorgaben und dem AddOn [consent_kit](https://github.com/FriendsOfREDAXO/consent_kit) steht in [#530](https://github.com/FriendsOfREDAXO/consent_manager/issues/530) – mit Vergleichstabelle und den noch offenen Punkten:

- Drittland-Angabe je Dienst (z. B. USA) und Hinweise auf der ersten Ebene
- Protokoll ohne IP-Adresse und mit automatischer Aufbewahrungsfrist
- Warnung bei Tracking-Diensten in Pflichtgruppen („Notwendig“)
- optionale schwebende Schaltfläche zum Widerruf
- Browser-Signal GPC (Global Privacy Control)

**Einige dieser Punkte würden das bisherige Verhalten ändern** und sind deshalb noch nicht umgesetzt: Eine automatische Aufbewahrungsfrist löscht ältere Protokolleinträge, ein Protokoll ohne IP liefert diesen Wert nicht mehr, GPC blendet die Box für Besucher mit dem Signal aus, und überschriebene Box-Fragmente zeigen neue Angaben (Drittland) erst nach Anpassung. Solche Änderungen kommen nur als Einstellung oder mit deutlichem Hinweis im [CHANGELOG](CHANGELOG.md). Beiträge sind willkommen – siehe [Pull Requests vorbereiten](#entwicklung-pull-requests-vorbereiten).

## Dokumentation

Die technische Dokumentation ist in thematische Einzeldokumente unter `docs/` aufgeteilt.

### Einstieg

- Installation & Grundeinrichtung: [docs/installation_und_grundeinrichtung.md](docs/installation_und_grundeinrichtung.md)
- Tutorial: [docs/tutorial_so_gehts.md](docs/tutorial_so_gehts.md)
- Dev Kurzhilfe: [docs/DEV_QUICKSTART.md](docs/DEV_QUICKSTART.md)

### Konfiguration

- Erweiterte Konfiguration: [docs/erweiterte_konfiguration.md](docs/erweiterte_konfiguration.md)
- Dienste & Gruppen (inkl. Multidomain-Varianten und Mehrsprachigkeit): [docs/dienste_und_gruppen.md](docs/dienste_und_gruppen.md)
- Manuelle Einrichtung: [docs/manuelle_einrichtung.md](docs/manuelle_einrichtung.md)

### Entwicklung

- API (JS, Events, PHP): [docs/api.md](docs/api.md)
- Inline-Consent: [docs/inline.md](docs/inline.md)
- Themes, Best Practices & CSP: [docs/themes_best_practices_csp.md](docs/themes_best_practices_csp.md)

### Projektinfos

- Credits: [docs/credits.md](docs/credits.md)
- Support & Community: [docs/support_und_community.md](docs/support_und_community.md)
- Changelog: [CHANGELOG.md](CHANGELOG.md)
- Lizenz: [LICENSE.md](LICENSE.md)

## Entwicklung: Asset-Minify

Für reproduzierbare Minify-Ergebnisse (lokal und in GitHub Actions) nutzt das Addon npm-Skripte.

1. Abhängigkeiten installieren:
	`npm ci`
2. Frontend-JS minifizieren:
	`npm run minify`
3. Prüfen, ob die minifizierte Datei aktuell committed ist:
	`npm run check:minify`

Alternativ über Makefile:

`make minify-assets`

## Entwicklung: Pull Requests vorbereiten

Vor einem Pull Request bitte die automatischen Prüfungen ausführen (im geklonten Repository):

```bash
npm ci          # einmalig, für die JS-Minifizierung
make pr-check   # oder: .claude/hooks/pr-check.sh
```

`make pr-check` vergleicht die Änderungen mit `origin/main` und meldet:

- **Fehler** (müssen behoben werden): PHP- oder JS-Syntaxfehler, nicht neu gebaute
  `assets/consent_manager_frontend.min.js`, neue Sprachschlüssel, die nicht in allen
  Sprachdateien (`de_de`, `en_gb`, `sv_se`) stehen.
- **Hinweise** (prüfen und ggf. im PR begründen): fehlender Eintrag in `CHANGELOG.md`,
  `<script>`/`<style>` ohne Nonce, direkter Zugriff auf `$_GET`/`$_POST`/`$_COOKIE`,
  `innerHTML` mit eingesetzten Werten, Ausgaben ohne `rex_escape()`, Löschaktionen ohne CSRF-Prüfung.

Mit einer anderen Basis prüfen: `PR_CHECK_BASE=upstream/main make pr-check`.

Die PR-Beschreibung bitte nach der Vorlage gliedern (Problem, Lösung, Kompatibilität, Getestet) –
GitHub füllt sie beim Anlegen des PR automatisch ein. Pro PR nur ein Thema.

### Mit Claude Code

Wer [Claude Code](https://docs.claude.com/en/docs/claude-code/overview) nutzt, bekommt die Regeln
automatisch, sobald Claude Code im Repository-Ordner gestartet wird:

- **Skill `consent-manager-pr`** (`.claude/skills/consent-manager-pr/SKILL.md`): Leitfaden zu
  Kompatibilität, CSP, Sicherheit, Tests und PR-Beschreibung. Claude zieht ihn bei passenden Aufgaben
  selbst heran; gezielt aufrufen mit `/consent-manager-pr` oder z. B. „Bereite meine Änderung nach
  dem Skill consent-manager-pr für einen PR vor“.
- **Hooks** (`.claude/settings.json`), beim ersten Start einmal bestätigen:
  - Nach jeder Dateiänderung: Syntaxprüfung der PHP- bzw. JS-Datei; nach Änderungen an
    `assets/consent_manager_frontend.js` wird die `.min.js` automatisch neu gebaut
    (setzt `npm ci` voraus). Handänderungen an `.min.js`-Dateien werden zurückgewiesen.
  - Vor `gh pr create`: `pr-check` läuft und verhindert das Anlegen des PR, solange Fehler bestehen.

Voraussetzungen für die Hooks: `bash`, `git`, `php` und `node` im Pfad. Fehlt `php` oder `node`,
wird die jeweilige Prüfung übersprungen. Abschalten lassen sich die Hooks lokal über
`.claude/settings.local.json` oder `/hooks` in Claude Code.

KI-gestützte Änderungen sind willkommen, werden aber wie jeder andere Beitrag geprüft: Bitte nur
Testergebnisse angeben, die tatsächlich ausgeführt wurden.

## Support und Community

### Fehler melden

- GitHub Issues: https://github.com/FriendsOfREDAXO/consent_manager/issues

### Contributions

Pull Requests sind willkommen – bitte vorher [„Pull Requests vorbereiten“](#entwicklung-pull-requests-vorbereiten) lesen.

### Community

- REDAXO Slack: `#consent-manager`
- REDAXO Forum: https://friendsofredaxo.github.io/forum/

---

Made with ❤️ by Friends Of REDAXO
