<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use SimpleXMLElement;
use Throwable;

/**
 * Client server-side untuk Data Terbuka BMKG.
 * Tidak menggunakan tabel database. Respons disimpan sementara pada file cache.
 */
class BmkgPublicDataService
{
    private const FORECAST_URL = 'https://api.bmkg.go.id/publik/prakiraan-cuaca';

    private const ALERT_FEED_URL = 'https://www.bmkg.go.id/alerts/nowcast/id';

    private const EARTHQUAKE_BASE_URL = 'https://data.bmkg.go.id/DataMKG/TEWS/';

    /** Mengambil dan menormalkan prakiraan cuaca berdasarkan kode wilayah adm4. */
    public function forecast(string $adm4): array
    {
        $cacheKey = 'bmkg:public:forecast:'.$adm4;

        return Cache::store('file')->remember($cacheKey, now()->addMinutes(30), function () use ($adm4) {
            $payload = $this->fetchJson(self::FORECAST_URL.'?'.http_build_query(['adm4' => $adm4]));

            $rawDays = data_get($payload, 'data.0.cuaca');
            if (! is_array($rawDays)) {
                throw new RuntimeException('Struktur data prakiraan BMKG tidak sesuai format yang diharapkan.');
            }

            $days = [];
            foreach ($rawDays as $day) {
                if (! is_array($day)) {
                    continue;
                }

                $slots = [];
                foreach ($day as $slot) {
                    if (! is_array($slot)) {
                        continue;
                    }

                    $slots[] = [
                        'utc_datetime' => $slot['utc_datetime'] ?? null,
                        'local_datetime' => $slot['local_datetime'] ?? null,
                        'analysis_date' => $slot['analysis_date'] ?? null,
                        't' => isset($slot['t']) && is_numeric($slot['t']) ? (float) $slot['t'] : null,
                        'hu' => isset($slot['hu']) && is_numeric($slot['hu']) ? (int) $slot['hu'] : null,
                        'weather_desc' => $slot['weather_desc'] ?? null,
                        'weather_desc_en' => $slot['weather_desc_en'] ?? null,
                        'ws' => isset($slot['ws']) && is_numeric($slot['ws']) ? (float) $slot['ws'] : null,
                        'wd' => $slot['wd'] ?? null,
                        'tcc' => isset($slot['tcc']) && is_numeric($slot['tcc']) ? (int) $slot['tcc'] : null,
                        'vs_text' => $slot['vs_text'] ?? null,
                    ];
                }

                if ($slots !== []) {
                    $days[] = array_values($slots);
                }
            }

            if ($days === []) {
                throw new RuntimeException('BMKG tidak mengembalikan slot prakiraan untuk kode wilayah tersebut.');
            }

            $lokasi = $payload['lokasi'] ?? [];
            $firstSlot = $days[0][0] ?? [];
            $analysisDate = $firstSlot['analysis_date']
                ?? data_get($payload, 'data.0.analysis_date')
                ?? $payload['analysis_date']
                ?? null;

            return [
                'status' => 'success',
                'source' => 'BMKG',
                'source_url' => 'https://data.bmkg.go.id/prakiraan-cuaca/',
                'fetched_at' => now()->toIso8601String(),
                'analysis_date' => $analysisDate,
                'lokasi' => [
                    'adm1' => $lokasi['adm1'] ?? null,
                    'adm2' => $lokasi['adm2'] ?? null,
                    'adm3' => $lokasi['adm3'] ?? null,
                    'adm4' => $lokasi['adm4'] ?? $adm4,
                    'provinsi' => $lokasi['provinsi'] ?? null,
                    'kotkab' => $lokasi['kotkab'] ?? null,
                    'kecamatan' => $lokasi['kecamatan'] ?? null,
                    'desa' => $lokasi['desa'] ?? null,
                    'lat' => $lokasi['lat'] ?? null,
                    'lon' => $lokasi['lon'] ?? null,
                    'timezone' => $lokasi['timezone'] ?? null,
                ],
                // Format ini sengaja mengikuti kontrak yang sudah dipakai public.js:
                // cuaca[hari][slot] dengan 8 slot per hari.
                'cuaca' => array_values($days),
            ];
        });
    }

