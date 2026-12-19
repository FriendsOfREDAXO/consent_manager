# REDAXO consent_manager - Changelog

## Version 5.10.0 - unveröffentlicht

Abgleich mit der DSK-Orientierungshilfe Digitale Dienste, offene Punkte in #530. **Für dieses AddOn wird eine neue Projektleitung gesucht** (siehe README).

### Geändert (bitte beachten)

- **Ablehnung gilt länger:** Wer nur notwendige Dienste wählt, wird standardmäßig erst nach **180 Tagen** erneut gefragt (bisher fest 14 Tage). Neue Einstellung *Einstellungen → Technische Details → Lebensdauer einer Ablehnung*; höchstens die Lebensdauer des Cookies. Ständiges Nachfragen nach einer Ablehnung gilt als Druck auf die Besucher (EDSA Cookie-Banner-Taskforce). Wer das alte Verhalten möchte, trägt 14 ein.
- **„Alle akzeptieren“ statt „Alle auswählen“:** Die Schaltfläche erteilt die Einwilligung sofort, die Beschriftung sagt das jetzt (DSK OH Rn. 134 ff.). Unveränderte Standardtexte (de, en, sv) werden beim Update umgestellt, eigene Texte bleiben; die Texte-Seite weist auf eine unklare Beschriftung hin.
- **Theme „A11y Banner unten“:** „Alle akzeptieren“ ist nicht mehr farbig hervorgehoben, alle drei Schaltflächen sind gleich gestaltet. Die bisherige weiße Schrift auf Grün erreichte keinen Kontrast von 4,5:1.

### Behoben

- „Nur notwendige“ fehlte auf der ersten Ebene, wenn der Text leer war. Jetzt greift der Standardtext in der Sprache der Seite (de, sv, sonst en).
- Die Lebensdauer des Cookies wird als Zahl ausgegeben und auf 400 Tage begrenzt (Höchstwert der Browser).


## Version 5.9.5 - 2026-12-19

