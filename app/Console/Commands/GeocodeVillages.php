<?php

namespace App\Console\Commands;

use App\Models\SubDistrict;
use App\Models\Village;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class GeocodeVillages extends Command
{
    protected $signature = 'villages:geocode {--force : Timpa koordinat yang sudah terisi}';

    protected $description = 'Isi center_latitude/center_longitude desa lewat Nominatim (dengan validasi jarak ke kecamatan)';

    // Batas jarak maksimum desa dari pusat kecamatannya (km)
    private const MAX_DISTANCE_KM = 15;

    public function handle(): int
    {
        $subdistricts = SubDistrict::all()->keyBy('id');

        $villages = Village::query()
            ->when(!$this->option('force'), fn ($q) => $q->whereNull('center_latitude'))
            ->orderBy('subdistrict_id')
            ->get();

        $this->info("Memproses {$villages->count()} desa (estimasi ±{$villages->count()} detik)...");

        $failed = [];

        foreach ($villages as $village) {
            $sub = $subdistricts->get($village->subdistrict_id);

            if (!$sub || $sub->center_latitude === null) {
                $failed[] = [$village->id, $village->name, 'Kecamatan/pusat kecamatan tidak ada'];
                continue;
            }

            $queries = [
                "Desa {$village->name}, Kecamatan {$sub->name}, Jember",
                "Kelurahan {$village->name}, Kecamatan {$sub->name}, Jember",
                "{$village->name}, {$sub->name}, Jember",
            ];

            $saved = false;

            foreach ($queries as $q) {
                $result = $this->search($q);
                sleep(1); // batas Nominatim: 1 request/detik

                if (!$result) {
                    continue;
                }

                $lat = (float) $result['lat'];
                $lng = (float) $result['lon'];
                $distance = $this->distanceKm(
                    $sub->center_latitude,
                    $sub->center_longitude,
                    $lat,
                    $lng
                );

                if ($distance <= self::MAX_DISTANCE_KM) {
                    $village->update([
                        'center_latitude'  => $lat,
                        'center_longitude' => $lng,
                    ]);
                    $this->line("✔ {$sub->name} › {$village->name}  ({$lat}, {$lng})");
                    $saved = true;
                    break;
                }
            }

            if (!$saved) {
                $failed[] = [$village->id, $village->name, "Tidak ditemukan / terlalu jauh dari {$sub->name}"];
                $this->warn("✘ {$sub->name} › {$village->name}");
            }
        }

        if ($failed) {
            $this->newLine();
            $this->warn('Desa yang perlu diisi manual (peta memakai fallback kecamatan):');
            $this->table(['ID', 'Desa', 'Alasan'], $failed);
        }

        $this->info('Selesai. Verifikasi hasilnya di peta sebelum dipakai produksi.');

        return self::SUCCESS;
    }

    private function search(string $query): ?array
    {
        $response = Http::withHeaders(['User-Agent' => 'SI-BPBD-Jember/1.0'])
            ->timeout(15)
            ->get('https://nominatim.openstreetmap.org/search', [
                'q'            => $query,
                'format'       => 'json',
                'limit'        => 1,
                'countrycodes' => 'id',
                // Batasi pencarian ke area Kabupaten Jember
                'viewbox'      => '113.2,-7.9,114.2,-8.5',
                'bounded'      => 1,
            ]);

        return $response->ok() ? ($response->json()[0] ?? null) : null;
    }

    // Jarak haversine (km)
    private function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return $r * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}