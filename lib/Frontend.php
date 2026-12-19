<?php

namespace FriendsOfRedaxo\ConsentManager;

use DOMComment;
use DOMDocument;
use DOMElement;
use DOMNode;
use DOMProcessingInstruction;
use rex_addon;
use rex_article;
use rex_clang;
use rex_file;
use rex_fragment;
use rex_i18n;
use rex_logger;
use rex_path;
use rex_request;
use rex_response;
use rex_url;

use function count;
use function function_exists;
use function in_array;
use function is_array;
use function is_string;

use const ENT_QUOTES;
use const JSON_UNESCAPED_SLASHES;
use const PHP_EOL;

/**
 * @api
 */

class Frontend
{
    /** @var array<array<string,mixed>> */
    public array $cookiegroups = [];

    /** @var array<array<string,mixed>> */
    public array $cookies = [];

    /** @var array<string,string> */
    public array $texts = [];

    public string $domainName = '';

    /** @var array<string,mixed> */
    public array $domainInfo = [];

    /** @var array<string,int> */
    public array $links = [];

    /** @var array<string,string> */
    public array $scripts = [];

    /** @var array<string,string> */
    public array $scriptsUnselect = [];

    public string $boxClass = '';

    /** @var array<int|string,mixed> */
    public array $cache = [];

    public string $version = '';

    public string $cacheLogId = '';

    public function __construct(int $forceWrite = 0)
    {
        if (1 === $forceWrite) {
            Cache::forceWrite();
        }
        $this->cache = ConsentManager::getCache();
        $this->cacheLogId = ConsentManager::getCacheLogId();
        $this->version = ConsentManager::getVersion();
    }

    /**
     * @api
     */
    public static function getFragment(int $forceCache, int $forceReload, string $fragmentFilename): string
    {
        $fragment = new rex_fragment();
        $fragment->setVar('forceCache', $forceCache);
        $fragment->setVar('forceReload', $forceReload);
        $fragment->setVar('cspNonce', rex_response::getNonce());

        return $fragment->parse($fragmentFilename);
    }

    /**
     * @param array<string, mixed> $additionalVars
     * @api
     */
    public static function getFragmentWithVars(int $forceCache, int $forceReload, string $fragmentFilename, array $additionalVars = []): string
    {
        $fragment = new rex_fragment();
        $fragment->setVar('forceCache', $forceCache);
        $fragment->setVar('forceReload', $forceReload);
        $fragment->setVar('cspNonce', rex_response::getNonce());

        // Zusätzliche Variablen setzen
        foreach ($additionalVars as $key => $value) {
            $fragment->setVar($key, $value);
        }

        return $fragment->parse($fragmentFilename);
    }

    /**
     * Nur für die Backend-Vorschau: alle Gruppen und Dienste der Sprache laden, unabhängig von der Domain-Zuordnung,
     * damit Themes auch ohne angelegte Domain beurteilt werden können.
     */
    public function loadAllForPreview(): void
    {
        $clang = rex_request::request('lang', 'integer', 0);
        if (0 === $clang) {
            $clang = rex_clang::getCurrent()->getId();
        }

        $cookiegroups = $this->cache['cookiegroups'][$clang] ?? [];
        if (!is_array($cookiegroups) || [] === $cookiegroups) {
            return;
        }

        $this->cookiegroups = $cookiegroups;
        if (isset($this->cache['texts'][$clang]) && is_array($this->cache['texts'][$clang])) {
            $this->texts = self::cleanTexts($this->cache['texts'][$clang], (int) $clang);
        }
        foreach ($this->cookiegroups as $cookiegroup) {
            foreach ((array) ($cookiegroup['cookie_uids'] ?? []) as $uid) {
                if (isset($this->cache['cookies'][$clang][$uid])) {
                    $this->cookies[$uid] = $this->cache['cookies'][$clang][$uid];
                }
            }
        }
    }