Danke an @alexwenz (#520) und an @oioix für die genauen Fehlerberichte und Korrekturen (#521, #522, #523, #525, #526).

### Behoben

- Einwilligungen gehen nicht mehr verloren, wenn die Seite nach dem Speichern neu lädt: Die Anfrage an das Protokoll wird nicht mehr abgebrochen (`keepalive`), vor dem Neuladen wird höchstens 1,5 Sekunden auf die Antwort gewartet (#523, #525). Ohne Neuladen kommt das Event `consent_manager-saved` wie bisher sofort.
- Strikte Content Security Policy mit Nonce: Die Box der CSS-Frameworks (Bootstrap, UIkit, Bulma, Tailwind) behält ihr Layout und lässt sich wieder schließen. `style`-Attribute des Templates werden per JavaScript gesetzt, der `<style>`-Block bekommt die Nonce der aktuellen Seite statt der aus dem gecachten Script. Das Standard-CSS hat ebenfalls eine Nonce (#521).
- „Anbieter::“ mit doppeltem Doppelpunkt in den Framework-Boxen (#521).
- Wird der Cookie-Name geändert, löscht der Server Cookies unter dem bisherigen Namen bei den Besuchern (#522). Das Protokoll nutzt den eingestellten Cookie-Namen; bisher wurde bei einem eigenen Namen nichts protokolliert.
- oEmbed: Videos aus CKE5 werden nur noch mit gültiger YouTube- oder Vimeo-Adresse eingebunden, auch wenn die Adresse ohne `https://` gespeichert ist (#520). Neu erkannt werden `youtube-nocookie.com`, `youtube.com/v/…` und `player.vimeo.com/video/…`. Der oEmbed-Filter lief bisher doppelt.
- Die Einwilligungs-Historie (`cookiedb.php`) zeigt nur noch die Einträge des eigenen Besuchers.
- Debug-Panel und Statistik geben alle Werte maskiert aus. Die Statistik verlangt das Recht `consent_manager[]` (#520).
- Löschen in den Listen (Domains, Dienste, Gruppen, Texte) prüft den Formular-Token.
- Box-Texte dürfen weiterhin einfaches HTML enthalten (Links, Hervorhebungen, Listen, Bilder), Scripts, Event-Attribute und `javascript:`-Links werden entfernt.
- Vorschaubilder werden nur für gültige YouTube- und Vimeo-IDs geladen, Themes nur aus Theme-Dateien.
- Der Setup-Assistent übernimmt die bereinigte Domain.

### Neu

- Einstellungen → Technische Details: `SameSite` (Lax, Strict, None) und `Secure` für den Consent-Cookie (#526). Bei `None` wird `Secure` immer gesetzt, sonst nehmen Browser den Cookie nicht an. Der Cookie-Name wird beim Speichern geprüft (Buchstaben, Ziffern, `-`, `_`).

### Intern

- Verweise auf die entfernte `consent_manager_polyfills.js` entfernt (#523).
- Versehentlich eingecheckte, kompilierte Themes aus einem `project`-AddOn (`themes/project_*.css`) entfernt; solche Dateien werden pro Installation bei Bedarf neu erzeugt und sind jetzt in `.gitignore`.
- Hilfen für Pull Requests: `make pr-check`, PR-Vorlage sowie Skill und Hooks für Claude Code (siehe README, #528).

## Version 5.9.4 - 2026-11-19

### Behoben

- Vorschaubilder für YouTube-Videos, deren Kennung einen Unterstrich enthält (z. B. `EZ_K-FBZbn8`), werden wieder geladen – bisher erschien nur ein grauer Platzhalter (#516).

## Version 5.9.3 - 2026-11-19

Danke an Norbert Micheel (@tyrant88) für die Korrektur der Weiterleitungen (#508).

### Behoben

- Wer Dienste, Gruppen oder Texte in einer weiteren Sprache anlegen wollte, wurde zur Hauptsprache weitergeleitet, landete dort aber in der Liste statt im Formular. Jetzt öffnet sich das Formular samt Hinweis. Die Weiterleitungen sind außerdem kompatibel mit Web Application Firewalls (#508).
- Der JSON-Export zeigt eine Fehlermeldung, wenn er nicht klappt, statt eine leere Datei zu liefern (#509).
- Im Debug-Modus erscheinen keine Testausgaben mehr im Frontend und beim Speichern von Domains (#510).
- Vorschaubilder von YouTube und Vimeo nutzen den in REDAXO eingestellten Proxy (#512).
- Das Systemlog bleibt beim Laden von Vorschaubildern ruhig – einen Eintrag gibt es nur noch, wenn wirklich kein Bild geladen werden kann (#512, #513).

### Intern

- Mehr REDAXO-Bordmittel statt eigener PHP-Lösungen (Cookies, Dateien, Ausgaben) (#509, #511, #514).

## Version 5.9.2 - 2026-11-07

### Verbesserungen

- Inline-Consent für YouTube und Vimeo: Platzhalter und geladenes Video haben jetzt dasselbe Seitenverhältnis (Standard 16:9). Bisher war der Platzhalter bei voller Breite flach (Mindesthöhe 300px, z. B. 900 × 347px) und das Video lud danach mit festen 640 × 360px. Der Container trägt die Klasse `consent-inline-video`, das iframe `consent-inline-video-frame` (auch bei direkter Ausgabe mit bestehender Einwilligung); anpassbar über `--consent-video-aspect-ratio`. Ist der Platzhalter schmaler als 560px, behält er seine Mindesthöhe, damit Hinweis und Buttons nicht abgeschnitten werden (Container Query).

## Version 5.9.0 - 2026-10-26

Danke an @xong (#501) für den genauen Fehlerbericht, an @lemonhead (#503) für Fehlerbericht und Test der Korrektur, an @alexwenz für die Überarbeitung des Setup-Assistenten (#502) und an @IngoWinter für den Anstoß.

### Bugfixes

- Bei nur einer Sprache fehlten die Unterreiter von Darstellung (Themes, Theme-Editor) und Einstellungen (Setup, Import & Export). Ausgeblendet werden jetzt nur noch die Sprachreiter auf Gruppen, Diensten und Texten.
- Inline-Consent: „Alle zulassen“ hielt nur einen Seitenaufruf, sobald die Box mit ausgegeben wird ([#501](https://github.com/FriendsOfREDAXO/consent_manager/issues/501)). `consent_inline.js` schrieb einen Zeitstempel statt der `cachelogid` des Servers ins Cookie, `consent_manager_frontend.js` löschte es deshalb beim nächsten Aufruf. Jetzt übernimmt das Inline-Script Version, `cachelogid` und Dienst-Fingerprint vom Server, nutzt den eingestellten Cookie-Namen (bisher fest `consentmanager`) und dieselben Attribute `SameSite`/`Secure`.
- `Frontend::getJS()` (manuelle Einbindung) gab eine leere `cachelogid` aus. Die Einwilligung hielt dadurch keinen einzigen Seitenaufruf, die Box erschien jedes Mal neu.
- CSP: Nachgeladene Dienst-Scripts bekamen die Nonce des JS-Requests (`consent_manager_outputjs`) statt der Seite und wurden von einer nonce-basierten CSP blockiert ([#503](https://github.com/FriendsOfREDAXO/consent_manager/issues/503)). Die Seiten-Nonce kommt jetzt aus den Inline-Parametern von `box_cssjs.php`, ersatzweise vom eigenen Script-Tag; die gecachte JS-Antwort enthält keine Nonce mehr. Scripts, die ein Dienst selbst nachlädt (z. B. `matomo.js`), brauchen weiterhin `'strict-dynamic'` oder die Hosts in der CSP.
- CSP im Inline-Consent: Scripts aus Inline-Inhalten bekommen die Nonce der Seite, sowohl beim Nachladen nach dem Klick als auch bei der direkten Ausgabe, wenn die Einwilligung schon besteht; eine Nonce im Inhalt wird ersetzt. Diese Scripts laufen damit auch unter scharfer CSP – an `InlineConsent::doConsent()` nur Inhalte aus Template, Modul oder Backend übergeben, keine Besucher-Eingaben.

### Nutzerführung

- Checkliste „Erste Schritte“: Solange Domain, Gruppen oder Dienste fehlen, zeigt jede Unterseite (außer Einstellungen und Darstellung) oben eine Checkliste mit Status je Schritt, Links zu den Seiten und dem Button zum Setup-Assistenten. Bisher landete man nach der Installation in einer leeren Liste ohne Hinweis, was zu tun ist.
- Setup-Assistent auf allen Unterseiten verfügbar (zentral eingebunden) statt nur auf Domains und Einstellungen; auf der Einstellungsseite war das Modal zuvor doppelt eingebunden.
- Neuer Hauptpunkt „Darstellung“ mit den Unterseiten „Ausgabe & Framework“, Themes und Theme-Editor (bisher Themes und Theme-Editor als eigene Hauptpunkte, die Ausgabe-Optionen in den Einstellungen). Die Seitenschlüssel lauten jetzt `consent_manager/design/theme`, `…/design/theme_editor`, `…/design/output`.
- Navigation neu sortiert und einheitlich deutsch: Gruppen, Dienste, Domains, Texte, Darstellung, Redaktion, Einstellungen, Protokoll, Hilfe.

### Darstellung

- Live-Preview im Theme-Editor und Theme-Vorschauen funktionieren jetzt auch ohne angelegte Domain bzw. ohne Domain-Zuordnung der Gruppen: Die Vorschau zeigt dann alle Gruppen der aktuellen Sprache (nur im Backend-Preview, das Frontend bleibt unverändert). Bisher blieb der Vorschau-Iframe leer und die Details ließen sich nicht öffnen; die Themes-Seite zeigt statt zweier Sperr-Hinweise einen Hinweis und trotzdem die Theme-Kacheln.
- Themes und Theme-Editor sind immer erreichbar. Ist ein CSS-Framework oder „Eigenes CSS“ aktiv, erklärt ein Hinweis, warum Themes gerade nicht ausgegeben werden, und schaltet sie mit einem Klick wieder ein (bisher nur eine Fehlermeldung ohne Weg zurück). Die Einstellungsseiten laden sich nach dem Speichern neu.

### Einstellungen

- Setup-Assistent technisch überarbeitet, er läuft nur noch im Backend (#502).
- In Unterseiten aufgeteilt (wie bei anderen AddOns): „Allgemein“ (Funktion & Datenschutz, technische Details) und „Setup, Import & Export“ (Setup-Vorlagen, Sprach-Sync, JSON-Export/-Import, Wizard); die Ausgabe-/Framework-Optionen liegen unter „Darstellung“. Bisher stand alles auf einer zweispaltigen Seite. Links auf `consent_manager/config` landen automatisch auf „Allgemein“.
- Wizard-Button ist ein normaler Primär-Button ohne animierten Farbverlauf-Rahmen und Pulsieren; solange keine Domain existiert, übernimmt die Checkliste den Aufruf.

### Backend-Aufräumen (ohne Funktionsänderung)

- Redaktions-Bereich: Farbige Karten, eigener Style-Block und Inline-Styles entfernt; die Seite nutzt die REDAXO-Standardbausteine (Hinweise, Panels, ein Primär-Button) und folgt damit auch dem dunklen Backend-Theme ohne Sonderregeln.
- Einstellungen und Domain-Formular mit Standard-Abschnitten statt farbiger Panels; Gruppen-Formular mit Standard-Checkboxen und Hinweisliste; Sidebar-Panels und Setup-Buttons im Standard-Look; nur noch ein Primär-Button je Seite, Löschen als `btn-delete`.
- Dienst-Formular: Hilfetext zum YAML-Format der Cookie-Definitionen.

## Version 5.8.5 - 2026-09-22

### Bugfixes

- Duplizieren von Diensten und Gruppen: Der Parameter `func=duplicate` wurde von yform_usability abgefangen (Umleitung in die YForm-Tabellenverwaltung); die Aktion heißt jetzt `func=copy`. Die Weiterleitung zum neuen Datensatz enthielt `&amp;` und zeigte statt des Formulars die Liste.

## Version 5.8.4 - 2026-08-13

### Behobene Fehler (Bugfixes)

* **Media Manager / External Thumbnail Effect:**
  * **Strict Matching:** Der Reguläre Ausdruck zur Ermittlung des Video-Services matcht nun strikt gegen die in `self::SERVICES` definierten Dienste. Dadurch werden reguläre Medien (z. B. Bilder mit mehreren Unterstrichen im Dateinamen) nicht mehr fälschlicherweise als externe Thumbnails interpretiert.
  * **Fehlerbehandlung:** Unbekannte Video-Services werfen keine `rex_exception` mehr, sondern liefern direkt das Fallback-Bild.
  * **Performance & Noise:** Verhindert unbeabsichtigte HTTP-Requests an externe Dienste sowie unnötige Log-Einträge und Cache-Müll (insbesondere im Zusammenspiel mit `cache_warmup`).


## Version 5.8.2 - 31.07.2026

- **Fix (Multidomain/Dienstzuordnung):** In der Dienstauswahl von Cookie-Gruppen wird neben dem Dienstnamen jetzt auch die optionale „Variante / Zweck“ angezeigt. Gleichnamige Dienste mit unterschiedlichen domainabhängigen Skripten lassen sich dadurch eindeutig unterscheiden und auswählen.
- **Fix (Mehrsprachigkeit/Gruppen):** Die Variantenbezeichnung wird in allen Auswahlzuständen berücksichtigt: Primärsprache, geerbte Zuordnung, eigene sprachspezifische Zuordnung und global deaktivierte sprachspezifische Zuordnung. Die vorhandene Live-Suche findet Dienste ebenfalls über die Variante.
- **Fix (Backend/Encoding):** Zusammengesetzte Dienstbezeichnungen werden erst bei der Ausgabe escaped, sodass Sonderzeichen in Dienstnamen und Varianten korrekt dargestellt werden.
- **Wartung (RexStan):** Sieben Meldungen in der Cookie-Gruppenverwaltung beseitigt: redundante Typprüfungen entfernt, SQL-Werte für Checkbox-Optionen typisiert und bereits durch den Kontrollfluss garantierte Bedingungen vereinfacht.

## Version 5.8.1 - 20.07.2026

- **Fix (Settings/Cookie-Name):** Das Feld „Cookie-Name“ zeigt jetzt den aktuell gespeicherten Wert aus den Addon-Einstellungen an und speichert Änderungen korrekt zurück.
- **UX (Settings/Cookie-Name):** Der bisherige reine Placeholder-Ansatz wurde entfernt, damit der sichtbare Wert eindeutig als tatsächliche Konfiguration erkennbar ist.

## Version 5.8.0 - 17.07.2026

- **Feature (Mehrsprachigkeit/Gruppen):** Pro Cookie-Gruppe kann in Nicht-Primärsprachen optional zwischen geerbter und eigener Dienstzuweisung umgeschaltet werden (`inherit` / `custom`).
- **Feature (Settings/Global):** Neuer globaler Schalter für sprachspezifische Dienstzuweisungen pro Gruppe ergänzt. Ist der Schalter deaktiviert, werden Dienste in Übersetzungen immer aus der Primärsprache geerbt.
- **Feature (Listen-Status):** In der Gruppenliste wurde ein zusätzlicher Statusindikator für Dienstzuweisungen ergänzt (Primär, geerbt, abweichend, global deaktiviert).
- **Feature (UX/Gruppen-Formular):** Live-Umschaltung im Backend-Formular verbessert: Bei „Eigene Dienstzuweisung“ wird die Auswahl sofort eingeblendet, bei „Erben“ ausgeblendet.
- **Feature (UX/Gruppen-Formular):** Beim ersten Wechsel auf „Eigene Dienstzuweisung“ werden die Häkchen initial aus der Primärsprache übernommen, damit kein leerer Startzustand entsteht.
- **Feature (UX/Checkboxen):** Die visuelle Checkbox-Darstellung im Custom-Modus wurde an die Primärsprache angeglichen.
- **Fix (Kompatibilität/Altinstallationen):** Zugriff auf neue Spalten (`cookie_mode`, `cookie_custom`) wird robust gegen ältere Datenbankschemata abgesichert; dadurch keine Warnung „Field ... does not exist in result“ mehr vor dem Update-Lauf.
- **Fix (Resolver/Runtime):** Die effektive Dienstauflösung berücksichtigt globalen Schalter und Sprachmodus konsistent; bei `custom` ohne eigene Auswahl bleibt der Primärsprach-Fallback aktiv.
- **Feature (Consent-Logik):** Re-Consent wird bei Sprachwechsel nur noch dann erzwungen, wenn sich der effektive Dienst-Scope tatsächlich unterscheidet (Scope-Fingerprint über Service-UIDs).
- **Feature (Consent-Cookie):** Der Consent-Cookie speichert zusätzlich einen `service_scope_hash`; bestehende Cookies ohne Hash werden per Backfill ergänzt.
- **Fix (Frontend-Auslieferung):** Asset-/Selector-Anpassungen für reales Formular-Markup und saubere Initialisierung im `rex:ready`-Kontext vorgenommen.
- **Update/Install:** Neue Config-Defaults für `cookiegroup_language_custom_services_enabled` und `reconsent_on_scope_change` in Install- und Update-Pfad ergänzt.
- **Build/Workflow:** GitHub-üblicher Minify-Workflow ergänzt (`package.json`, `package-lock.json`, npm-Skripte und CI-Check), damit `assets/consent_manager_frontend.min.js` reproduzierbar und in Pull Requests automatisch prüfbar ist.

## Version 5.7.0 - 09.07.2026

- **Feature (Theme-Editor/Live):** Neuer Live-Theme-Editor mit direkter Echtzeit-Vorschau des realen Consent-Themes im Backend (inkl. sofort sichtbarer Anpassungen für Farben, Overlay, Backdrop und Details-Bereich).
- **Feature (Theme-Editor/Details):** Erweiterte Gestaltung des Details-Bereichs ergänzt: Gruppen-Header-Hintergrund, Gruppen-Header-Rahmenfarbe und Gruppen-Header-Schriftfarbe sind nun separat konfigurierbar.
- **Feature (Theme-Editor/Details-Button):** Details-Button deutlich erweitert: separate Einstellungen für Textfarbe, Hintergrund, Hover-Text, Hover-Hintergrund, Rahmenfarbe und Rahmenbreite.
- **Feature (Theme-Editor/Transparenz):** Für Hintergründe des Details-Buttons (normal + hover) wurden explizite „Transparent“-Optionen ergänzt, da native Colorpicker kein transparentes Farbfeld anbieten.
- **Feature (Theme-Editor/Typografie):** Schriftgrößen-Ausgabe auf `rem` umgestellt und optionaler Responsive-Typografie-Schalter mit `clamp()` ergänzt.
- **Feature (Theme-Editor/Komfort):** Automatische Farbvorschläge (Textfarbe aus Hintergrund) auf weitere Bereiche ausgeweitet und sofortige Übernahme in der Live-Vorschau verbessert.
- **Fix (Theme-Editor/Kontrast):** Kontrastprüfung für Inhalt-Linkfarbe nutzt jetzt den effektiven Tabellen-/Zeilenhintergrund (inkl. Transparenz), statt nur den Container-Hintergrund.
- **Fix (Theme-Editor/Details-Links):** Eigene Inhalt-Linkfarbe im Details-Bereich ist nun durchgängig angebunden (UI, Live-Vorschau, SCSS-Generierung).
- **Fix (Theme-Editor/Buttons):** Hover-Hintergrund- und Hover-Textfarbe der Aktionsbuttons werden in der Live-Vorschau berücksichtigt.
- **Fix (Consent mode v2)** Das google_consent_mode_v2-Script wurde mit defer eingebunden. Dadurch lief es erst nach dem HTML-Parsing und pushte gtag('consent','default', …) zu spät in den dataLayer. @tyrant88
- **Feature (Rename-Workflow/Listen):** Schlüssel-Umbenennung erfolgt jetzt direkt in den jeweiligen Listen (Dienste, Gruppen, Texte), ohne Seitenwechsel in die Settings.
- **Feature (Rename-Workflow/Sicherheit):** Vor einer echten Umbenennung ist ein Dry-Run jetzt verpflichtend. Ein Apply ohne passenden Dry-Run wird serverseitig blockiert.
- **UX (Rename-Workflow):** Apply-Button bleibt bis zum erfolgreichen Dry-Run deaktiviert und wird erst für genau die geprüfte Alt/Neu-Kombination freigeschaltet.
- **UX (Auswirkungen & Nacharbeit):** Dry-Run zeigt Auswirkungen, Risiken/Hinweise und mögliche manuelle Nacharbeiten direkt im Umbenennen-Dialog an.
- **Cleanup (Settings):** Der UID/Schlüssel-Rename-Block wurde aus der Settings-Seite entfernt, um doppelte Bedienwege zu vermeiden.
- **UX (Settings/Mehrsprachigkeit):** Panel „Sprach-Sync (fehlende Einträge)“ wird auf der Settings-Seite nur noch angezeigt, wenn mehr als eine Sprache vorhanden ist.

## Version 5.6.11 - 08.07.2026

- **UX (Mehrsprachigkeit/Listen):** Eigene Übersetzungsstatus-Spalte in den Listen für Dienste, Gruppen und Texte ergänzt.
- **UX (Mehrsprachigkeit/Status):** Sprach-Icon wird pro Datensatz als Statusindikator genutzt (grün = übersetzt, grau = nicht übersetzt).
- **UX (Listen-Layout):** Doppelmarkierungen entfernt (kein zusätzlicher Punkt mehr im Schlüssel), dadurch klarere und ruhigere Tabellenansicht.
- **Setup (Initial-Importe):** System-Cookie in den Setup-Dateien von `consent_manager` auf `consentmanager` umgestellt (UID, Cookie-Name und Gruppenzuordnung).
- **Setup (Initial-Importe):** Cookie-Definitionen für LinkedIn Insight Tag und Google Analytics in den Start-Setups auf den aktuellen Stand gebracht (inkl. `__cf_bm`, `bcookie`, `li_gc`, `lidc`, `_ga`, `_ga_S0R9E6EWX7`).
- **Kompatibilität:** Backend- und Cache-Logik akzeptiert für den System-Cookie jetzt sowohl `consent_manager` (Bestand) als auch `consentmanager` (neue Initial-Importe).
- **Fix (Cookie-Name aus Config):** Für den System-Cookie wird in der Ausgabe immer der in den Addon-Einstellungen konfigurierte Cookie-Name verwendet (statt statischer Setup-Werte).
- **Feature (UID-Rename-Workflow):** Neue zentrale Rename-Funktion in den Einstellungen mit Dry-Run vor Apply (Bereiche: Dienste, Gruppen, Texte).
- **Feature (UID-Rename-Workflow):** Dry-Run zeigt betroffene Sprachdatensätze, interne Referenzen, Risiken und Hinweise auf mögliche manuelle Nacharbeit.
- **Feature (UID-Rename-Workflow):** Apply aktualisiert UID sprachübergreifend im Zielbereich und passt abhängige Daten mit an (z. B. Gruppen-Referenzen; optional Consent-Logs bei Gruppen-Rename).
- **Fix (Mehrsprachigkeit/UID):** UID-Anlage in Nicht-Primärsprachen wird unterbunden; Benutzer werden auf die Primärsprache umgeleitet und erhalten einen Hinweis.
- **UX (Listen/Rename):** Umbenennen direkt aus den Listen (Dienste, Gruppen, Texte) möglich; aktueller Schlüssel wird im Rename-Panel automatisch über den Datensatz ermittelt.

## Version 5.6.10 - 05.07.2026

- **Fix (IDN/Domain-Matching):** Domain-Abgleich wurde über Variantenauflösung stabilisiert (UTF-8/Punycode), damit gespeicherte und angefragte Hosts zuverlässig zusammenfinden.
- **Fix (Backend-Validierung):** Hostname-Validierung akzeptiert nur noch echte Hostnamen und weist URLs mit Protokoll, Pfad, Query, Fragment oder Userinfo konsequent ab.
- **Fix (Domain-Setup):** Domain-Bereinigung im Setup-Wizard nutzt dieselbe Normalisierungslogik wie der Rest des Addons und speichert konsistente Domainwerte.
- **Fix (Cookie-Migration/Cleanup):** Serverseitiges Löschen alter Consent-Cookies nutzt jetzt normalisierte Domain-Varianten (inkl. host-only und Punkt-Präfix), damit Bereinigung auch bei IDN/Host-Edge-Cases zuverlässig greift.
- **Fix (Backend/YRewrite):** YRewrite-Domainauswahl verwendet die zentrale Variantenauflösung für UTF-8/Punycode und vermeidet dadurch inkonsistente Duplikate.
- **UX (Backend):** Domain-Hinweistext aktualisiert: Umlaut-Domains koennen direkt eingegeben werden; interne Punycode-Umwandlung wird transparent kommuniziert.
- **Fix (Mehrsprachigkeit/Sync):** Sprachdatensätze werden beim Anlegen/Sync idempotent ergänzt (fehlende Sprachen), ohne bestehende Sprachzeilen erneut zu duplizieren.
- **Fix (Mehrsprachigkeit/Datensatz-Zuordnung):** Sprachübergreifende Zuordnung und Updates erfolgen konsistent über `uid` (Fallback `id`), damit kollidierende Import-IDs keine falschen Sprachdatensätze überschreiben.
- **Fix (Backend-Sprachwechsel Dienste):** Sprach-Switcher auf der Dienste-Editseite löst die Ziel-`pid` pro `uid + clang_id` auf, sodass Bearbeitungen in Nicht-Startsprachen nicht mehr auf dem falschen Datensatz landen.
- **Fix (Import/JSON):** Import ignoriert externe Datensatz-IDs für Dienste/Gruppen/Texte und leitet interne IDs stabil über `uid` ab; bei fehlendem Treffer wird robust eine neue ID vergeben.
- **Fix (Import/JSON-Dedupe):** In einem Import-Payload werden doppelte Einträge pro `clang_id + uid` verworfen, um Dubletten durch fehlerhafte Setup-Dateien zu verhindern.
- **Fix (Setup-Daten):** Korrigierte doppelte Dienst-ID im Standard-Setup (`matomo-self-hosted`/`google-analytics-4`), um inkonsistente Zuordnung nach frischem Import zu vermeiden.
- **UX (Mehrsprachigkeit):** Sprach-Tabs zeigen Status-Badges mit Symbol/Farbe (Primär, Primärsprache, Teilweise, Übersetzt) zur schnelleren Orientierung.
- **Feature (Config):** Neue Sprach-Sync-Aktion im Backend: fehlende Einträge aus Quellsprache in ausgewählte Zielsprachen und Bereiche (Gruppen, Dienste, Texte) ergänzen, ohne bestehende Übersetzungen zu überschreiben.
- **Feature (Texte):** Manuelles Anlegen neuer Text-Keys wieder möglich (Add-Button + UID-Feld im Add-Modus).

## Version 5.6.9 - 02.07.2026

- **Fix (IDN/Umlaut-Domains):** Domain-Eingaben wie `müller.de` werden nun durchgängig akzeptiert und intern robust gegen UTF-8-/Punycode-Varianten aufgelöst.
- **Fix (Frontend/Auto-Inject/Debug):** Domain-Matching nutzt jetzt Variantenauflösung, sodass Konfigurationen auch dann greifen, wenn Request-Host und gespeicherte Domain in unterschiedlicher Schreibweise (Umlaut vs. `xn--...`) vorliegen.
- **UX (Backend):** Domain-Hinweise in der Verwaltung präzisiert; Umlaut-Domains können direkt in der korrekten Schreibweise eingegeben werden.

## Version 5.6.8 - 02.07.2026
- **Fix Import einer json Settings Datei funktioniert jetzt

## Version 5.6.7 - 15.06.2026

- **Fix (Mehrsprachigkeit/Reinstall):** Beim Deinstallieren werden jetzt alle Addon-Konfigurationswerte entfernt. Dadurch wird nach Neuinstallation die Initialisierung für bestehende Nicht-Startsprachen wieder korrekt ausgeführt und Gruppen/Dienste sind vollständig vorhanden.

## Version 5.6.6 - 30.05.2026

- **Fix (oEmbed):** Robustes Domain-Fallback in `OEmbedParser`, damit auch in Proxy-/CLI-Kontexten ohne `HTTP_HOST` keine Type-Fehler auftreten.
- **Fix (Rexstan):** Null-sichere Rückgabe in `parse()` ergänzt (`preg_replace_callback`-Fallback), Signaturen/Guards bereinigt und auf striktere Analyse ausgerichtet.
- **Kompatibilität (Addon-übergreifend):** Optionale Vidstack-Integration defensiv entkoppelt (`class_exists`/`method_exists`), damit fehlende oder inkompatible Vidstack-Klassen keine Folgefehler erzeugen.

## Version 5.6.3 - 08.04.2026

- **Fix (Frontend):** Verbesserte Consent Debug-Infos (klarerer Status, bevor der Nutzer eingewilligt hat, Erklärung teilweise abgelehnter Dienste).
- **A11y:** Debug-Panel-Elemente mit `sa11y-ignore` versehen, damit Accessibility-Werkzeuge diese Entwickler-UI ignorieren.

## Version 5.6.2 - ?
- Update auf 5.6.0 bis 5.6.2 (Bugfixes)

## Version 5.6.0-beta4 - 19.03.2026

> ⚠️ **Beta-Release:** Bitte weiterhin in realen Setups testen und Feedback geben.

- **Fix (Mehrsprachigkeit):** In den Frontend-Fragmenten (`box_bootstrap5.php`, `box_uikit3.php`, `box_tailwind.php`) wurde `rex_i18n::msg('consent_manager_cookiegroup_required')` durch `$cookiegroup['description']` ersetzt. Der Hinweis-Text bei pflichtigen Cookie-Gruppen wird nun korrekt aus der Datenbank pro Sprache geladen statt immer in der Backend-Sprache ausgegeben.

## Version 5.6.0-beta3 - 06.03.2026

> ⚠️ **Beta-Release:** Bitte weiterhin in realen Setups testen und Feedback geben.

- **Docs:** Dokumentation in einen zentralen `docs/`-Ordner überführt und thematisch in Einzeldokumente aufgeteilt.
- **Docs:** README auf allgemeine Produktinfos reduziert; technische Details in dedizierte Doku-Seiten ausgelagert.
- **Docs:** Neues Schritt-für-Schritt-Tutorial ergänzt (`docs/tutorial_so_gehts.md`).
- **Docs:** Setup-Doku um ausführliche Wizard-Beschreibung inkl. Felder/Flows erweitert (`docs/installation_und_grundeinrichtung.md`).
- **Docs:** Domain-Zuordnung für Gruppen explizit dokumentiert (`docs/dienste_und_gruppen.md`).
- **Docs:** CKE5 oEmbed-Lösung ausführlich beschrieben (Aktivierung, Voraussetzungen, Ablauf, Troubleshooting) (`docs/erweiterte_konfiguration.md`).
- **Docs/API:** PHP-API-Dokumentation erweitert (u. a. `Frontend`, `Utility`, `ConsentManager`) (`docs/api.md`).
- **Backend Help:** Hilfe-Navigation auf neue Docs-Struktur umgestellt und logisch sortiert (u. a. Setup, Dienste & Gruppen, Dev Kurzhilfe vor API, Tutorial).
- **Backend Help:** Link-Rewrite robuster gemacht (`.md`-Links inkl. Ankern, `docs/...`-Pfade, Top-Anchor-Verhalten, `amp;func`-Fallback).
- **Backend Help:** Lizenz- und Credits-Seite in die Hilfe integriert.
- **Fix (Issue #475):** Cookie-Definitions-Beschreibungen (`$def['description']`) werden in den Framework-Fragmenten wieder ausgegeben (`box_bootstrap5.php`, `box_bulma.php`, `box_uikit3.php`).

## Version 5.6.0-beta2 - 05.03.2026

> ⚠️ **Beta-Release:** Weiterhin Beta-Status. Bitte in realen Setups testen und Rückmeldung geben.

- **Refactor (Core-nah):** Anzeige-only UID-Felder in den Formularen auf native REDAXO-ReadOnly-Felder (`addReadOnlyField`) umgestellt.
- **Refactor (Issue #423):** `RexFormSupport` erzeugt Fake-Felder nicht mehr per manuellem HTML-String-Bau, sondern rendert über Fragmente.
- **Feature (Intern):** Neues Fragment für die read-only Checkbox-Ausgabe ergänzt (`fragments/ConsentManager/fake_checkbox.php`).
- **Cleanup:** Codepfade für Fake-Textausgaben vereinfacht und näher an REDAXO-Core-Konventionen ausgerichtet.
- **Docs/Cleanup (Issue #468):** Fragment-Header im AddOn vereinheitlicht und erwartete Fragment-Schnittstellen/Variablen dokumentiert.
- **Cleanup (Issue #470):** Inline-JS aus `pages/config.php` und `pages/help.php` in externe Assets ausgelagert.
- **Fix:** Backend-JS wird zentral im Boot-Prozess eingebunden, statt seitenlokal verteilt.
- **Fix:** Initialisierung im Backend auf `rex:ready` vereinheitlicht; PJAX-spezifische Zusatzpfade entfernt.
- **Fix:** Consent-Logging-Request auf same-origin umgestellt (`window.location` statt `fe_controller`), um `TypeError: Load failed` bei Host-/Protokoll-Mismatch zu vermeiden.
- **Feature (JS API):** Neues Event `consent_manager-ready` eingeführt, damit eigene Skripte zuverlässig auf die Initialisierung reagieren können.
- **Docs:** Neue Entwickler-Kurzhilfe `DEV_QUICKSTART.md` mit Einbindungsvarianten sowie Consent-Abfragen per PHP/JavaScript ergänzt und in die Hilfe-Navigation integriert.

## Version 5.6.0-beta1 - 05.03.2026

> ⚠️ **Beta-Release:** Bitte noch nicht als finalen Stand für produktive Installationen einplanen. Wir freuen uns über Tests und Rückmeldungen aus realen Setups.

- **Feature (Beta):** Theme-Handling überarbeitet: Theme-CSS wird jetzt aus einem dedizierten AddOn-Ordner `themes/` geladen/kompiliert statt über public Asset-Mirroring.
- **Feature (Beta):** Kompilierte Theme-Dateien werden aus `assets/` nach `themes/` verlagert; `assets/` bleibt auf Laufzeit-/Runtime-Dateien fokussiert.
- **Fix (Beta):** Public-Assets werden bereinigt, sodass Theme-Dateien nicht mehr unnötig öffentlich gespiegelt werden.
- **Fix (Beta):** Robustere Fallback-Logik für Cache-Busting (`filemtime`) ohne Warnungen, wenn eine Datei im public Mirror nicht vorhanden ist.
- **Hinweis:** Umsetzung auf Wunsch von **Thomas Blum**.

👉 **Feedback erwünscht:** Bitte testet insbesondere Multi-Domain-Setups, globale vs. domain-spezifische Theme-Auswahl, Custom-Themes aus dem `project`-Addon und den Install/Update-Pfad. Rückmeldungen/Edge-Cases bitte direkt als Issue melden.

## Version 5.5.4 - 05.03.2026

- **Docs:** README ergänzt: Der Google Consent Mode v2 Helper wird nur im **Manual-Modus** benötigt; im **Auto-Modus** sind Consent-Updates in der Regel automatisch.
- **UX:** Hinweis im Google Consent Mode v2 Helper klarer hervorgehoben (rahmenbasiert statt Alert-Box).

## Version 5.5.3 - 02.03.2026

- **Feature:** Auto-Blocking-Assistent unterstützt jetzt mehrere Elemente gleichzeitig (z.B. mehrere `<script>`-Tags + `<iframe>` bei Widgets wie TrustYou)
- **Enhancement:** Verbessertes Multi-Element-Blocking für komplexe Widget-Integrationen

## Version 5.5.1 - 17.02.2026
small style fixes

## Version 5.5.0 - 17.02.2026

- **Feature:** Inline-Consent kann nun optional auf "Session-Scope" beschränkt werden. Zustimmungen gelten dann nur, solange der Browser-Tab offen ist (via `sessionStorage`). Konfigurierbar unter Einstellungen.
- **Fix:** Reload-Loop behoben: Das Öffnen der Details aus einem Inline-Element führte unter Umständen zu einem sofortigen Neuladen der Seite.
- **Fix:** iOS Safari Touch-Event Handling verbessert: Button musste unter Umständen doppelt getippt werden; nun reagiert er sofort.
- **Security:** CSRF/XSS-Schutz: Fehlende CSP-Nonce für Inline-Styles und Scripte ergänzt (`theme_editor.php` und `box_cssjs.php`).
- Theming wird deaktiviert wenn eigenes CSS oder Framework gewählt wurde. 

## Version 5.3.4 - 29.01.2026

- **Fix:** JSON Parsing Fehler im Frontend behoben (`double-escaping` von HTML-Attributen entfernt), was zu Fehlern beim Laden der Cookie-Gruppen führte (`safeJSONParse failed`).

- **Fix:** Fehler beim Laden von Framework-Templates behoben (`Call to undefined method rex_fragment::subparse()`).
- **Security:** XSS-Schwachstelle in `consent_manager_outputjs` behoben (Input-Sanitizing für `cid` und `v` Parameter).
- **Security:** Schutz vor Host-Header Injection im Frontend-Output.
- **Fix:** JavaScript Syntax-Fehler durch verbessertes Template-Escaping behoben (`json_encode` statt string replace).

## Version 5.3.0 - 28.01.2026

**🚀 Release-Highlights:**  
Setup-Wizard für Erstkonfiguration, Domain-spezifische Themes mit Live-Preview, moderne Theme-Vorschau mit 32 Varianten, Google Consent Mode v2 Optimierungen, vollständiges Security-Audit mit CSP-Nonce-Schutz, Multi-Language-Verbesserungen mit editierbaren Script-Feldern, automatische Frontend-Einbindung per Domain-Option mit Template-Positivliste, erweiterte Debug-Tools mit Cookie-Analyse, Performance-Optimierungen, und neue Editorial-Seite für Redakteure mit Snippet-Manager und Auto-Blocking-Assistent, Framework mode: Wähle dein Framework und schon passt es zu Deinem Design.

---

### 🚀 Framework-First Integration (NEU)

Vollständige Unterstützung für Frontend-Frameworks ohne Custom CSS:
- **CSS Framework Modus**: Native Unterstützung für **UIkit 3**, **Bootstrap 5**, **Tailwind CSS** und **Bulma**.
- **Pure Utility Strategy**: Fragmente nutzen native Framework-Klassen (z.B. `.rounded-4`, `.uk-modal`, `.flex`) anstatt eigene Stile zu injizieren.
- **Framework-Einstellungen**: Schatten (none, small, large) und Rundungen (eckig, abgerundet) werden direkt auf Framework-Klassen gemappt.
- **Dynamische Sidebar**: In der Domain-Verwaltung wird die Theme-Auswahl automatisch maskiert, wenn ein Framework-Modus aktiv ist.
- **Setup-Wizard Integration**: Auswahl des Frameworks bereits bei der Ersteinrichtung möglich.
- **Backdrop-Steuerung**: Native Modal-Overlays der Frameworks werden genutzt und können in den Einstellungen konfiguriert werden.

### 📝 Editorial-Seite für Redakteure (NEU)

Neue dedizierte Seite für Redakteure ohne Admin-Rechte:
- **Moderne Card-basierte UI** mit Bootstrap 3 Farben und REDAXO-Design
- **Code-Snippet-Manager**: Speichern, Laden und Verwalten von häufig genutzten Consent-Codes im Browser LocalStorage
- **Auto-Blocking-Assistent**: Interaktives Modal zum automatischen Hinzufügen von data-consent-Attributen zu externem Code (YouTube, Maps, Calendly, etc.)
- **Service-Dropdown**: Auswahl aus bereits konfigurierten Services + Custom-Option für neue Services
- **Metadata-Felder**: Provider, Datenschutz-URL, Titel und Custom-Text für Platzhalter
- **Copy-to-Clipboard**: Ein-Klick-Kopieren des generierten Codes
- **Snippet-Verwaltung**: Benennung, Metadaten und Löschfunktion für gespeicherte Snippets
- **Akkordeon-Bereiche**: "So funktioniert's", "Service nicht in Liste?", "Datenschutzerklärung nicht vergessen!"
- **Issue-Tracker-Integration**: Falls installiert, direkte Links zum Melden fehlender Services
- **Admin-Info-Panel**: Admins können wichtige Hinweise für Redakteure hinterlegen (HTML-Support)
- **CKE5-Integration-Anleitung**: Schritt-für-Schritt-Anleitung für die Nutzung im Editor
- **Responsive Layout**: 2/3 Snippets, 1/3 Service/Datenschutz auf Desktop
- **Dark Theme Support**: Vollständige Unterstützung für REDAXO Dark Theme und prefers-color-scheme
- **Berechtigung**: `consent_manager[editorial]` für Zugriff ohne Admin-Rechte
- **Benutzerführung**: Klare Hinweise zu richtiger vs. falscher Verwendung (Content vs. Head/Footer)

### 🔧 Inline-Consent & Auto-Blocking (NEU)

Erweiterte Funktionen für manuelle Content-Integration:
- **data-consent-text Attribut**: Individueller Platzhalter-Text pro Element (z.B. "Wir wollen was buchen")
- **Custom Privacy Notice**: Wird in Fragment `inline_placeholder.php` als `$options['privacy_notice']` übergeben
- **Script-Ausführung-Fix**: Recreate-Strategie für <script>-Tags nach Consent (Browser Security Workaround)
- **data-consent-* Attribute-Entfernung**: Verhindert Re-Blocking durch OUTPUT_FILTER nach Consent
- **Regex-basiertes Scanning**: `scanAndReplaceConsentElements()` findet automatisch blockierte Elemente
- **UIKit-Theme-Kompatibilität**: Transparent Backgrounds, currentColor, inherit für .uk-light/.uk-dark Support
- **Backdrop-Filter**: Moderner Glaseffekt für Platzhalter
- **Console Debugging**: Detaillierte Logs für Script-Ausführung und Consent-Events
- **Rexstan-konform**: Alle Checks bestanden, strikte Boolean-Vergleiche, Long Ternary

### 🎨 Domain-spezifische Themes (NEU)

Jede Domain kann nun ein eigenes Theme verwenden:
- **2-Spalten-Layout** im Domain-Formular mit dedizierter Theme-Sidebar
- **Live-Preview mit Echtzeit-Aktualisierung**: Theme-Vorschau aktualisiert sich sofort beim Wechsel des Themes im Dropdown
- **Dynamisch skalierte iframe-Vorschau** passt sich automatisch an die Sidebar-Breite an
- Theme-Auswahl in der Sidebar mit allen verfügbaren Addon- und Project-Themes
- Support für Theme-Editor-Themes (Project-Addon) mit Stern-Markierung
- Frontend lädt Themes mit Priorität: Domain-Theme → Globales Theme → Standard-CSS
- Neue `theme`-Spalte in der `consent_manager_domain` Tabelle
- Themes werden im Cache gespeichert für optimale Performance
- Responsive Design: Sidebar wandert auf mobilen Geräten unter das Formular
- Sidebar-Widget mit subtilen Schatten und Rahmen, funktioniert in Dark- und Light-Themes

### 🎭 Moderne Theme-Preview (NEU)

Komplett neu gestaltete Preview-Seite ohne Hintergrundbilder:
- **32 verschiedene Vorschau-Varianten**: Zufällige Kombination aus 8 Pastellfarben (Pink, Blau, Grün, Lavendel, Pfirsich, Gelb, Türkis, Violett) und 4 Layouts (Default, Centered, Sidebar, Split)
- **Professionelle SVG-Icons** statt Emojis für alle Navigationselemente
- **Echte Website-Integration**: Cookie-Box, Hell/Dunkel-Toggle und Schließen-Button als Teil der Navigation
- **Farblich abgestimmte Hintergründe** für harmonisches Gesamtbild
- **Verbesserte Thumbnail-Darstellung**: Overlay verhindert versehentliches Scrollen in der Vorschau
- Cookie-Box öffnet automatisch beim Laden der Preview
- Dynamisches iframe-Management im Modal für stabiles Schließverhalten

### ️ Security & XSS-Schutz

Vollständiges Security Audit durchgeführt und alle Inline-Scripts abgesichert:
- **CSP-Nonce-Schutz** für alle Inline-`<script>`-Tags im Backend (config.php, theme.php, theme_preview.php, domain.php, log.php)
- Alle Inline-Scripts verwenden `rex_response::getNonce()`
- Konsistente Verwendung von `rex_escape()` und `htmlspecialchars()` für sichere Ausgabe
- Keine direkte `$_GET`/`$_POST` Verwendung (ausschließlich `rex_request::`)
- CSRF-Token-Schutz für alle Formular-Aktionen

### 🔍 Debug-Widget Verbesserungen

Umfangreiche Erweiterungen des Debug-Widgets für bessere Fehlerdiagnose:
- **Cookie-Attribut-Details**: Anzeige von Größe (Bytes), Alter (Tage/Stunden), SameSite, Secure, Path und Domain
- **Cookie-Größe-Warning**: Automatische Warnung bei Cookies > 4KB (Browser-Limit) mit farblichen Hinweisen
- **Consent-Alter-Tracking**: Zeigt Alter des Consents an, warnt bei > 365 Tagen (DSGVO-Empfehlung)
- **Duplicate-Script-Detection**: Erkennt doppelt geladene externe Scripts (GA, GTM, Facebook Pixel, Matomo) mit GTM-Hinweis
- **Konfigurierter Cookie-Namen-Check**: Debug-Widget verwendet nun den im Backend konfigurierten Cookie-Namen statt hart kodiertem 'consentmanager'
- **Verbesserte Probleme-Erkennung**: Alle Checks verwenden zentrale Variablen-Deklaration zur Vermeidung von Code-Duplizierung

### 🛡️ Google Consent Mode v2 Optimierungen

Runtime-basierte Implementierung statt localStorage:
- **Runtime-Daten**: Google Consent Mode arbeitet nun komplett mit JavaScript Runtime-Daten (`currentConsentSettings`) statt localStorage
- **Neue API**: `window.GoogleConsentModeV2.getCurrentSettings()` für Zugriff auf aktuelle Consent-Flags
- **Debug-Widget-Integration**: Prüft auf `window.GoogleConsentModeV2` und `window.currentConsentSettings` statt localStorage
- **Automatische Updates**: `window.currentConsentSettings` wird bei jeder Consent-Änderung aktualisiert
- **Verbesserte Fehlermeldungen**: Warnung "Runtime-Daten fehlen" statt "localStorage fehlt"

### 🚫 Duplikat-Prävention

Automatische Verhinderung von doppelt geladenen Scripts:
- **Smart Script Loading**: Externe Scripts werden vor dem Laden auf Duplikate geprüft
- **DOM-Query-Check**: `document.querySelector('script[src="..."]')` verhindert mehrfaches Laden derselben URL
- **Console-Warnings**: Bei Duplikaten wird gewarnt: "Script bereits geladen - Duplikat verhindert"
- **GTM-Kompatibilität**: Verhindert Konflikte wenn Google Tag Manager bereits GA/Facebook Pixel geladen hat
- **Performance-Optimierung**: Reduziert unnötige HTTP-Requests und verhindert doppeltes Tracking

### 🌍 Multi-Language-Verbesserungen

Script-Felder nun in allen Sprachen editierbar mit automatischem Fallback:
- **Editierbare Script-Felder**: Script-Felder sind nun in allen Sprachen bearbeitbar (nicht mehr nur Start-Sprache)
- **Automatischer Fallback**: Leere Script-Felder in Nicht-Start-Sprachen fallen automatisch auf die Start-Sprache zurück
- **Sprachspezifische Tracking-IDs**: Ermöglicht unterschiedliche Google Analytics Property-IDs oder Facebook Pixel-IDs pro Sprache
- **Sprach-Switcher im Backend**: Direkter Wechsel zwischen Sprachen eines Services ohne erneute Suche
- **Use Case**: Perfekt für Multi-Language-Websites mit regionalisierten Analytics-Properties (z.B. DE: G-63VK6WGL5D, NL: G-0FT96PN7YQ)

### 🐛 Bugfixes

- **Rexstan-Konformität**: Type-Check in `GoogleConsentMode::getDomainConfig()` für strikte Typ-Prüfung (0 Rexstan-Fehler)
- **JavaScript-Syntax**: Behoben doppelte Deklaration von `cookieName` in `consent_debug.js`

### ⚡ Performance-Optimierungen

JavaScript-Dateien umfassend optimiert für bessere Performance:
- **Event-Listener optimiert**: Cookie-Link-Handler verwendet jetzt Event-Delegation statt mehrfacher `querySelectorAll`
- **Automatisches Link-Handling**: Links mit `data-consent-action="settings"` (empfohlen) oder `data-consent-action="settings,reload"` (mit Auto-Reload) öffnen automatisch Cookie-Box
- **dontshow Flag**: `data-consent-action="settings,dontshow"` verhindert automatisches Öffnen der Box beim ersten Besuch, Link funktioniert weiterhin per Klick
- **Legacy-Support**: Bestehende Klassen `.consent_manager-show-box` und `.consent_manager-show-box-reload` funktionieren weiterhin
- **DOM-Query-Caching**: Wiederholte `getElementById`/`querySelector`-Aufrufe durch Variablen-Caching ersetzt
- **Set statt indexOf**: `consents.indexOf()` durch `Set.has()` ersetzt für O(1) statt O(n) Lookup-Performance
- **Optimierte Schleifen**: `forEach` mit `every` kombiniert für frühen Abbruch bei negativen Checks
- **Reduziertes Debug-Logging**: Debug-Ausgaben nur noch bei aktiviertem Debug-Modus
- **Script-Duplikat-Check verbessert**: Externes Script-Set wird einmalig erstellt statt pro Script-Check
- **Event-Namespace für Preview**: Keydown-Listener für Theme-Preview nutzt Namespace `.consentPreview` für sauberes Cleanup
- **jQuery-Optimierungen im Backend**: DOM-Elemente gecacht, `one()` statt `on()`/`off()` für einmalige Events
- **Cookie-Parse-Optimierung**: Cookie-Wert wird einmalig geparst und wiederverwendet

### 🚀 Automatische Frontend-Einbindung (NEU)

Neues Feature für einfachere Integration ohne Template-Anpassung:
- **Auto-Inject Option**: Pro Domain aktivierbare automatische Einbindung im Frontend
- **Template-Positivliste**: Multi-Select zur Auswahl aktiver Templates für gezielte Einbindung
  - Leer lassen = Consent Manager wird in allen Templates eingebunden (Standardverhalten)
  - Templates auswählen = nur in ausgewählten Templates wird eingebunden
  - Live-Search, Select All/Deselect All, Count-Display
  - Sinnvoll für Websites mit API-Endpoints, AJAX-Templates, Print-Versionen, RSS-Feeds
  - Neue Datenbankspalte: `auto_inject_include_templates` (TEXT, kommagetrennte Template-IDs)
- **OUTPUT_FILTER Integration**: Consent Manager wird automatisch vor `</head>` eingefügt
- **Keine Template-Änderung nötig**: Aktivierung per Checkbox in der Domain-Konfiguration
- **Intelligente Erkennung**: Nur bei HTML-Seiten mit `</head>` Tag aktiv
- **Kompatibel mit manueller Einbindung**: Kann parallel zu bestehenden Integrationen genutzt werden
- **Backend-UI**: Neue Spalte "Auto-Inject" in der Domain-Übersicht
- **Neue Datenbank-Spalten**: 
  - `auto_inject` - Aktivierung der automatischen Einbindung (tinyint)
  - `auto_inject_reload_on_consent` - Seite bei Consent-Änderung neu laden (tinyint)
  - `auto_inject_delay` - Verzögerung bis zur Anzeige in Sekunden (int)
  - `auto_inject_focus` - Fokus auf Consent-Box setzen (Barrierefreiheit) (tinyint)
  - `auto_inject_include_templates` - Template-IDs für Positivliste (text)

### 📝 Dokumentation (NEU)

- **README kompakter**: Emojis aus Überschriften entfernt (außer deprecated-Warnung)
- **Cookie-Liste**: Nur noch PHP-Integration dokumentiert (`Frontend::getCookieList()`)
- **Footer-Link**: Dokumentation vereinfacht für data-attribute-basiertes Auto-Handling
- **Cookie-Einstellungen-Link**: `data-consent-action="settings"` (empfohlen) für automatisches Öffnen der Cookie-Box ohne onclick
- **Mit Auto-Reload**: `data-consent-action="settings,reload"` lädt Seite nach Consent-Änderung neu
- **dontshow Flag**: `data-consent-action="settings,dontshow"` verhindert Auto-Display beim ersten Besuch, Link funktioniert per Klick
- **Legacy-Support**: Bestehende Klassen `.consent_manager-show-box` und `.consent_manager-show-box-reload` weiterhin dokumentiert
  - Leer lassen = Consent Manager wird in allen Templates eingebunden (Standardverhalten)
  - Templates auswählen = nur in ausgewählten Templates wird eingebunden
  - Live-Search, Select All/Deselect All, Count-Display
  - Sinnvoll für Websites mit API-Endpoints, AJAX-Templates, Print-Versionen, RSS-Feeds
  - Neue Datenbankspalte: `auto_inject_include_templates` (TEXT, kommagetrennte Template-IDs)
- **OUTPUT_FILTER Integration**: Consent Manager wird automatisch vor `</head>` eingefügt
- **Keine Template-Änderung nötig**: Aktivierung per Checkbox in der Domain-Konfiguration
- **Intelligente Erkennung**: Nur bei HTML-Seiten mit `</head>` Tag aktiv
- **Kompatibel mit manueller Einbindung**: Kann parallel zu bestehenden Integrationen genutzt werden
- **Backend-UI**: Neue Spalte "🚀 Auto-Inject" in der Domain-Übersicht
- **Neue Datenbank-Spalten**: 
  - `auto_inject` - Aktivierung der automatischen Einbindung (tinyint)
  - `auto_inject_reload_on_consent` - Seite bei Consent-Änderung neu laden (tinyint)
  - `auto_inject_delay` - Verzögerung bis zur Anzeige in Sekunden (int)
  - `auto_inject_focus` - Fokus auf Consent-Box setzen (Barrierefreiheit) (tinyint)
  - `auto_inject_include_templates` - Template-IDs für Positivliste (text)

#### Auto-Inject Konfigurationsoptionen (NEU)

**🔄 Reload bei Consent-Änderung**
- Automatisches Neuladen der Seite nach Consent-Speicherung
- Optimale Integration von Drittanbieter-Scripts die Reload benötigen
- Default: Deaktiviert

**⏱️ Verzögerte Anzeige**
- Optional: Verzögerung in Sekunden bis zur Consent-Box-Anzeige
- Verbessert First-Paint Performance
- Nützlich für bessere User Experience
- Default: 0 (sofortige Anzeige)

**♿ Fokus-Management**
- Automatischer Fokus auf Consent-Box (WCAG 2.1 konform)
- Verbessert Barrierefreiheit und Keyboard-Navigation
- Screen-Reader-freundlich
- Default: Aktiviert

**✨ Manuelle Integration unterstützt**
- Optionen auch bei Template-Integration nutzbar
- `window.consentManagerOptions` Object vor Frontend-JS setzen
- Überschreibt Auto-Inject-Einstellungen
- Vollständige Kontrolle über Verhalten

---

## Version 5.2.0 - 19.01.2026

### 🚀 Features

* **Neue Public API**: Einführung der Klasse `FriendsOfRedaxo\ConsentManager\ConsentManager` für den einfachen Zugriff auf gecachte Daten (Cookies, Gruppen, Texte, Domains)
* **Performance**: Interne Klassen (`Frontend`, `InlineConsent`, `GoogleConsentMode`) nutzen nun den Cache statt direkter SQL-Abfragen
* **Code-Qualität**: Refactoring der `InlineConsent` Klasse zur Vermeidung von Code-Duplizierung bei der Video-ID-Erkennung
* **Statistik**: Neue Auswertung der Consent-Logs im Backend (Tägliche Consents, Top-Services)
* **Privacy**: Dynamische Cookie-Laufzeit - Bei minimaler Zustimmung (nur notwendige Cookies) wird die Laufzeit auf 14 Tage begrenzt (Privacy by Design). Die Cookie-Beschreibung wird im Setup und Update automatisch angepasst ("14 Tage / 1 Jahr").
* **API Dokumentation**: Neue Dokumentation der öffentlichen API in der README.md

### 🛡️ Security

* **CSP**: Nonce-Schutz für Inline-Skripte im Backend-Log hinzugefügt

### 🐛 Bugfixes

* **Button-Layout responsive optimiert**: Buttons passen sich jetzt der Textlänge an und nutzen auf Desktop `flex: 1` für gleichmäßige Verteilung
* **Localization**: Fehlende Übersetzungen im Statistik-Modul ergänzt

---

## Version 5.1.3 - 18.12.2025

### 🐛 Bugfixes

* **Theme-Editor Button-Hintergrundfarbe**: Button-Hintergrundfarbe wird jetzt korrekt aus dem Theme-Editor übernommen (Fix: SCSS-Variable-Interpolation korrigiert)

---

## Version 5.1.2 - 17.12.2025

### 🎨 Theme-Editor Erweiterungen

* **Neue Design-Themes**: 5 neue Themes hinzugefügt (Autor: @skerbis):
  - **Light Glass v2**: iOS 26 Liquid Glass Design mit Prisma-Rahmen-Animation
  - **Dark Glass v2**: iOS 26 Liquid Glass Design in Dunkel mit Border-Glow
  - **Sand**: Neumorphismus-Style mit Inset-Buttons bei Hover
  - **Sand Dark**: Dunkle Variante des Sand-Themes
  - **Pill**: Kompaktes Bottom-Pill-Banner mit Slide-up Animation
* **Standard-Themes modernisiert**: Outline-Buttons, 5px Abrundung, prefers-contrast Support
* **Neue Theme-Basis-Varianten**: 5 neue Accessibility-Themes hinzugefügt:
  - **Banner Top**: Volle Breite, fixiert am oberen Bildschirmrand
  - **Banner Bottom**: Volle Breite, fixiert am unteren Bildschirmrand (dunkles Theme)
  - **Minimal**: Kompakte Ecke unten rechts, wenig aufdringlich
  - **Minimal Dark**: Kompakte Ecke in Anthrazit mit Outline-Buttons
  - **Fluid**: Responsive mit Glaseffekt (backdrop-filter), fluid Typography mit clamp()
  - **Fluid Dark**: Fluid-Theme in Anthrazit mit Glaseffekt
* **Glaseffekt-Transparenz**: Neue Opacity-Slider für Hintergrund und Details-Bereich beim Fluid-Theme
* **Barrierefreiheits-Warnung**: Hinweis beim Fluid-Theme über mögliche Einschränkungen bei Glaseffekten
* **`prefers-reduced-transparency` Support**: Automatischer Fallback auf undurchsichtige Hintergründe für Nutzer die Transparenz reduzieren möchten
* **Schriftgrößen-Einstellungen**: Neue Slider für allgemeine Schriftgröße (12-22px) und Button-Schriftgröße (12-20px)
* **DSGVO-konforme Buttons**: Alle vorinstallierten A11y-Themes zeigen jetzt gleichwertige Buttons ohne Hervorhebung - keine visuelle Bevorzugung von "Alle akzeptieren"

### 🐛 Bugfixes

* **Button-Text Umbruch**: `white-space: nowrap` verhindert mehrzeilige Button-Texte (Barrierefreiheit)
* **Button-Style Outline**: Outline-Button-Stil wird jetzt korrekt angewendet
* **Theme-Übersicht Headline-Überlappung**: Close-Button überdeckt nicht mehr den Titel bei kompakten Themes
* **Theme-Editor Slider-Updates**: Event-Listener reagieren jetzt korrekt auf `rex:ready` für PJAX-Navigation

### 🔒 Sicherheitsfixes

* **XSS-Schutz in Debug-Panel**: Alle Cookie- und LocalStorage-Werte werden jetzt mit `escapeHtml()` escaped, bevor sie im Debug-Panel angezeigt werden
* **URL-Parameter Encoding**: Alle URL-Parameter in der Backend-Suche werden jetzt mit `encodeURIComponent()` escaped
* **SQL Prepared Statements**: Queries in `update.php` auf Prepared Statements umgestellt
* **API Input-Validierung**: Längenbegrenzungen für alle API-Parameter (Domain max 255, Consent-ID max 30, UIDs max 50 Zeichen)

### 🧹 Code-Qualität

* **IE11-Polyfills entfernt**: Obsolete Polyfills für IE11 (classList, DOMParser, NodeList.forEach, etc.) entfernt - IE11 ist seit Juni 2022 End-of-Life
* **GitHub Security Action**: Neue automatisierte Sicherheitsprüfung mit CodeQL und Semgrep
* **Semgrep REDAXO-Regeln**: Custom Security-Regeln für REDAXO-spezifische Patterns (rex_escape, SQL Injection, etc.)

---

## Version 5.1.0 - 10.12.2025

> ⚠️ **DRINGEND - Sicherheitsupdate:** Diese Version enthält wichtige Sicherheitsfixes. Ein Update wird dringend empfohlen. Vielen Dank an die **Deutsche Telekom Security GmbH** für die verantwortungsvolle Meldung der Schwachstellen.

### 🎨 Neuer Theme-Editor

Der Theme-Editor wurde komplett überarbeitet und bietet jetzt umfangreiche Anpassungsmöglichkeiten für barrierefreie Consent-Dialoge:

* **WCAG 2.1 Kontrast-Prüfung**: Live-Badges zeigen Kontrastverhältnisse (AAA/AA/unzureichend)
* **Automatische Textfarben**: Berechnet optimale Text-/Hintergrund-Kombinationen per Klick
* **Details-Bereich anpassbar**: Separate Farben für den aufgeklappten Cookie-Details-Bereich
* **"Details anzeigen" Button**: Farbe, Hover-Farbe und Rahmen individuell einstellbar
* **Button-Styles**: Filled/Outline-Stil, individueller Eckenradius, Rahmenbreite und -farbe
* **Schatten-Effekte**: 5 Schatten-Stile (Kein/Dezent/Mittel/Stark/Schwebend) mit Farbauswahl
* **Live-Vorschauen**: Alle Änderungen sofort sichtbar in Vorschau-Elementen
* **Fragment-Architektur**: Code nach REDAXO-Konventionen refaktoriert (Page + Fragment)

### 🐛 Bugfixes

* **Debug-Widget Cookie-Name**: Das Debug-Widget suchte nach dem alten Cookie-Namen `consent_manager` statt `consentmanager`
* **Debug-Widget Versionsvergleich entfernt**: Die fehlerhafte Versions-Warnung wurde entfernt

### 🔒 Sicherheitsfixes

* **XSS in Theme-Editor (CVE pending)**: Unsichere Ausgabe von Konfigurationswerten im Theme-Editor behoben - alle Werte werden jetzt mit `rex_escape()` escaped
* **XSS in Service-Konfiguration**: Fehlende Escapierung bei der Ausgabe von Cookie/Service-Konfigurationen im Backend behoben

---

## Version 5.0.4 - 09.12.2025

### ♿ Barrierefreiheit / UX

* **Fokus auf Dialog statt Button:** Der initiale Fokus beim Öffnen des Consent-Dialogs liegt jetzt auf dem Dialog-Wrapper statt auf dem ersten Button. Dies verhindert, dass Nutzer unbewusst auf "Alle ablehnen" fokussiert werden und entspricht den WCAG 2.1 Richtlinien für modale Dialoge. Nutzer können weiterhin per Tab zu allen interaktiven Elementen navigieren.

## Version 5.0.3 - 09.12.2025

### 🐛 Bugfix

* **Consent-Log repariert:** Die API-Klasse `ConsentManager` und das Fragment `cookiedb.php` verwendeten noch den alten Cookie-Namen `consent_manager` statt des neuen `consentmanager`. Dadurch wurden Consents nicht mehr in die Datenbank-Tabelle `rex_consent_manager_consent_log` geschrieben und die Consent-Historie wurde nicht angezeigt.

## Version 5.0.2 - 09.12.2025

### 🐛 Bugfixes

* **InlineConsent Platzhalter repariert:** Die Methode `Utility::has_consent()` verwendete noch den alten Cookie-Namen `consent_manager` statt des neuen `consentmanager`. Dadurch funktionierte die serverseitige Consent-Prüfung für Inline-Platzhalter nicht korrekt.
* **Service-spezifische Platzhalter-Texte:** Die Felder `placeholder_text` und `placeholder_image` aus dem Cookie/Service-Eintrag werden jetzt im Inline-Consent-Fragment korrekt verwendet. Priorität: 1. Explizit übergebene Options, 2. Service-Daten aus DB, 3. Globaler Fallback aus Texte-Tabelle.

## Version 5.0.1 - 09.12.2025

### 🐛 Bugfix

* **Installer-Update repariert:** Die Cache-Klasse wird jetzt beim Update explizit geladen, da der Autoloader zu diesem Zeitpunkt noch nicht aktiv ist.

## Version 5.0.0 - 09.12.2025

### 🔒 Breaking Changes

* **Cookie-Name geändert:** Der Consent-Cookie heißt jetzt `consentmanager` statt `consent_manager` (ohne Unterstrich). Dies behebt Kompatibilitätsprobleme nach Updates und erzwingt eine Neubestätigung bei Benutzern, was DSGVO-konform bei größeren Änderungen empfohlen ist.
* **Legacy iwcc-Migration entfernt:** Der Migrations-Code für das alte `iwcc`-Addon wurde entfernt. Wer noch vom uralten `iwcc`-Addon migrieren muss, sollte erst auf Version 4.x updaten.

### 🚀 Neue Features & Verbesserungen

* **Async Fetch API:** Synchroner XMLHttpRequest durch asynchrone Fetch API ersetzt - verbessert Performance und beseitigt Browser-Warnungen
* **CSP-Kompatibilität:** `new Function()` Validierung entfernt für strikte Content Security Policy Kompatibilität
* **Verbesserte Fehlerbehandlung:** Detaillierte CSP/CORS-Fehlermeldungen mit Lösungshinweisen
* **URL Encoding:** Parameter werden jetzt korrekt URL-encoded für bessere Sicherheit
* **Code-Optimierungen:** Redundanter Code entfernt, Performance-Verbesserungen (68 Zeilen weniger)
* **Command log-delete:** aktiviert und verfügbar (in package.yml registriert)
* **Cronjob ThumbnailCleanup:** ab dieser Version aktiviert und verfügbar.

### 🛠️ Technische Änderungen

* **Namespace FriendsOfRedaxo\ConsentManager**

  Für eine Übergangszeit und um die Umstellung eigenen PHP-Codes auf Namespace-Klassen zu erleichtern,
  stehen die alten Klassennamen weiterhin zur Verfügung, tragen jedoch einen deprecated-Vermerk.

  In der Liste der geänderten Funktionen steht `...` als Abkürzung für `FriendsOfRedaxo\ConsentManager`
  * Datei und Klassennamne von `rex_api_consent_manager_inline_log` geändert in `...\Api\InlineLog`.  
    Externer API-Name `consent_manager_inline_log` beibehalten
  * Datei und Klassenname von `rex_api_consent_manager` geändert in `...\Api\ConsentManager`.  
    Externer API-Name `consent_manager` beibehalten
  * Datei und Klassenname von `consent_manager_clang` geändert in `...\CLang`
  * Datei und Klassenname von `consent_manager_inline` geändert in `...\InlineConsent`
  * Datei und Klassenname von `consent_manager_config` geändert in `...\Config`
  * Datei und Klassenname von `consent_manager_cache` geändert in `...\Cache`
  * Datei und Klassenname von `consent_manager_frontend` geändert in `...\Frontend`
  * Datei und Klassenname von `consent_manager_rex_form` geändert in `...\RexFormSupport`
  * Datei und Klassenname von `consent_manager_rex_list` geändert in `...\RexListSupport`
  * Datei und Klassenname von `consent_manager_util` geändert in `...\Utility`
  * Datei und Klassenname von `consent_manager_google_consent_mode` geändert in `...\GoogleConsentMode`
  * Datei und Klassenname von `consent_manager_json_setup` geändert in `...\JsonSetup`
  * Datei und Klassenname von `consent_manager_oembed_parser` geändert in `...\OEmbedParser`
  * Datei und Klassenname von `consent_manager_theme` geändert in `...\Theme`
  * Datei und Klassenname von `consent_manager_thumbnail_cache` geändert in `...\ThumbnailCache`
  * Datei und Klassenname von `rex_consent_manager_thumbnail_mediamanager` geändert in `...\ThumbnailMediaManager`
  * Datei und Klassenname von `rex_consent_manager_command_log_delete` geändert in `...\Command\LogDelete`
  * Datei und Klassenname von `rex_cronjob_log_delete` geändert in `...\Cronjob\LogDelete`.  
    (Unterverzeichnis `lib/Cronjob` für die Cronjob-Klassen eingerichtet)
  * Datei und Klassenname von `rex_cronjob_consent_manager_thumbnail_cleanup` geändert in `...\Cronjob\ThumbnailCleanup`
  * Shorthand-Funktion `doConsent` aus InlineConsent.php in eine eigene Datei doConsent.php verschoben.
* **consent_manager_google_consent_helper:** Datei und Klasse entfernt; nicht mehr in Benutzung 
* **Cronjob LogDelete (ex. rex_cronjob_log_delete):** vorhandene Cronjobs in Tabelle `rex_cronjob`  werden automatisch auf den neuen Namen inkl. Namespace geändert.
* **Namespace-Guide.md:** Hinweise zur Umstellung eigenen Codes auf Namespace-Klassen
* **`lib/deprecated`:** Verzeichnis mit Hilfsklassen (alter Klassenname) für die reibungslose Umstellung auf Namespace-Klassen
* **Globale Variablen:** Direkten Zugriff durch `rex_request::...` ersetzt
* **Fragmente:** Die Fragmente sind in ein Addon-spezifisches Unterverzeichnis `fragments/ConsentManager` verschoben. Alle interen Aufrufe sind angepasst (`$fragment->parse('ConsentManager/fragment.php')). Doku angepasst.

## Code-Refactoring und weiteres Bugfixing 

**PHP-Modernisierung und Verbesserungen:**

* Einführung von strikter Typisierung (int, string, array, bool) für alle Methoden und Eigenschaften
* Erweiterung von PHPStan-Annotationen mit detaillierten Typinformationen
* Verbesserung der InlineConsent-API mit dem Namespace `FriendsOfRedaxo\ConsentManager`
* Alle `doConsent()`-Aufrufe auf `InlineConsent::doConsent()` aktualisiert
* Rückgabewerte in allen Klassen korrekt deklariert
* Fehlerbehandlung mit Typprüfungen verbessert
* REDAXO-Anforderungen auf ^5.15 und PHP ^8.1 aktualisiert
* Cache-Handling mit typensicheren Operationen optimiert
* Nullable Typen in `ThumbnailCache` korrekt behandelt
* Cronjob-Klassen modernisiert mit Rückgabetypen
* PHPStan-Probleme durch bessere Typumwandlung und Validierung behoben
* Dokumentationsbeispiele auf neue Namespaced-API-Aufrufe aktualisiert

**Fehlerbehebungen und Optimierungen:**

* Media Manager Thumbnails repariert
* Rückgabewerte für `getName()` und `getParams()` im MediaManager-Effekt ergänzt
* Kommentare von GitHub Copilot Review umgesetzt
* `ThumbnailCleanup` Cronjob auf altersbasierte Bereinigung umgestellt
* Legacy-Cache-Kompatibilität in `install.php` korrigiert
* String-Vergleiche standardisiert (`$var !== ''`)
* Domain-ID-Typ von String auf Integer korrigiert
* Einheitliche Fehlerprüfmuster implementiert
* Debug-Logs mit Debug-Flag geschützt
* Deprecated-Klassen ignoriert
* #412 behoben
* Kommentierten Code entfernt
* `consent_inline.js` aktualisiert

**Frontend-spezifische Fixes:**

* Null-Safety-Prüfungen für Domain- und Cookie-Daten implementiert
* Array-Typvalidierung in `setDomain()` hinzugefügt
* Sichere Array-Zugriffe, um Warnungen zu vermeiden
* Null-Coalescing für Cookie-Skripte eingefügt
* Fehler bei fehlenden Domains verhindert
* Fehlerbehandlung bei unvollständiger Domain-Konfiguration verbessert

* **Cookie-Migration / Fix:** Vor dem Setzen eines neuen `consentmanager`-Cookies werden jetzt alte oder fehlerhafte `consent_manager*`-Cookies gelöscht. Das verhindert Fälle, in denen das Consent-Dialogfenster wiederholt geöffnet wird (Issue #424). **Hinweis:** Ab Version 5.0 wurde der Cookie-Name von `consent_manager` auf `consentmanager` geändert.


### 🐛 Bug Fixes

* **Doppelte Funktionsdefinition:** `consent_manager_showBox()` war zweimal definiert
* **Cookie-Name Konsistenz:** Alte minifizierte JS-Datei enthielt veralteten Cookie-Namen
* **DOM-Zugriffe optimiert:** `getAttribute('data-uid')` wird jetzt gecached statt mehrfach aufgerufen


### 📁 Neue Dateien

* `lib/deprecated`: Verzeichnis mit Hilfsklassen (alter Klassenname) für die reibungslose Umstellung auf Namespace-Klassen
* `fragments/ConsentManager`: neues Verzeichnis für die Fragmente; Fragmemt-Namen verkürzt (kein `consent_manager_` als Prefix)




## Version 4.5.0 - 14.10.2025

### 🚀 Neue Features

* **Inline Consent System**: Vollständig neues System für bedarfsgerechten Consent einzelner Medien/Services
  * **Domain-spezifischer Inline-Only-Modus**: Pro Domain konfigurierbar - globaler Consent-Banner wird ausgeblendet
  * **Datenschutz-konforme Thumbnails**: YouTube/Vimeo-Thumbnails werden lokal gecacht statt externe Requests
  * **Fragment-basiertes Design**: Vollständig anpassbares Markup über `consent_inline_placeholder.php`
  * **Automatische Platzhalter-Ersetzung**: Nach globaler Consent-Erteilung werden alle Inline-Elemente ohne Reload ersetzt
  * **Multi-Event-Erkennung**: Robustes Event-System mit Cookie-Monitoring und MutationObserver
  * **YouTube & Vimeo Integration**: Spezielle Handler mit automatischer Video-ID-Erkennung und Thumbnail-Caching
  * **Thumbnail-Cache-System**: Lokale Speicherung externer Bilder mit automatischer Bereinigung via Cronjob
  * **Service-spezifische Handler**: YouTube, Vimeo, Google Maps mit individueller Konfiguration
  * **Erweiterte Debugging-Tools**: Umfassende Console-Logs und Debug-Ausgaben für Entwicklung

* **🎨 A11y Theme Editor**: Visueller Editor für barrierefreie Themes
  * **Drag & Drop Interface**: Intuitive Farbauswahl mit Color-Picker und Live-Vorschau
  * **Basis-Theme-Varianten**: Normal und Compact als Ausgangspunkt für eigene Themes
  * **Custom Theme Export**: Automatische Speicherung in `project/consent_manager_themes/`
  * **SCSS-Generierung**: Vollautomatische SCSS-Erstellung mit Accessibility-Features
  * **Live-Kompilierung**: Themes werden automatisch kompiliert und in Theme-Auswahl verfügbar

* **♿ Barrierefreiheit (Issue #326)**: Umfassende Accessibility-Optimierungen
  * **5 neue A11y-Themes**: Accessibility, Blue, Green, Compact, Compact Blue
   * **WCAG 2.1 AA Konformität**: 4.5:1 Kontraste für Text, 3:1 für UI-Komponenten
   * **Erweiterte Tastatursteuerung**: ESC (Dialog schließen), Space (Details toggle), Tab-Navigation
   * **Fokus-Management**: 3px blaue Fokus-Indikatoren, automatischer Fokus auf erste Checkbox
   * **Touch-Targets**: Mindestens 44x44px für alle interaktiven Elemente
   * **Screen Reader Support**: Korrekte ARIA-Attribute (`role="dialog"`, `aria-modal="true"`)
   * **Reduced Motion**: Respektiert `prefers-reduced-motion` und `prefers-contrast: more`
  * **High Contrast Mode**: Spezielle Styles für hohen Kontrast-Modus

### 🔧 Verbesserungen

* **Modernisierte JavaScript-Architektur**: Event-Delegation statt onclick-Attribute
* **Robuste Cookie-Erkennung**: Unterstützung verschiedener Cookie-Formate und URL-Dekodierung
* **Erweiterte Service-Erkennung**: String-basierte Fallback-Erkennung bekannter Services
* **Verbesserte Fehlerbehandlung**: Detaillierte Debug-Ausgaben und Fallback-Mechanismen

### 🐛 Bugfixes

* **Inline-Consent Button-Attribute**: Behebt GitHub Copilot Review-Feedback aus PR #386
  * "Alle erlauben" Button verwendet jetzt `data-service` statt `data-consent-id` für service-weite Consent-Logik
  * Einstellungen-Button verwendet `data-service` statt hardcodiertes `onclick` für bessere Event-Delegation
  * Icon für "Alle erlauben" Button zurück zu `fa-check-circle` für bessere visuelle Konsistenz

### 🛠️ Technische Änderungen

* **Neue Datenbankstruktur**: `inline_only_mode` Spalte in `consent_manager_domain` Tabelle
* **Fragment-System**: Vollständig anpassbare Templates für Inline-Consent-UI
* **Thumbnail-Cache-API**: `consent_manager_thumbnail_cache` Klasse mit SVG-Fallbacks
* **Cronjob-Integration**: Automatische Cache-Bereinigung für Thumbnail-Dateien
* **Theme-Compiler-System**: Automatische SCSS-Kompilierung und Asset-Generierung
* **A11y-Framework**: Basis-Framework für barrierefreie Theme-Entwicklung
* **Project-Addon-Integration**: Eigene Themes in `project/consent_manager_themes/` Ordner

### 📁 Neue Dateien

* `pages/theme_editor.php`: Visueller Theme-Editor für A11y-Themes
* `scss/consent_manager_frontend_a11y*.scss`: 5 neue Accessibility-Themes
* `assets/consent_manager_frontend_a11y.css`: Kompiliertes A11y-CSS
* `lib/consent_manager_thumbnail_cache.php`: Thumbnail-Cache-Management
* `fragments/consent_inline_placeholder.php`: Inline-Consent-Template
* `inline.md`: Vollständige Dokumentation für Inline-Consent-System

## Version 4.4.0 - 24.08.2025

### 🚀 Neue Features

* **Google Consent Mode v2 Integration**: Vollständige Unterstützung für Google Consent Mode v2 mit flexiblem 3-Modi-System
  * **Drei Modi**: Deaktiviert ❌ / Automatisch 🔄 (Auto-Mapping) / Manuell ⚙️
  * **Auto-Mapping**: Services werden automatisch erkannt (google-analytics, facebook-pixel, etc.) und entsprechende gtag('consent', 'update') Aufrufe generiert
  * **Manueller Modus**: Nur gtag('consent', 'default') wird gesetzt - gtag('consent', 'update') muss in Service-Scripts selbst implementiert werden
  * **GDPR-konforme Default-Einstellungen**: Alle Consent-Modi standardmäßig auf 'denied' gesetzt (auch functionality_storage und security_storage)
  * **Domain-spezifische Konfiguration**: Separater Modus pro Domain mit UI-Select-Field
  * **Service-Detection**: Automatische Erkennung von Services über UID-Mappings (12 vorkonfigurierte Services)
  * **Debug-Konsole**: Live-Anzeige des aktiven Google Consent Mode Status mit Modus-Icon
* **Revolutionärer Quickstart-Assistent**: Komplett neuer 7-stufiger Setup-Wizard mit modernem Timeline-Design
  * **Timeline-UI**: Ersetzt "grässliche" Panel-Darstellung durch elegante Timeline-Optik mit Schritt-für-Schritt-Navigation (@lus)
  * **Theme-Kompatibilität**: Vollständige Unterstützung für REDAXO Light- und Dark-Themes mit CSS Custom Properties
  * **Copy-to-Clipboard**: Integrierte clipboard-copy Web Components für Template-Code und Privacy-Links
  * **Externe CSS-Architektur**: `consent_quickstart.css` mit bedingtem Laden nur wo benötigt
  * **Footer-Integration**: Hinweise auf dauerhafte Cookie-Einstellungen-Links im Footer
* **JSON-basiertes Setup-System**: Komplett überarbeitetes Import-/Export-System für Konfigurationsdaten
  * **4.3.0-Kompatibilität**: Alle 23 originalen Text-UIDs aus CSV-Export übernommen
  * **Setup-Varianten**: "Minimal" (essentieller Service) und "Standard" (25 vorkonfigurierte Services)
  * **GDPR-konforme Beschreibungen**: Erweiterte Texte mit Hinweisen auf Widerrufsrecht und externe Dienste
  * **Export-Funktionalität**: Backup bestehender Konfigurationen als JSON
* **Umfassende Debug-Konsole**: Entwickler-Tools zur Überwachung des Consent-Status (nur für eingeloggte Backend-User)
  * **🎯 Google Consent Mode v2 Status**: Live-Anzeige des aktiven Modus (Deaktiviert ❌ / Automatisch 🔄 / Manuell ⚙️)
  * **Google Consent Mode Monitoring**: Live-Anzeige aller Consent-Flags (analytics_storage, ad_storage, etc.)
  * **Service-Status**: Detaillierte Übersicht über erkannte Services und deren Zuordnung
  * **Cookie-Analyse**: Strukturierte Darstellung aller Cookies mit JSON-Parsing
  * **localStorage-Monitoring**: Einblick in gespeicherte Consent-Daten
  * **Echtzeit-Updates**: Status ändert sich live bei Consent-Änderungen
  * **Domain-basierte Aktivierung**: Debug-Script wird über OUTPUT_FILTER direkt in HTML eingefügt (ersetzt URL-Parameter-System)
  * **Backend-User-Berechtigung**: Nur eingeloggte Backend-Benutzer sehen Debug-Panel im Frontend
  * **Menü-Indikator**: <i class="fa fa-bug"></i> Symbol im Backend-Menü bei aktivem Debug-Modus
  * **Visuelle Statusanzeige**: Bug-Icons in Domain-Liste für Debug-Status
* **Cookie Definition Builder**: Intuitive Benutzeroberfläche für Cookie-Verwaltung
  * **Tabellen-Interface**: Drag & Drop mit "Cookie hinzufügen/entfernen" Buttons
  * **YAML-Generator**: Automatische YAML-Generierung im Hintergrund
  * **Syntax-Fehler-Elimination**: Kein manuelles YAML mehr erforderlich

### 🎨 UI/UX Verbesserungen

* **Timeline-Design**: Moderne 7-Schritte-Darstellung mit visuellen Verbindungen und Fortschrittsanzeige
* **REDAXO-Theme-Integration**: 
  * `.rex-theme-dark` und `.rex-theme-light` CSS-Klassen
  * CSS Custom Properties für dynamische Theme-Anpassung
  * `prefers-color-scheme` Media Query Support
* **Copy-Funktionalität**: 
  * Ein-Klick-Kopieren für Template-Code und Privacy-Links
  * Visuelle Success-Tooltips
  * Clipboard-Copy Web Component Integration
* **Responsive Design**: Mobile-optimierte Timeline-Darstellung mit Breakpoints
* **Accessibility**: Verbesserte Screenreader-Unterstützung und Tastaturnavigation

### 🌍 Internationalisierung

* **Vollständige i18n-Implementation**: 
  * **75+ neue Übersetzungsstrings** für alle UI-Komponenten
  * **Quickstart-Modal**: Alle 7 Schritte komplett übersetzt
  * **Config-Seite**: Alle Beschreibungen und Labels
  * **Google Consent Mode**: Labels und Hilfstexte
  * **Service-Beschreibungen**: Standardisierte Übersetzungen
  * **Parameter-Platzhalter**: Dynamische Inhalte mit Parametern
  * **Formelle Ansprache**: Konsistente "Sie"-Form

### 🔧 Technische Verbesserungen

* **Domain-Tabelle erweitert**: `google_consent_mode_enabled` als varchar(20) für drei Modi ('disabled'/'auto'/'manual')
* **Google Consent Mode JavaScript-Integration**: 
  * Konfiguration wird immer exportiert via `window.consentManagerGoogleConsentMode.getDomainConfig()`
  * Debug-Konsole kann Domain-Konfiguration direkt aus PHP laden
  * Korrekte WHERE-Bedingungen: `uid` statt `domain` für Datenbankzugriffe
* **Externe CSS-Dateien**: `consent_quickstart.css` mit bedingtem Laden
* **Erweiterte Nutzerrechte**: 
  * `consent_manager[editor]` für Redakteure mit Vollzugriff
  * `consent_manager[texteditonly]` für eingeschränkten Textzugriff
* **JavaScript-Optimierung**: 
  * Externe Dateien statt Inline-Code
  * Minifizierte Versionen für Performance
  * Auto-Mapping-Logik in separaten Modulen
* **Service-Detection**: Verbesserte UID-basierte Erkennung für Auto-Mapping (12 vorkonfigurierte Service-Mappings)
* **Update-Migration**: Automatische Migration bestehender boolean zu varchar Werte
* **Fragment-Integration**: Google Consent Mode Script wird nur geladen wenn `!== 'disabled'`

### 🐛 Bugfixes

* **Google Consent Mode Datenbankzugriffe**: SQL-Abfragen verwenden jetzt korrekt `WHERE uid =` statt `WHERE domain =`
* **Fragment-Aktivierungsprüfung**: Google Consent Mode wird nur geladen wenn `!== 'disabled'` (nicht mehr `== '1'`)
* **Google Consent Mode Defaults**: Korrigierte JavaScript-Defaults - alle Consent-Modi standardmäßig 'denied' (GDPR-konform)
  * `functionality_storage` und `security_storage` ebenfalls auf 'denied' gesetzt (vorher automatisch 'granted')
* **Debug-Konsole Status-Anzeige**: Zeigt nun korrekt den aktiven Google Consent Mode Modus aus Domain-Konfiguration
* **Domain-Konfiguration Export**: JavaScript-Konfiguration wird immer verfügbar gemacht, auch für deaktivierte Modi  
* **Debug-Modal**: Zeigt nun korrekte Consent-Status auch vor erster Zustimmung
* **Setup-JSON-Kompatibilität**: Alle Text-UIDs entsprechen jetzt exakt der 4.3.0 CSV-Export-Struktur
* **CSS-Loading**: Externes CSS wird nur geladen wenn Quickstart-Modal verwendet wird
* **Theme-Switching**: Dynamische Theme-Updates ohne Seiten-Reload
* **Cookie-Parsing**: Verbesserte JSON-Dekodierung in Debug-Konsole
* **Z-Index-Konflikte**: Timeline-Modal über anderen Elementen positioniert

### ⚠️ Breaking Changes

* **Domain-Tabelle**: `google_consent_mode_enabled` geändert von `tinyint(1)` zu `varchar(20)`
  * Migration: `0` → `'disabled'`, `1` → `'auto'`
  * Neue Option: `'manual'` für manuelles Google Consent Mode
* **JavaScript-APIs**: Google Consent Mode Defaults geändert - alle auf 'denied'
  * `functionality_storage` und `security_storage` nicht mehr automatisch 'granted'
  * Services müssen explizit zugestimmt werden

### 📁 Neue Dateien

* `assets/consent_quickstart.css`: Externe Timeline-Styles mit Theme-Support
* `assets/google_consent_mode_v2.js`: Überarbeitete GMv2-Implementation mit korrekten Defaults
* `setup/minimal_setup.json`: Minimale Konfiguration mit 4.3.0-kompatiblen Text-UIDs
* `setup/default_setup.json`: Standard-Konfiguration mit 25 vorkonfigurierten Services

### 🗑️ Entfernte Features

* Legacy SQL-basierte Setup-Beispiele entfernt zugunsten JSON-System
* Inline-CSS aus Quickstart-Modal in externe Datei ausgelagert

### 📄 Dokumentation

* **README erweitert**: Footer-Integration-Hinweise für dauerhafte Cookie-Einstellungen-Links
* **Setup-Beispiele**: Vollständige Anleitung für JSON-Import/Export
* **Google Consent Mode**: Detaillierte Erklärung der drei Modi (disabled/auto/manual)n
  * Media Query Support für `prefers-color-scheme`
* **Copy-Funktionalität**: 
  * Clipboard-Copy Web Component für Template-Code
  * Ein-Klick-Kopieren für Privacy-Settings-Links
  * Tooltip-Feedback für Nutzer
* **Responsive Design**: Mobile-optimierte Timeline-Darstellung
* **Accessibility**: Verbesserte Screenreader-Unterstützung

### Internationalisierung

* **Vollständige i18n-Implementation**: 
  * 50+ neue Übersetzungsstrings für Quickstart-Modal
  * 25+ neue Strings für Config-Seite
  * Alle hardcodierten deutschen Texte durch i18n-Calls ersetzt
  * Parameter-Platzhalter für dynamische Inhalte
  * Formelle Ansprache statt "Du/Sie" Mix

### Technische Verbesserungen

* **Externe CSS-Dateien**: `consent_quickstart.css` mit bedingtem Laden nur wo benötigt
* **Verbesserte Nutzerrechte**: `rex_perm::register('consent_manager[editor]')` für Redakteure
* **JavaScript-Optimierung**: Externe Dateien statt Inline-Code für bessere Performance
* **Enhanced Service-Detection**: Verbessertes Service-Detection mit Default-Status-Anzeige
* **Cookie-Parsing**: Erweiterte Cookie-Analyse mit URL-Dekodierung und JSON-Formatierung

### Benutzererfahrung

* **Setup-Wizard-Reorder**: Standard-Setup als erste Option für bessere Nutzerführung
* **Visuelles Feedback**: Statusanzeigen und Progress-Indikatoren
* **Intuitive Navigation**: Klare Schrittabfolge mit visuellen Hinweisen

* Domain-Tabelle erweitert um `google_consent_mode_v2` Feld für domainspezifische GMv2-Aktivierung

### Dateien hinzugefügt

* `assets/google_consent_mode_v2.min.js`: Minifizierte Google Consent Mode v2 Implementierung
* `assets/consent_debug.js`: Umfassende Debug-Konsole für Entwickler

### Bugfixes

* Debug-Panel zeigt nun aussagekräftige Informationen auch vor Consent-Erteilung
* Verbesserte Fehlerbehandlung bei Service-Funktionsaufrufen
* Z-Index-Konflikte mit Consent-Dialog behoben

## Version 4.3.1 - 17.04.2024

**ACHTUNG:** In Version 4.3.0 wurde das Fragment, welches den Frontend-Code zusammenbaut (`consent_manager_box.php`),
angepasst. Sollte das Fragment **überschrieben** worden sein, muss es entsprechend angepasst werden. Bitte führt in
diesem Fall einen Merge durch.

### Bugfixes

* Unselect-Skripte werden nun bei jedem Page-Load ausgeführt (Fix für Setups, wo der CM mit Reload eingestellt ist) @bitshiftersgmbh

## Version 4.3.0 - 11.04.2024

### Features

* Feld für Skripte eingeführt, die beim **Deselektieren** eines Dienstes geladen werden @bitshiftersgmbh
* Änderungen zur Verbesserung der Barrierefreiheit @skerbis

### Bugfixes

* Consent-Log zeigt falsche Domain an #309 @aeberhard
* Fix warnings in consent_manager_cache.php @tyrant88

## Version 4.2.0 - 12.10.2023

### Features

* Lebensdauer des Einstellungs-Cookies konfigurierbar #305 - Danke @xong

### Bugfixes

* $_COOKIE['consent_manager'] leer nach Consent und Aufruf von externer Seite #307 - Danke @paddle07

## Version 4.1.4 - 20.07.2023

## Updates

* Mindestversion REDAXO 5.12 @ingowinter
* Non-Secure Cookies @tyrant88
* `consent_manager_frontend.js` Cookie strict -> Strict, Update min-Version
* Function `consent_manager_util::consentConfigured()` erweitert um gesetzte Cookies @aeberhard
* `consent_manager_util::hostname()` überarbeitet
* `consent_manager_util::get_domaininfo()` hinzugefügt
* Code-Quality rexfactor/rexstan-Anpassungen
* Text Info-Meldung angepasst wenn keine Domain/Dienste zugeordnet sind

### Bugfixes

* Probleme bei Subdomains behoben @aeberhard
  * `consent_manager_util::hostname()` angepasst. Domain ohne Subdomain wurde durch die Anpassung #297 für locale Hosts nicht korrekt zurückgeliefert
* Sprachnavigation bei nur einer Sprache wurde nicht ausgeblendet

## Version 4.1.3 - 05.06.2023

**Hinweis:** Die Verwendung von REX_VARS ist ab jetzt `deprecated`! In der Version 5.x des Consent-Managers wird nur noch `REX_CONSENT_MANAGER[]` unterstützt, sollte aber nicht mehr verwendet werden. `REX_COOKIEDB[]` wird entfallen. Mehr Infos in der Version 5.x

## Updates

* README - Ergänzung für Skripte die nach Einverständnis geladen werden @skerbis

### Bugfixes

* TLD wurde bei .localhost nicht erkannt. #295 fixed by @skerbis mit #297
* Whoops bei Themes verhindern wenn das project-AddOn nicht existiert @TobiasKrais @aeberhard

## Version 4.1.2 – 16.05.2023

**Hinweis:** Die Verwendung von REX_VARS ist ab jetzt `deprecated`! In der Version 5.x des Consent-Managers wird nur noch `REX_CONSENT_MANAGER[]` unterstützt, sollte aber nicht mehr verwendet werden. `REX_COOKIEDB[]` wird entfallen. Mehr Infos in der Version 5.x

### Bugfixes

* Im Backend wurde bei Subdomains die Meldung angezeigt dass noch kein Consent konfiguriert ist. Das wurde behoben.

## Version 4.1.1 – 10.05.2023

**Hinweis:** Die Verwendung von REX_VARS ist ab jetzt `deprecated`! In der Version 5.x des Consent-Managers wird nur noch `REX_CONSENT_MANAGER[]` unterstützt, sollte aber nicht mehr verwendet werden. `REX_COOKIEDB[]` wird entfallen. Mehr Infos in der Version 5.x

* neue Methode `consent_manager_util::consentConfigured()` - prüft ob Consent konfiguriert ist

### Bugfixes

* Bestehendes Cookie aus vorheriger Version wurde nicht gelöscht und daher kam es zu Problemen beim speichern des neuen Cookies.
  Das Consent-Popup wurde immer wieder angezeigt.
* Fix #294 Undefined array key "majorVersion" @tbaddade
* Consent nicht einblenden wenn kein Consent konfiguriert ist (Mulditdomain)
  Danke an alle Melder/Tester und besonders Stefan @dpf-dd + Peter @bitshiftersgmbh + Thomas @tbaddade!

## Version 4.1.0 – 05.05.2023

**Hinweis:** Die Verwendung von REX_VARS ist ab jetzt `deprecated`! In der Version 5.x des Consent-Managers wird nur noch `REX_CONSENT_MANAGER[]` unterstützt, sollte aber nicht mehr verwendet werden. `REX_COOKIEDB[]` wird entfallen. Mehr Infos in der Version 5.x

### Features

* neue Methode `consent_manager_util::hostname()` - liefert Hostname ohne Subdomain und Port
* `consent_manager_frontend.js` überarbeitet @aeberhard
  * einheitliche Verarbeitung der Cookies durch Cookie-API mit `Cookies.withAttributes`
  * Cookie-Parameter `sameSite: 'strict'` und  `secure: true`
  * Code-Stabilität und Error-Handling verbessert
* Update js-cookie Version 3.0.5
* PHP Code-Quality
* Anpassung der Themes `glass` durch @skerbis, Blocksatz entfernt.
* Anpassung der Themes `olien` durch @aeberhard, Blocksatz entfernt.

### Bugfixes

* Es gab unter Umständen Fehler beim setzen der Cookies, das sollte jetzt behoben sein

## Version 4.0.3 – 13.03.2023

### Bugfixes

* Fix #289 - Bei neu angelegter Sprache werden die Domains aus der Gruppe nicht übernommen @clausbde
  Die Domains wurden übernommen aber nicht als ausgewählt angezeigt. Beim Speichern in der zusätzlichen Sprache wurden die Domains gelöscht.
* Wenn keine Dienste ausgewählt waren, wurden in den weiteren Sprachen keine Dienste angezeigt
* Label Domains+Dienste wurde in weiteren Sprachen nicht angezeigt

## Version 4.0.2 – 20.02.2023

* Wording: "Alles ablehnen" in "Nur notwendige" geändert

### Bugfixes

* update 4.0 -> 4.0.1 class not found #287, @skerbis

## Version 4.0.1 – 16.02.2023

### Bugfixes

* Beim Button **Alles ablehnen** die notwendigen Dienste setzen statt "leer", Ausgabe auch im Consent-Log
* Cookies mit www löschen, behebt evtl. #284 @alxndr-w
* Fragment `consent_manager_box.php`: Link **Details anzeigen** um `href=#` erweitert, Click-Ereignisse mit return false in `consent_manager_frontend.js`
* Fix #286 - Link Datenschutzerklärung nicht lokalisiert @clausbde
* removed .php-cs-fixer.dist.php

## Version 4.0.0 – 20.01.2023

### Breaking Changes

* **Achtung:** Das Template für die Consent-Box und CSS wurde angepasst (Fragment consent_manager_box.php)! Bei eigenen Fragmenten entsprechend anpassen!
* **Template für die Consent-Box angepasst** (fragments/consent_manager_box.php)
  * Buttons statt Links für die Buttons und den Close-Button
  * Neuer Button "Alles ablehnen" (@thorol)
  * Tabindex(e) hinzugefügt, Consent-Box ist jetzt auch per Tastatur bedienbar
  * SCSS angepasst, Variablen hinzugefügt und Style vereinfacht (scss/consent_manager_frontend.scss)
  * Browser-Default-Checkboxen ohne SchnickSchnack (nur greyscale/hue-rotate, und mit scale vergrössert), dadurch sind die Checkboxen auch per Tastatur erreichbar

### Features

* Themes sind jetzt möglich, SCSS mit Variablen, mehrere Standard-Themes sind beim Addon dabei, Theme-Vorschau im Backend, @aeberhard
  * Standard Theme Light, Light Bottom-Bar, Light Bottom-Right
  * Standard Theme Dark, Dark Bottom-Bar, Dark Bottom-Right
  * Olien's Dark Theme, Olien's Light Theme von @olien
  * Skerbis' Dark glass, Skerbis' Light glass von @skerbis
  * XOrange Themes von @aeberhard
* Eigene Themes können im project-Addon im Ordner **consent_manager_themes** gespeichert werden
* README.md grundlegend überarbeitet und verbessert, Danke @skerbis
* Hinweistext überarbeitet, Cookie* an vielen Stellen durch Dienste ersetzt, rechtliche Hinweise @skerbis
* CHANGELOG.md hinzugefügt, Anzeige im Backend (package.yml)
* Host-Validation angepasst (consent_manager_rex_form::validateHostname)
* JavaScript-Funktion **consent_manager_showBox** zum anzeigen der Consent-Box (assets/consent_manager_frontend.js) #230
* JavaScript-Funktion **consent_manager_hasconsent** zur Consent-Abfrage hinzugefügt
* Toggle Details anzeigen auch per Tastatur mit Enter (assets/consent_manager_frontend.js)
* Domain bei Setcookie hinzugefügt, Subdomains sollten damit auch möglich sein (assets/consent_manager_frontend.js) #110
* Consent-Log
  * IP-Adresse im Log ausgeben
  * Suchfeld hinzugefügt (Suche nach Datum, Host, IP, Cachelog-Id)
  * consent_manager_backend.js im Backend hinzugefügt
* Standard-Klassen für Listen hinzugefügt (table-striped, table-hover)
* Schlüsselfelder in den Listen verlinkt (editieren)
* Update js.cookie-3.0.1.min.js
* Reload der Seite kann erzwungen werden **REX_CONSENT_MANAGER[forceReload=1]**
* In der Übersicht der Gruppen eine Warning ausgeben wenn noch keine Domain zugeordnet wurde #257
* Validierungen in der Gruppenverwaltung verbessert
* Code-Quality (rexstan) Level 9, Extensions: REDAXO SuperGlobals, Bleeding-Edge, Strict-Mode, Deprecation Warnings, PHPUnit, phpstan-dba, report-mixed, dead code
* added .php-cs-fixer.dist.php, Code überarbeitet mit Coding Standards

### Bugfixes

* YAML validieren, bevor es gespeichert / übernommen wird #248
* fix target file name @alxndr-w PR #258

## Version 3.0.8 – 16.08.2022

### Changes

* fix warning by @tyrant88 in #240
* fix: Speichern einer Gruppe auch wenn noch keine domain existiert by @tyrant88 in #241

### Bugfixes

* PHP 8.1 - Bugfix by @tbaddade in #242

## Version 3.0.7 – 12.05.2022

### Changes

* Update package.yml by @tyrant88 in #238

### Bugfixes

* keine

## Version 3.0.6 – 12.05.2022

### Changes

* keine

### Bugfixes

* Fehler beim Installieren der Beispieldateien behoben @tyrant88

## Version 3.0.5 – 02.05.2022

### Changes

* Auch Unterstrich in der cookie-uid erlauben @tyrant88

### Bugfixes

* keine

## Version 3.0.4 – 09.01.2022

### Changes

* Eindeutige Kennung der Script-Container
  **Achtung:** Eigenes consent_manager_box.php-Fragment muss entsprechend angepasst werden! Siehe #210
* Textareas in Cookie-Verwaltung von text/javascript auf text/html umgestellt (wg. Codemirror) @alxndr-w
* Session entfernt
* Warnhinweis im Log und der Console um host erweitert
* Anzeigefunktion Cookie-Log-Tabelle
* Ausgabe JavaScript nicht mehr über OUTPUT_FILTER sondern über EP FE_OUTPUT

### Bugfixes

* Sprache bei REX_COOKIEDB[] wurde nicht korrekt berücksichtigt

## Version 3.0.3 – 29.11.2021

Danke an @TobiasKrais @skerbis @ynamite @marcohanke

### Changes

* Änderung der Script-Urls (ohne index.php)

### Bugfixes

* Session-Handling gefixed.

## Version 3.0.2 – 16.11.2021

### Changes

* Update der Standard-Styles für die Consent-Box. Buttons haben jetzt die gleiche Farbe.

### Bugfixes

* Bugfix Session-Cookie

## Version 3.0.1 – 03.11.2021

### Changes

* README angepasst
* Consent-Parameter nicht inline ausgeben, verlagert in JS-Datei

### Bugfixes

* Session nur starten wenn der Consent-Manager im Template auch eingebunden wird #188

## Version 3.0.0 – 30.06.2021

### Changes

* CSS und JavaScript Optimierung

### Bugfixes

* keine
