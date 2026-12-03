<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::query()->value('id');
        if (! $userId) {
            $this->command?->warn('NewsSeeder dilewati: belum ada user.');
            return;
        }

        $categoryId = Category::query()->value('id')
            ?? Category::create(['name' => 'Umum'])->id;

        $items = [
            ['Belajar Tanggap Bencana Sejak di Bangku Sekolah', '2026-10-20', ['#0f766e', '#134e4a'],
                'Siswa sekolah dasar dan menengah mendapat pengenalan tentang apa yang harus dilakukan ketika gempa terjadi.',
                "Materi disampaikan lewat simulasi singkat: berlindung di bawah meja, keluar dengan tertib, dan berkumpul di titik aman.\n\nGuru dan orang tua diharapkan melanjutkan kebiasaan ini melalui latihan rutin di sekolah maupun di rumah."],
            ['Siaga Musim Hujan, Kenali Risiko di Sekitar Kita', '2026-10-18', ['#1d4ed8', '#1e3a8a'],
                'Memasuki musim hujan, warga diimbau mengenali potensi banjir dan longsor di lingkungan masing-masing.',
                "Periksa saluran air di sekitar rumah, siapkan tas siaga bencana, dan pantau informasi cuaca dari sumber resmi.\n\nKoordinasikan jalur evakuasi bersama tetangga dan perangkat desa."],
            ['Latihan Evakuasi untuk Kesiapan Tim dan Relawan', '2026-10-16', ['#c2410c', '#7c2d12'],
                'BPBD menggelar latihan evakuasi untuk menguji kesiapan tim dan relawan menghadapi situasi darurat.',
                "Latihan mencakup penyelamatan korban, pendirian posko, dan koordinasi antarunit di lapangan.\n\nHasil evaluasi akan dipakai untuk menyempurnakan prosedur penanganan bencana."],
            ['Menyiapkan Logistik untuk Dukungan Kedaruratan', '2026-10-12', ['#7e22ce', '#4c1d95'],
                'Ketersediaan logistik menjadi kunci kelancaran penanganan darurat bencana di Kabupaten Jember.',
                "Gudang logistik memeriksa stok, masa kedaluwarsa, dan kelayakan peralatan secara berkala.\n\nDengan pencatatan yang rapi, distribusi bantuan dapat dilakukan lebih cepat dan tepat sasaran."],
        ];

        foreach ($items as [$title, $date, $colors, $summary, $body]) {
            $slug = Str::slug($title);

            $news = News::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $userId,
                    'category_id' => $categoryId,
                    'title' => $title,
                    'summary' => $summary,
                    'desc' => $body,
                    'published_at' => $date,
                    'status' => 'terbit',
                ]
            );

            // Buat gambar hanya jika berita ini belum punya cover
            if (! $news->files()->exists()) {
                $path = $this->makeImage($slug, $title, $colors);
                $news->files()->forceCreate(['file' => $path]);
            }
        }
    }

    /** Membuat gambar SVG sederhana di public/assets/berita, mengembalikan path relatif dari public/. */
    private function makeImage(string $slug, string $title, array $colors): string
    {
        $dir = public_path('assets/berita');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $tspans = '';
        foreach (explode("\n", wordwrap($title, 26, "\n", true)) as $i => $line) {
            $tspans .= sprintf(
                '<tspan x="100" dy="%s">%s</tspan>',
                $i === 0 ? '0' : '1.25em',
                htmlspecialchars($line, ENT_XML1)
            );
        }

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 900" width="1600" height="900">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$colors[0]}"/>
      <stop offset="1" stop-color="{$colors[1]}"/>
    </linearGradient>
  </defs>
  <rect width="1600" height="900" fill="url(#g)"/>
  <circle cx="1350" cy="170" r="260" fill="#ffffff" fill-opacity="0.07"/>
  <circle cx="1180" cy="760" r="340" fill="#ffffff" fill-opacity="0.06"/>
  <text x="100" y="430" font-family="Arial, Helvetica, sans-serif" font-size="64" font-weight="700" fill="#ffffff">{$tspans}</text>
  <text x="100" y="810" font-family="Arial, Helvetica, sans-serif" font-size="30" fill="#ffffff" fill-opacity="0.75">BPBD Kabupaten Jember</text>
</svg>
SVG;

        $filename = $slug.'.svg';
        file_put_contents($dir.DIRECTORY_SEPARATOR.$filename, $svg);

        return 'assets/berita/'.$filename;
    }
}