    /**
     * @api
     * @return void
     */
    public function setDomain(string $domain)
    {
        $domains = ConsentManager::getDomains();
        if (empty($domains)) {
            return;
        }

        $domainCandidates = [
            $domain,
            Utility::hostname(),
            (string) rex_request::server('HTTP_HOST'),
        ];

        foreach ($domainCandidates as $candidate) {
            $resolved = Utility::resolveConfiguredDomainKey($domains, $candidate);
            if ('' !== $resolved) {
                $this->domainName = $resolved;
                break;
            }
        }

        // Zusätzliche Sicherheitsabfrage
        if ('' === $this->domainName || !isset($domains[$this->domainName])) {
            return;
        }

        $domainData = $domains[$this->domainName];

        // Sicherstellen, dass Domain-Daten ein Array sind
        if (!is_array($domainData)) {
            return;
        }

        $this->domainInfo = $domainData;
        $this->links['privacy_policy'] = $domainData['privacy_policy'] ?? 0;
        $this->links['legal_notice'] = $domainData['legal_notice'] ?? 0;

        $article = rex_article::getCurrentId();
        $clang = rex_request::request('lang', 'integer', 0);
        if (0 === $clang) {
            $clang = rex_clang::getCurrent()->getId();
        }

        if (in_array($article, [(int) $this->links['privacy_policy'], (int) $this->links['legal_notice']], true)) {
            $this->boxClass = 'consent_manager-initially-hidden';
        }
        if (isset($this->cache['cookies'][$clang]) && is_array($this->cache['cookies'][$clang])) {
            foreach ($this->cache['cookies'][$clang] as $uid => $cookie) {
                if (is_array($cookie) && '' === ($cookie['provider_link_privacy'] ?? '')) {
                    // Sicherstellen, dass das Array-Element existiert und veränderbar ist
                    if (isset($this->cache['cookies'][$clang][$uid]) && is_array($this->cache['cookies'][$clang][$uid])) {
                        $this->cache['cookies'][$clang][$uid]['provider_link_privacy'] = rex_getUrl($this->links['privacy_policy'], $clang);
                    }
                }
            }
        }
        if (isset($domainData['cookiegroups']) && is_array($domainData['cookiegroups'])) {
            foreach ($domainData['cookiegroups'] as $uid) {
                if (isset($this->cache['cookiegroups'][$clang][$uid])) {
                    $this->cookiegroups[$uid] = $this->cache['cookiegroups'][$clang][$uid];
                }
            }
        }
        foreach ($this->cookiegroups as $cookiegroup) {
            if (isset($cookiegroup['cookie_uids'])) {
                foreach ($cookiegroup['cookie_uids'] as $uid) {
                    if (isset($this->cache['cookies'][$clang][$uid])) {
                        $cookieData = $this->cache['cookies'][$clang][$uid];
                        $this->cookies[$uid] = $cookieData;

                        // Fallback zur Start-Sprache wenn Script-Felder leer sind
                        $script = $cookieData['script'] ?? '';
                        $scriptUnselect = $cookieData['script_unselect'] ?? '';

                        // Wenn aktuelle Sprache leer ist, versuche Fallback zur Start-Sprache
                        if ('' === trim($script) && $clang !== rex_clang::getStartId()) {
                            $startLangId = rex_clang::getStartId();
                            if (isset($this->cache['cookies'][$startLangId][$uid]['script'])) {
                                $script = $this->cache['cookies'][$startLangId][$uid]['script'];
                            }
                        }

                        if ('' === trim($scriptUnselect) && $clang !== rex_clang::getStartId()) {
                            $startLangId = rex_clang::getStartId();
                            if (isset($this->cache['cookies'][$startLangId][$uid]['script_unselect'])) {
                                $scriptUnselect = $this->cache['cookies'][$startLangId][$uid]['script_unselect'];
                            }
                        }

                        $this->scripts[$uid] = $script;
                        $this->scriptsUnselect[$uid] = $scriptUnselect;
                    }
                }
            }

            $this->scripts = array_map(trim(...), $this->scripts);
            $this->scripts = array_filter($this->scripts, strlen(...)); // @phpstan-ignore-line
            $this->scriptsUnselect = array_map(trim(...), $this->scriptsUnselect);
            $this->scriptsUnselect = array_filter($this->scriptsUnselect, strlen(...)); // @phpstan-ignore-line
        }
        if (isset($this->cache['texts'][$clang])) {
            $this->texts = self::cleanTexts((array) $this->cache['texts'][$clang], (int) $clang);
        }
    }