    /** Mengambil CAP aktif yang area-nya menyebut Jember dari RSS BMKG. */
    public function alertsForJember(): array
    {
        return Cache::store('file')->remember('bmkg:public:alerts:jember', now()->addMinutes(3), function () {
            $feedResponse = Http::timeout(15)
                ->withHeaders(['Accept' => 'application/rss+xml, application/xml, text/xml'])
                ->get(self::ALERT_FEED_URL)
                ->throw();

            $feed = $this->parseXml($feedResponse->body(), 'RSS peringatan dini BMKG');
            $feedItems = $feed->xpath('//*[local-name()="item"]') ?: [];
            $updatedAt = $this->normalizeDate(
                $this->firstXPathText($feed, '//*[local-name()="channel"]/*[local-name()="lastBuildDate"]')
            );

            $items = [];
            $detailErrors = 0;

            foreach ($feedItems as $feedItem) {
                $title = $this->childText($feedItem, 'title') ?? '';
                $description = $this->childText($feedItem, 'description') ?? '';
                $link = $this->childText($feedItem, 'link');

                // RSS BMKG berisi daftar provinsi. Lewati item yang jelas bukan Jawa Timur.
                $feedText = mb_strtolower($title.' '.$description);
                if (! str_contains($feedText, 'jawa timur') && ! str_contains($feedText, 'jatim') && ! str_contains($feedText, 'jember')) {
                    continue;
                }

                if (! $link) {
                    continue;
                }

                try {
                    $capUrl = $this->safeBmkgCapUrl($link);
                    $capResponse = Http::timeout(12)
                        ->withHeaders(['Accept' => 'application/xml, text/xml'])
                        ->get($capUrl)
                        ->throw();

                    $cap = $this->parseXml($capResponse->body(), 'CAP peringatan dini BMKG');
                    $infoNodes = $cap->xpath('//*[local-name()="info"]') ?: [];
                    $info = $this->selectIndonesianInfo($infoNodes);
                    if (! $info) {
                        continue;
                    }

                    $event = $this->childText($info, 'event') ?? $title;
                    $headline = $this->childText($info, 'headline') ?? $title;
                    $capDescription = $this->childText($info, 'description') ?? $description;
                    $effective = $this->childText($info, 'effective');
                    $expires = $this->childText($info, 'expires');
                    $severity = $this->childText($info, 'severity') ?? 'Tidak dicantumkan';
                    $web = $this->childText($info, 'web');

                    // Jangan menampilkan peringatan yang sudah kedaluwarsa sebagai peringatan aktif.
                    if ($expires && Carbon::parse($expires)->isPast()) {
                        continue;
                    }

                    $areas = [];
                    $areaNodes = $info->xpath('./*[local-name()="area"]') ?: [];
                    foreach ($areaNodes as $areaNode) {
                        $areaDescription = $this->childText($areaNode, 'areaDesc');
                        if ($areaDescription) {
                            $areas[] = trim($areaDescription);
                        }
                    }

                    $relevanceText = mb_strtolower(implode(' ', $areas).' '.$capDescription.' '.$headline);
                    if (! str_contains($relevanceText, 'jember')) {
                        continue;
                    }

                    if ($areas === []) {
                        $areas[] = 'Kabupaten Jember (rincian kecamatan tidak dicantumkan pada CAP)';
                    }

                    $identifier = $this->childText($cap, 'identifier') ?? $capUrl;
                    $items[$identifier] = [
                        'id' => $identifier,
                        'event' => $event,
                        'severity' => $severity,
                        'headline' => $headline,
                        'areas' => array_values(array_unique($areas)),
                        'effective' => $effective ? Carbon::parse($effective)->toIso8601String() : null,
                        'expires' => $expires ? Carbon::parse($expires)->toIso8601String() : null,
                        'description' => $capDescription,
                        'infographic' => $this->validHttpsUrl($web) ? $web : null,
                        'sender' => $this->childText($cap, 'sender') ?? null,
                        'source_detail' => $capUrl,
                    ];
                } catch (Throwable $exception) {
                    $detailErrors++;
                    report($exception);
                }
            }

            // Jika detail CAP gagal diambil seluruhnya, jangan mengklaim tidak ada peringatan.
            if ($items === [] && $detailErrors > 0) {
                throw new RuntimeException('Feed BMKG dapat dibaca, tetapi detail CAP gagal diperiksa. Status peringatan Jember belum dapat dipastikan.');
            }

            return [
                'status' => $items === [] ? 'empty' : 'success',
                'source' => 'BMKG',
                'source_url' => 'https://data.bmkg.go.id/peringatan-dini-cuaca/',
                'updated_at' => $updatedAt,
                'fetched_at' => now()->toIso8601String(),
                'message' => $items === []
                    ? 'Tidak ditemukan peringatan aktif yang menyebut wilayah Jember pada feed BMKG yang berhasil diperiksa.'
                    : null,
                'items' => array_values($items),
            ];
        });
    }

