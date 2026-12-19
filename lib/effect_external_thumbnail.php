<?php

/**
 * Mediamanager Effect für externe Thumbnail-URLs
 * Lädt Thumbnails von YouTube, Vimeo etc. herunter und cached sie lokal.
 *
 * NOTE: MM-Effekte können nicht im Namespace eines Addons liegen.
 *
 * @package redaxo\consent-manager
 */
class rex_effect_external_thumbnail extends rex_effect_abstract
{
    private const SERVICES = [
        'youtube' => [
            'pattern' => '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/',
            'thumbnail_url' => 'https://img.youtube.com/vi/%s/maxresdefault.jpg',
            'fallback_url' => 'https://img.youtube.com/vi/%s/hqdefault.jpg',
        ],
        'vimeo' => [
            'pattern' => '/(?:vimeo\.com\/)([0-9]+)/',
            'thumbnail_url' => null, // Vimeo braucht API-Call
            'api_url' => 'https://vimeo.com/api/v2/video/%s.json',
        ],
    ];

    /**
     * @api
     *
     * TODO: Prüfen,ob die (engl.) Meldungen weiter im Test stehen oder nach .lang übertragen werden
     */
    public function execute()
    {
        try {
            $filename = $this->media->getMediaFilename();

            // Parameter aus Dateiname parsen: service_videoid_hash.jpg
            // Nur die tatsächlich unterstützten Services matchen, sonst wird jede
            // beliebige Datei mit Unterstrichen im Namen als Video-Thumbnail
            // interpretiert.
            $servicePattern = implode('|', array_map(
                static fn (string $knownService): string => preg_quote($knownService, '/'),
                array_keys(self::SERVICES),
            ));

            // Die Video-ID kann selbst Unterstriche und Bindestriche enthalten (YouTube: z. B. „EZ_K-FBZbn8“).
            // Deshalb gilt als ID alles zwischen Service und dem 8-stelligen Hash am Ende; der Hash muss
            // zu Service und ID passen (siehe ThumbnailMediaManager::generateThumbnailFilename()).
            if ((bool) preg_match('/^(' . $servicePattern . ')_([A-Za-z0-9_-]+)_([a-f0-9]{8})\.jpg$/', $filename, $matches)
                && substr(md5($matches[1] . $matches[2]), 0, 8) === $matches[3]) {
                $service = $matches[1];
                $videoId = $matches[2];
            } else {
                // Fallback: Parameter aus Effect-Parametern
                $service = $this->params['service'] ?? null;
                $videoId = $this->params['video_id'] ?? null;

                if (null === $service || null === $videoId || '' === $service || '' === $videoId) {
                    $this->createFallbackImage();
                    return;
                }
            }

            // Kann nur noch über die Effect-Parameter auftreten; der Dateiname
            // liefert per Konstruktion einen bekannten Service.
            if (!isset(self::SERVICES[$service])) {
                $this->createFallbackImage();
                return;
            }

            // Nur gültige Video-IDs extern abrufen (YouTube: 11 Zeichen, Vimeo: Ziffern),
            // sonst ohne Anfrage und ohne Log-Eintrag das Ersatzbild
            $validId = match ($service) {
                'youtube' => 1 === preg_match('/^[A-Za-z0-9_-]{11}$/', (string) $videoId),
                'vimeo' => 1 === preg_match('/^\d{1,15}$/', (string) $videoId),
                default => true,
            };
            if (!$validId) {
                $this->createFallbackImage();
                return;
            }

            $thumbnailUrl = $this->getThumbnailUrl($service, $videoId);

            if (null === $thumbnailUrl || '' === $thumbnailUrl) {
                throw new rex_exception('External thumbnail effect: Could not determine thumbnail URL for service "' . $service . '" with video ID "' . $videoId . '"');
            }

            // Thumbnail herunterladen. Kein Log pro Versuch: Viele YouTube-Videos haben kein maxresdefault.jpg,
            // der 404 darauf ist normal und wird über das Fallback aufgefangen. Geloggt wird nur, wenn gar nichts kommt.
            $triedUrls = [$thumbnailUrl];
            $imageData = $this->downloadThumbnail($thumbnailUrl);

            if (null === $imageData || '' === $imageData) {
                // Fallback versuchen
                if ('youtube' === $service && isset(self::SERVICES[$service]['fallback_url'])) {
                    $fallbackUrl = sprintf(self::SERVICES[$service]['fallback_url'], $videoId);
                    $triedUrls[] = $fallbackUrl;
                    $imageData = $this->downloadThumbnail($fallbackUrl);
                }

                if (null === $imageData || '' === $imageData) {
                    throw new rex_exception('External thumbnail effect: Could not download thumbnail (tried: ' . implode(', ', $triedUrls) . ')');
                }
            }

            // Temporäre Datei erstellen
            $tempFile = rex_path::addonCache('media_manager', 'external_thumbnails/' . $filename);
            rex_dir::create(dirname($tempFile));

            if (!rex_file::put($tempFile, $imageData)) {
                $this->createFallbackImage();
                return;
            }

            // Pfad auf die neue Datei setzen
            $this->media->setMediaPath($tempFile);

            // Aufräumen nach Request
            register_shutdown_function(static function () use ($tempFile) {
                rex_file::delete($tempFile);
            });
        } catch (Exception $e) {
            // Bei jedem Fehler: Fallback-Bild erstellen
            rex_logger::logException($e);
            $this->createFallbackImage();
        }
    }