    /**
     * Texte der Box dürfen einfaches HTML enthalten (Links, Hervorhebungen, Listen …).
     * Scripts, Event-Handler, javascript:-Links und die Steuer-Attribute der Box
     * (data-uid/data-script/data-cookie-uids, mit denen das Frontend-JS Dienst-Scripts lädt) werden entfernt.
     *
     * @param array<mixed> $texts
     * @return array<mixed>
     */
    private static function cleanTexts(array $texts, int $clang = 0): array
    {
        foreach ($texts as $key => $text) {
            if (is_string($text) && str_contains($text, '<')) {
                $texts[$key] = self::cleanHtml($text);
            }
        }

        // Ablehnen muss auf der ersten Ebene immer möglich sein (DSK OH Digitale Dienste Rn. 124 f.):
        // fehlt der Text oder ist er leer, den Standardtext in der Sprache der Seite verwenden.
        if (!isset($texts['button_select_none']) || '' === trim(strip_tags((string) $texts['button_select_none']))) {
            $texts['button_select_none'] = self::rejectFallback($clang);
        }
        return $texts;
    }

    private static function rejectFallback(int $clang): string
    {
        $code = strtolower(substr((string) (rex_clang::get($clang) ?? rex_clang::getCurrent())->getCode(), 0, 2));
        $locale = match ($code) {
            'de' => 'de_de',
            'sv' => 'sv_se',
            default => 'en_gb',
        };
        return rex_i18n::msgInLocale('button_select_none', $locale);
    }

    /**
     * HTML eines Box-Textes auf erlaubte Elemente und Attribute beschränken.
     *
     * @api
     */
    public static function cleanHtml(string $html): string
    {
        static $cache = [];
        if (isset($cache[$html])) {
            return $cache[$html];
        }
        if (!class_exists(DOMDocument::class)) {
            return $cache[$html] = rex_escape(strip_tags($html));
        }

        $allowedTags = ['a', 'abbr', 'b', 'br', 'code', 'div', 'em', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'hr', 'i', 'img', 'li', 'ol', 'p', 'small', 'span', 'strong', 'sub', 'sup', 'u', 'ul'];
        $dropWithContent = ['script', 'style', 'iframe', 'object', 'embed', 'template', 'noscript', 'svg', 'math', 'form', 'input', 'button', 'textarea', 'select', 'link', 'meta', 'base'];
        $allowedAttributes = ['href', 'title', 'target', 'rel', 'class', 'id', 'style', 'lang', 'src', 'alt', 'width', 'height', 'loading'];

        $doc = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="cm-text-root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementById('cm-text-root');
        if (null === $root) {
            return $cache[$html] = rex_escape(strip_tags($html));
        }

        $clean = static function (DOMNode $node) use (&$clean, $allowedTags, $dropWithContent, $allowedAttributes): void {
            foreach (iterator_to_array($node->childNodes) as $child) {
                if ($child instanceof DOMComment || $child instanceof DOMProcessingInstruction) {
                    $node->removeChild($child);
                    continue;
                }
                if (!$child instanceof DOMElement) {
                    continue;
                }
                $tag = strtolower($child->tagName);
                if (in_array($tag, $dropWithContent, true)) {
                    $node->removeChild($child);
                    continue;
                }
                $clean($child);
                if (!in_array($tag, $allowedTags, true)) {
                    // Element entfernen, Inhalt behalten
                    while (null !== $child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);
                    continue;
                }
                foreach (iterator_to_array($child->attributes) as $attribute) {
                    $name = strtolower($attribute->name);
                    $keep = in_array($name, $allowedAttributes, true) || str_starts_with($name, 'aria-');
                    if ($keep && in_array($name, ['href', 'src'], true)) {
                        $value = trim(preg_replace('/[\x00-\x20]+/', '', $attribute->value) ?? '');
                        // Nur http(s), mailto, tel, relative Adressen und Sprungmarken
                        $keep = 1 !== preg_match('#^[a-z][a-z0-9+.-]*:#i', $value) || 1 === preg_match('#^(?:https?|mailto|tel):#i', $value);
                        if ('src' === $name && 1 === preg_match('#^(?:mailto|tel):#i', $value)) {
                            $keep = false;
                        }
                    }
                    if ($keep && 'style' === $name && 1 === preg_match('/expression\s*\(|url\s*\(\s*[\'"]?\s*javascript:|@import/i', $attribute->value)) {
                        $keep = false;
                    }
                    if (!$keep) {
                        $child->removeAttribute($attribute->name);
                    }
                }
            }
        };
        $clean($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }
        return $cache[$html] = $out;
    }