    public function latestEarthquake(): array
    {
        return Cache::store('file')->remember('bmkg:public:earthquake:latest', now()->addMinutes(2), function () {
            $payload = $this->fetchJson(self::EARTHQUAKE_BASE_URL.'autogempa.json');
            $raw = data_get($payload, 'Infogempa.gempa') ?? data_get($payload, 'infogempa.gempa');
            $item = is_array($raw) ? $this->normalizeEarthquake($raw) : null;

            return [
                'status' => $item ? 'success' : 'empty',
                'source' => 'BMKG',
                'source_url' => 'https://data.bmkg.go.id/gempabumi/',
                'updated_at' => $item['DateTime'] ?? null,
                'fetched_at' => now()->toIso8601String(),
                'item' => $item,
            ];
        });
    }

    public function earthquakesM5(): array
    {
        return Cache::store('file')->remember('bmkg:public:earthquake:m5', now()->addMinutes(5), function () {
            $payload = $this->fetchJson(self::EARTHQUAKE_BASE_URL.'gempaterkini.json');
            $raw = data_get($payload, 'Infogempa.gempa') ?? data_get($payload, 'infogempa.gempa') ?? [];
            $items = $this->normalizeEarthquakeList($raw);

            return [
                'status' => $items === [] ? 'empty' : 'success',
                'source' => 'BMKG',
                'source_url' => 'https://data.bmkg.go.id/gempabumi/',
                'updated_at' => $items[0]['DateTime'] ?? null,
                'fetched_at' => now()->toIso8601String(),
                'items' => array_slice($items, 0, 15),
            ];
        });
    }

    public function feltEarthquakes(): array
    {
        return Cache::store('file')->remember('bmkg:public:earthquake:felt', now()->addMinutes(5), function () {
            $payload = $this->fetchJson(self::EARTHQUAKE_BASE_URL.'gempadirasakan.json');
            $raw = data_get($payload, 'Infogempa.gempa') ?? data_get($payload, 'infogempa.gempa') ?? [];
            $items = $this->normalizeEarthquakeList($raw);

            return [
                'status' => $items === [] ? 'empty' : 'success',
                'source' => 'BMKG',
                'source_url' => 'https://data.bmkg.go.id/gempabumi/',
                'updated_at' => $items[0]['DateTime'] ?? null,
                'fetched_at' => now()->toIso8601String(),
                'items' => array_slice($items, 0, 15),
            ];
        });
    }