    /**
     * Erstellt ein Fallback-Bild wenn das Thumbnail nicht geladen werden kann.
     */
    private function createFallbackImage(): void
    {
        // 480x360 graues Fallback-Bild mit Placeholder-Text
        $image = imagecreate(480, 360);
        $gray = imagecolorallocate($image, 200, 200, 200);
        $darkgray = imagecolorallocate($image, 100, 100, 100);

        if (false !== $gray && false !== $darkgray) {
            imagefill($image, 0, 0, $gray);

            // Text hinzufügen
            $text = 'Video Thumbnail';
            imagestring($image, 3, 180, 175, $text, $darkgray);
        }

        // Als temporäre Datei speichern
        $filename = $this->media->getMediaFilename();
        $tempFile = rex_path::addonCache('media_manager', 'external_thumbnails/' . $filename);
        rex_dir::create(dirname($tempFile));

        imagejpeg($image, $tempFile, 80);
        imagedestroy($image);

        // Pfad setzen
        $this->media->setMediaPath($tempFile);

        // Aufräumen
        register_shutdown_function(static function () use ($tempFile) {
            rex_file::delete($tempFile);
        });
    }

    /**
     * Thumbnail-URL für Service bestimmen.
     */
    private function getThumbnailUrl(string $service, string $videoId): ?string
    {
        $config = self::SERVICES[$service];

        if ('youtube' === $service) {
            return sprintf($config['thumbnail_url'], $videoId);
        }

        if ('vimeo' === $service && isset($config['api_url'])) {
            // Vimeo API-Call
            $apiUrl = sprintf($config['api_url'], $videoId);
            $response = $this->makeHttpRequest($apiUrl);

            if (null !== $response && '' !== $response) {
                $data = json_decode($response, true);
                if (isset($data[0]['thumbnail_large'])) {
                    return $data[0]['thumbnail_large'];
                }
            }

            return null;
        }

        return null;
    }

    /**
     * Thumbnail herunterladen.
     */
    private function downloadThumbnail(string $url): ?string
    {
        return $this->makeHttpRequest($url);
    }

    /**
     * HTTP-Request durchführen (rex_socket: Proxy aus der REDAXO-Konfiguration, Weiterleitungen, SSL-Prüfung).
     */
    private function makeHttpRequest(string $url): ?string
    {
        return FriendsOfRedaxo\ConsentManager\Utility::httpGet($url, 30, [
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
            'Accept' => 'image/webp,image/apng,image/*,*/*;q=0.8',
            'Accept-Language' => 'de-DE,de;q=0.9,en;q=0.8',
            'Cache-Control' => 'no-cache',
        ]);
    }

    /**
     * @api
     *
     * TODO: Prüfen,ob die (engl.) Meldungen weiter im Test stehen oder nach .lang übertragen werden
     */
    public function getName(): string
    {
        return 'External Thumbnail';
    }

    /**
     * @api
     * @return list<array{label: string, name: string, type: 'float'|'int'|'media'|'select'|'string', default?: mixed, notice?: string, prefix?: string, suffix?: string, attributes?: array<string, mixed>}>
     *
     * TODO: Prüfen,ob die (engl.) Meldungen weiter im Test stehen oder nach .lang übertragen werden
     */
    public function getParams(): array
    {
        return [
            [
                'label' => 'Cache TTL (Stunden)',
                'name' => 'cache_ttl',
                'type' => 'int',
                'default' => 168,
                'notice' => 'Wie lange sollen Thumbnails gecacht werden? (Standard: 168h = 1 Woche)',
            ],
        ];
    }

    /**
     * Video-ID aus URL extrahieren.
     *
     * @api
     */
    public static function extractVideoId(string $url, string $service): ?string
    {
        if (!isset(self::SERVICES[$service])) {
            return null;
        }

        $pattern = self::SERVICES[$service]['pattern'];

        if (1 === preg_match($pattern, $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Service aus URL bestimmen.
     *
     * @api
     */
    public static function detectService(string $url): ?string
    {
        foreach (self::SERVICES as $service => $config) {
            if ((bool) preg_match($config['pattern'], $url)) {
                return $service;
            }
        }

        return null;
    }
}