    /**
     * @api
     */
    public function outputJavascript(): never
    {
        $addon = rex_addon::get('consent_manager');

        $clang = rex_request::request('lang', 'integer', 0);
        if (0 === $clang) {
            $clang = rex_clang::getCurrent()->getId();
        }
        rex_response::cleanOutputBuffers();
        header_remove();
        header('Content-Type: application/javascript; charset=utf-8');
        header('X-Robots-Tag: noindex');
        // Use ETag based on version and timestamp for proper caching
        $cacheVersion = rex_request::get('t', 'string', time());
        $etag = md5($addon->getVersion() . '-' . $cacheVersion);
        header('ETag: "' . $etag . '"');
        header('Cache-Control: max-age=604800, public');

        // Check if client has current version
        $clientEtag = (string) rex_request::server('HTTP_IF_NONE_MATCH', 'string', '');
        if (trim($clientEtag, '"') === $etag) {
            http_response_code(304);
            exit;
        }

        $boxtemplate = '';
        ob_start();
        echo self::getFragment(0, 0, self::getBoxFragmentName());
        $boxtemplate = (string) ob_get_contents();
        ob_end_clean();
        if ('' === $boxtemplate) {
            rex_logger::factory()->log('warning', 'Addon consent_manager: Keine Cookie-Gruppen / Cookies ausgewählt bzw. keine Domain zugewiesen! (' . Utility::hostname() . ')');
        }
        if (rex_addon::get('sprog')->isInstalled() && rex_addon::get('sprog')->isAvailable() && function_exists('sprogdown')) {
            /** @phpstan-ignore-next-line */
            $boxtemplate = sprogdown($boxtemplate, $clang);
        }
        $boxtemplate = str_replace("\r", '', $boxtemplate);
        $boxtemplate = str_replace("\n", ' ', $boxtemplate);

        echo '/* --- Parameters --- */' . PHP_EOL;
        // Sanitize input parameters to prevent XSS
        $cacheLogId = preg_replace('/[^a-zA-Z0-9_\-]/', '', rex_request::get('cid', 'string', ''));
        $version = preg_replace('/[^0-9.]/', '', rex_request::get('v', 'string', ''));
        $serviceScopeHash = self::getServiceScopeHashForCurrentContext();

        $consent_manager_parameters = [
            'initially_hidden' => 'true' === rex_request::get('i', 'string', 'false'),
            'domain' => Utility::hostname(),
            'consentid' => uniqid('', true),
            'cachelogid' => $cacheLogId,
            'version' => $version,
            'fe_controller' => rex_url::frontend(),
            'forcereload' => rex_request::get('r', 'int', 0),
            'hidebodyscrollbar' => 'true' === rex_request::get('h', 'string', 'false'),
            'cookieSameSite' => Utility::cookieAttributes()['sameSite'],
            'cookieSecure' => Utility::cookieAttributes()['secure'],
            'cookieName' => Utility::cookieName(),
            'cookieNamesPrevious' => Utility::previousCookieNames(),
            'service_scope_hash' => $serviceScopeHash,
            'reconsent_on_scope_change' => (bool) $addon->getConfig('reconsent_on_scope_change', true),
        ];
        // Die Antwort wird bis zu einer Woche gecacht und hat eine eigene Nonce – die CSP-Nonce der Seite
        // kommt deshalb aus den Inline-Parametern der Seite (box_cssjs.php), nicht aus diesem Request.
        echo 'var consent_manager_parameters = (function (p, page) { p.cspNonce = (page && page.cspNonce) || \'\'; return p; })('
            . json_encode($consent_manager_parameters, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)
            . ', window.consent_manager_parameters);' . PHP_EOL . PHP_EOL;
        echo '/* --- Consent-Manager Box Template lang=' . $clang . ' --- */' . PHP_EOL;
        echo 'var consent_manager_box_template = ' . json_encode($boxtemplate, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . ';' . PHP_EOL . PHP_EOL;

        $content = 'var cmCookieExpires = ' . Utility::lifespan() . ';' . PHP_EOL
            . 'var cmCookieExpiresReject = ' . Utility::rejectLifespan() . ';' . PHP_EOL . PHP_EOL;
        $filenames = [];
        $filenames[] = 'js.cookie.min.js';
        if (file_exists($addon->getAssetsPath('consent_manager_frontend.min.js'))) {
            $filenames[] = 'consent_manager_frontend.min.js';
        } else {
            $filenames[] = 'consent_manager_frontend.js';
        }
        foreach ($filenames as $filename) {
            $content .= '/* --- ' . rex_url::base('assets/addons/consent_manager/') . $filename . ' --- */' . PHP_EOL . rex_file::get(rex_path::addonAssets('consent_manager', $filename)) . PHP_EOL . PHP_EOL;
        }
        echo $content;
        exit;
    }

    private static function getServiceScopeHashForCurrentContext(): string
    {
        $frontend = new self(0);
        $frontend->setDomain(Utility::hostname());

        if ([] === $frontend->cookiegroups) {
            return '';
        }

        $serviceUids = [];
        foreach ($frontend->cookiegroups as $cookiegroup) {
            if (!isset($cookiegroup['cookie_uids']) || !is_array($cookiegroup['cookie_uids'])) {
                continue;
            }

            foreach ($cookiegroup['cookie_uids'] as $cookieUid) {
                $serviceUid = trim((string) $cookieUid);
                if ('' !== $serviceUid) {
                    $serviceUids[] = $serviceUid;
                }
            }
        }

        $serviceUids = array_values(array_unique($serviceUids));
        sort($serviceUids);

        return hash('sha256', implode('|', $serviceUids));
    }

    /**
     * Minify CSS content.
     * Removes comments, unnecessary whitespace, and optimizes syntax spacing.
     * Preserves spaces around + and - operators in calc() expressions as required by CSS spec.
     */
    private static function minifyCss(string $css): string
    {
        // Remove comments (using # as delimiter to avoid conflicts with ! in CSS)
        $css = preg_replace('#/\*.*?\*/#s', '', $css);

        // Remove whitespace and newlines
        $css = preg_replace('/\s+/', ' ', $css);

        // Remove spaces around CSS syntax characters
        // Note: + and - are NOT included to preserve calc() expressions
        $css = preg_replace('/\s*([{}:;,>~])\s*/', '$1', $css);

        // Remove space after opening parenthesis and before closing parenthesis
        $css = preg_replace('/\(\s+/', '(', $css);
        $css = preg_replace('/\s+\)/', ')', $css);

        // Remove trailing semicolons before closing braces
        $css = preg_replace('/;+}/', '}', $css);

        return trim($css);
    }

    /**
     * @api
     */
    public static function getFrontendCss(): string
    {
        $addon = rex_addon::get('consent_manager');

        // Standard-Theme (SCSS-Name als Quelle)
        $_theme = 'consent_manager_frontend.scss';

        // 1. Prüfen ob Domain-spezifisches Theme existiert
        $domainTheme = null;
        $hasDomainConfig = false;
        if ('' !== Utility::hostname()) {
            $frontend = new self(0);
            $frontend->setDomain(Utility::hostname());

            // Prüfen ob Domain konfiguriert ist
            if ('' !== $frontend->domainName) {
                $hasDomainConfig = true;
                // Theme auslesen - auch wenn leer (= "Standard" gewählt)
                if (isset($frontend->domainInfo['theme'])) {
                    $domainTheme = $frontend->domainInfo['theme'];
                }
            }
        }

        // 2. Domain-Theme hat Priorität (wenn Domain konfiguriert ist und Theme nicht leer)
        if ($hasDomainConfig && null !== $domainTheme && '' !== $domainTheme) {
            // Validiere Theme-Namen: Erlaube nur alphanumerisch, _, -, / und :
            // Verhindere Path-Traversal durch ..
            if (preg_match('/^[a-zA-Z0-9_\-\/:.]+$/', $domainTheme) && !str_contains($domainTheme, '..')) {
                if (Theme::ensureThemeCss($domainTheme)) {
                    $_theme = $domainTheme;
                }
            }
        }
        // 3. Fallback: Globales Theme (wenn kein Domain-Theme gesetzt oder "Standard" gewählt)
        if ('consent_manager_frontend.scss' === $_theme && false !== $addon->getConfig('theme', false) && is_string($addon->getConfig('theme', false))) {
            $_configuredTheme = $addon->getConfig('theme', false);
            if (is_string($_configuredTheme) && '' !== $_configuredTheme && Theme::ensureThemeCss($_configuredTheme)) {
                $_theme = $_configuredTheme;
            }
        }

        // Letzter Fallback: Standard-Theme erzeugen/laden
        if (!Theme::ensureThemeCss($_theme)) {
            return '';
        }

        $_cssfilename = Theme::getThemeCssFilename($_theme);
        $_csscontent = rex_file::get(Theme::getThemeCssPath($_theme));
        if ('' === $_csscontent) {
            return '';
        }

        // Minify CSS and prepend filename comment for debugging
        return '/*' . $_cssfilename . '*/' . self::minifyCss($_csscontent);
    }

    /**
     * Get nonce attribute for script tags using REDAXO's CSP nonce.
     *
     * @api
     */
    public static function getNonceAttribute(): string
    {
        $nonce = rex_response::getNonce();
        return ' nonce="' . rex_escape($nonce) . '"';
    }

    /**
     * Get CSS output for consent manager
     * Alias for getFrontendCss() for consistency with Issue #282.
     *
     * @return string CSS content
     * @api
     */
    public static function getCSS(): string
    {
        return self::getFrontendCss();
    }

    /**
     * Get JavaScript output for consent manager
     * Returns complete JavaScript including parameters, box template and all required libraries.
     *
     * @api
     *
     * TODO: sollte man das JS nicht besser als Fragment bereitstellen ... das hier ist etwas unübersichtlich
     */
    public static function getJS(): string
    {
        $addon = rex_addon::get('consent_manager');
        $clang = rex_clang::getCurrentId();

        // Get box template
        $boxtemplate = '';
        ob_start();
        echo self::getFragment(0, 0, self::getBoxFragmentName());
        $boxTemplateResult = ob_get_contents();
        ob_end_clean();

        // Ensure we have a string for further processing
        if (false === $boxTemplateResult) {
            $boxtemplate = '';
        } else {
            $boxtemplate = $boxTemplateResult;
        }

        if ('' === $boxtemplate) {
            // TODO: Prüfen,ob die Log-Meldungen engl. sein sollte wie an anderen Stellen bzw. nach .lang übertragen werden

            rex_logger::factory()->log('warning', 'Addon consent_manager: Keine Cookie-Gruppen / Cookies ausgewählt bzw. keine Domain zugewiesen! (' . Utility::hostname() . ')');
        }

        // Process with sprog if available
        if (rex_addon::get('sprog')->isInstalled() && rex_addon::get('sprog')->isAvailable() && function_exists('sprogdown')) {
            // @phpstan-ignore-next-line (sprogdown is optional dependency from sprog addon)
            $sprogResult = sprogdown($boxtemplate, $clang);
            $boxtemplate = is_string($sprogResult) ? $sprogResult : $boxtemplate;
        }

        $output = '';

        // Parameters
        $output .= '/* --- Parameters --- */' . PHP_EOL;
        $consent_manager_parameters = [
            'initially_hidden' => false,
            'domain' => Utility::hostname(),
            'consentid' => uniqid('', true),
            'cachelogid' => ConsentManager::getCacheLogId(),
            'version' => $addon->getVersion(),
            'fe_controller' => rex_url::frontend(),
            'forcereload' => 0,
            'hidebodyscrollbar' => false,
            'cspNonce' => rex_response::getNonce(),
            'cookieSameSite' => Utility::cookieAttributes()['sameSite'],
            'cookieSecure' => Utility::cookieAttributes()['secure'],
            'cookieName' => Utility::cookieName(),
            'cookieNamesPrevious' => Utility::previousCookieNames(),
            'service_scope_hash' => self::getServiceScopeHashForCurrentContext(),
            'reconsent_on_scope_change' => (bool) $addon->getConfig('reconsent_on_scope_change', true),
        ];
        $output .= 'var consent_manager_parameters = ' . json_encode($consent_manager_parameters, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . ';' . PHP_EOL . PHP_EOL;

        // Box template
        $output .= '/* --- Consent-Manager Box Template lang=' . $clang . ' --- */' . PHP_EOL;
        $output .= 'var consent_manager_box_template = ' . json_encode($boxtemplate, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . ';' . PHP_EOL . PHP_EOL;

        // Cookie expiration
        $output .= 'var cmCookieExpires = ' . Utility::lifespan() . ';' . PHP_EOL
            . 'var cmCookieExpiresReject = ' . Utility::rejectLifespan() . ';' . PHP_EOL . PHP_EOL;

        // JavaScript files
        $filenames = [];
        $filenames[] = 'js.cookie.min.js';
        if (file_exists($addon->getAssetsPath('consent_manager_frontend.min.js'))) {
            $filenames[] = 'consent_manager_frontend.min.js';
        } else {
            $filenames[] = 'consent_manager_frontend.js';
        }

        foreach ($filenames as $filename) {
            $output .= '/* --- ' . rex_url::base('assets/addons/consent_manager/') . $filename . ' --- */' . PHP_EOL;
            $output .= rex_file::get(rex_path::addonAssets('consent_manager', $filename)) . PHP_EOL . PHP_EOL;
        }

        return $output;
    }

    /**
     * Get HTML output for consent manager box
     * Returns only the box HTML without CSS or JavaScript.
     *
     * @api
     */
    public static function getBox(): string
    {
        return self::getFragment(0, 0, self::getBoxFragmentName());
    }

    /**
     * Get completing logic for selecting the correct box fragment.
     *
     * @return string
     * @api
     */
    public static function getBoxFragmentName(): string
    {
        $frameworkMode = rex_addon::get('consent_manager')->getConfig('css_framework_mode', '');
        if ('' !== $frameworkMode && in_array($frameworkMode, ['uikit3', 'bootstrap5', 'tailwind', 'bulma'], true)) {
            return 'ConsentManager/box_' . $frameworkMode . '.php';
        }
        return 'ConsentManager/box.php';
    }

    /**
     * Get formatted cookie list for privacy policy pages.
     * Returns HTML table or definition list of all cookies used on the domain.
     *
     * @param string $format 'table' for HTML table, 'dl' for definition list
     * @param string|null $domainName Optional specific domain, null for current domain
     * @return string HTML output
     * @api
     */
    public static function getCookieList(string $format = 'table', ?string $domainName = null): string
    {
        $consent = new self(0);

        if (null === $domainName) {
            // Aktuelle Domain verwenden
            if ('' !== Utility::hostname()) {
                $consent->setDomain(Utility::hostname());
            }
        } else {
            // Spezifische Domain verwenden
            $consent->setDomain($domainName);
        }

        if (0 === count($consent->cookiegroups)) {
            return '<div class="alert alert-info"><i class="fa fa-info-circle"></i> Keine Cookie-Informationen verfügbar.</div>';
        }

        $clang = rex_clang::getCurrentId();
        $output = '';

        if ('dl' === $format) {
            // Definition List Format
            $output .= '<dl class="consent-manager-cookie-list">' . PHP_EOL;

            foreach ($consent->cookiegroups as $group) {
                if (!isset($group['cookie_uids']) || 0 === count($group['cookie_uids'])) {
                    continue;
                }

                $output .= '<dt class="consent-group-name"><strong>' . rex_escape($group['name']) . '</strong></dt>' . PHP_EOL;
                $output .= '<dd class="consent-group-description">' . $group['description'] . '</dd>' . PHP_EOL;

                foreach ($group['cookie_uids'] as $cookieUid) {
                    if (!isset($consent->cookies[$cookieUid])) {
                        continue;
                    }

                    $cookie = $consent->cookies[$cookieUid];

                    if (isset($cookie['definition']) && is_array($cookie['definition'])) {
                        foreach ($cookie['definition'] as $def) {
                            $output .= '<dt class="consent-cookie-name">' . rex_escape($def['cookie_name'] ?? '') . '</dt>' . PHP_EOL;
                            $output .= '<dd class="consent-cookie-details">' . PHP_EOL;

                            if ('' !== ($cookie['service_name'] ?? '')) {
                                $output .= '<strong>Service:</strong> ' . rex_escape($cookie['service_name']) . '<br>' . PHP_EOL;
                            }

                            if ('' !== ($def['cookie_purpose'] ?? '')) {
                                $output .= '<strong>Zweck:</strong> ' . rex_escape($def['cookie_purpose']) . '<br>' . PHP_EOL;
                            }

                            if ('' !== ($def['cookie_lifetime'] ?? '')) {
                                $output .= '<strong>Laufzeit:</strong> ' . rex_escape($def['cookie_lifetime']) . '<br>' . PHP_EOL;
                            }

                            if ('' !== ($cookie['provider'] ?? '')) {
                                $output .= '<strong>Anbieter:</strong> ' . rex_escape($cookie['provider']) . PHP_EOL;
                            }

                            $output .= '</dd>' . PHP_EOL;
                        }
                    }
                }
            }

            $output .= '</dl>' . PHP_EOL;
        } else {
            // Table Format (default)
            $output .= '<table class="consent-manager-cookie-list table table-striped">' . PHP_EOL;
            $output .= '<thead>' . PHP_EOL;
            $output .= '<tr>' . PHP_EOL;
            $output .= '<th>Cookie-Name</th>' . PHP_EOL;
            $output .= '<th>Service</th>' . PHP_EOL;
            $output .= '<th>Zweck</th>' . PHP_EOL;
            $output .= '<th>Laufzeit</th>' . PHP_EOL;
            $output .= '<th>Anbieter</th>' . PHP_EOL;
            $output .= '<th>Kategorie</th>' . PHP_EOL;
            $output .= '</tr>' . PHP_EOL;
            $output .= '</thead>' . PHP_EOL;
            $output .= '<tbody>' . PHP_EOL;

            foreach ($consent->cookiegroups as $group) {
                if (!isset($group['cookie_uids']) || 0 === count($group['cookie_uids'])) {
                    continue;
                }

                foreach ($group['cookie_uids'] as $cookieUid) {
                    if (!isset($consent->cookies[$cookieUid])) {
                        continue;
                    }

                    $cookie = $consent->cookies[$cookieUid];

                    if (isset($cookie['definition']) && is_array($cookie['definition'])) {
                        foreach ($cookie['definition'] as $def) {
                            $output .= '<tr>' . PHP_EOL;
                            $output .= '<td>' . rex_escape($def['cookie_name'] ?? '') . '</td>' . PHP_EOL;
                            $output .= '<td>' . rex_escape($cookie['service_name'] ?? '') . '</td>' . PHP_EOL;
                            $output .= '<td>' . rex_escape($def['cookie_purpose'] ?? '') . '</td>' . PHP_EOL;
                            $output .= '<td>' . rex_escape($def['cookie_lifetime'] ?? '') . '</td>' . PHP_EOL;
                            $output .= '<td>' . rex_escape($cookie['provider'] ?? '') . '</td>' . PHP_EOL;
                            $output .= '<td>' . rex_escape($group['name']) . '</td>' . PHP_EOL;
                            $output .= '</tr>' . PHP_EOL;
                        }
                    }
                }
            }

            $output .= '</tbody>' . PHP_EOL;
            $output .= '</table>' . PHP_EOL;
        }

        return $output;
    }
}