    private function fetchJson(string $url): array
    {
        $response = Http::timeout(15)
            ->withHeaders(['Accept' => 'application/json'])
            ->get($url)
            ->throw();

        $json = $response->json();
        if (! is_array($json)) {
            throw new RuntimeException('Respons BMKG bukan JSON yang valid.');
        }

        return $json;
    }

    private function normalizeEarthquakeList(mixed $raw): array
    {
        if (! is_array($raw)) {
            return [];
        }

        if (! array_is_list($raw)) {
            $raw = [$raw];
        }

        return array_values(array_map(
            fn (array $item) => $this->normalizeEarthquake($item),
            array_filter($raw, 'is_array')
        ));
    }

    private function normalizeEarthquake(array $item): array
    {
        return [
            'Tanggal' => $item['Tanggal'] ?? null,
            'Jam' => $item['Jam'] ?? null,
            'DateTime' => $item['DateTime'] ?? null,
            'Coordinates' => $item['Coordinates'] ?? $item['coordinates'] ?? null,
            'Lintang' => $item['Lintang'] ?? null,
            'Bujur' => $item['Bujur'] ?? null,
            'Magnitude' => $item['Magnitude'] ?? null,
            'Kedalaman' => $item['Kedalaman'] ?? null,
            'Wilayah' => $item['Wilayah'] ?? null,
            'Potensi' => $item['Potensi'] ?? null,
            'Dirasakan' => $item['Dirasakan'] ?? null,
            'Shakemap' => $item['Shakemap'] ?? null,
        ];
    }

    private function parseXml(string $contents, string $label): SimpleXMLElement
    {
        if (! function_exists('simplexml_load_string')) {
            throw new RuntimeException('Ekstensi PHP SimpleXML belum aktif. Aktifkan extension=simplexml pada php.ini.');
        }

        $previous = libxml_use_internal_errors(true);
        try {
            $xml = simplexml_load_string($contents, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOBLANKS | LIBXML_NOCDATA);
            if (! $xml instanceof SimpleXMLElement) {
                throw new RuntimeException("Tidak dapat membaca {$label}.");
            }

            return $xml;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    private function firstXPathText(SimpleXMLElement $node, string $path): ?string
    {
        $matches = $node->xpath($path) ?: [];

        return isset($matches[0]) ? trim((string) $matches[0]) : null;
    }

    private function childText(SimpleXMLElement $node, string $name): ?string
    {
        return $this->firstXPathText($node, './*[local-name()="'.$name.'"]');
    }

    /** @param array<int, SimpleXMLElement> $nodes */
    private function selectIndonesianInfo(array $nodes): ?SimpleXMLElement
    {
        if ($nodes === []) {
            return null;
        }

        foreach ($nodes as $node) {
            $language = strtolower($this->childText($node, 'language') ?? '');
            if (str_starts_with($language, 'id')) {
                return $node;
            }
        }

        return $nodes[0];
    }

    private function safeBmkgCapUrl(string $url): string
    {
        if (str_starts_with($url, '/')) {
            $url = 'https://www.bmkg.go.id'.$url;
        }

        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';
        $isBmkgHost = $host === 'bmkg.go.id' || str_ends_with($host, '.bmkg.go.id');

        if (($parts['scheme'] ?? '') !== 'https' || ! $isBmkgHost || ! str_contains($path, '/alerts/nowcast/')) {
            throw new RuntimeException('Tautan detail CAP dari feed BMKG tidak valid.');
        }

        return $url;
    }

    private function validHttpsUrl(?string $url): bool
    {
        return is_string($url)
            && filter_var($url, FILTER_VALIDATE_URL)
            && strtolower((string) parse_url($url, PHP_URL_SCHEME)) === 'https';
    }

    private function normalizeDate(?string $date): ?string
    {
        if (! $date) {
            return null;
        }

        try {
            return Carbon::parse($date)->toIso8601String();
        } catch (Throwable) {
            return null;
        }
    }
}
