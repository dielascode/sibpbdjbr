<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'question'   => 'Bagaimana cara melaporkan kejadian bencana secara online?',
                'answer'     => 'Anda dapat melaporkan kejadian bencana melalui portal ini dengan menekan tombol "Lapor Bencana Sekarang", atau menghubungi Pusdalops PB di 0812-4948-243. Pastikan menyertakan lokasi, jenis bencana, dan kondisi korban.',
                'sort_order' => 1,
                'is_active'  => true,
            ],
            [
                'question'   => 'Di mana saya bisa melihat peta rawan bencana dan info cuaca terbaru?',
                'answer'     => 'Peta rawan bencana tersedia di menu Informasi > Peta Kerawanan. Untuk informasi cuaca, akses InaTEWS BMKG melalui tautan yang tersedia di halaman ini.',
                'sort_order' => 2,
                'is_active'  => true,
            ],
            [
                'question'   => 'Bagaimana cara mendaftar sebagai relawan tanggap darurat BPBD Jember?',
                'answer'     => 'Pendaftaran relawan dilakukan melalui menu Layanan > Pendaftaran Relawan. Isi formulir secara lengkap dan tunggu verifikasi dari tim BPBD Jember.',
                'sort_order' => 3,
                'is_active'  => true,
            ],
            [
                'question'   => 'Apakah tersedia layanan bantuan logistik untuk desa atau komunitas terdampak?',
                'answer'     => 'Ya. BPBD Jember menyediakan layanan bantuan logistik darurat. Pengajuan melalui menu Layanan > Permohonan Bantuan atau hubungi Pusdalops PB.',
                'sort_order' => 4,
                'is_active'  => true,
            ],
            [
                'question'   => 'Bagaimana menghubungi Pusdalops PB jika terjadi situasi darurat?',
                'answer'     => 'Pusdalops PB Jember siaga 24 jam, 7 hari seminggu. Hubungi via WhatsApp / Telepon: 0812-4948-243 atau nomor darurat nasional 112.',
                'sort_order' => 5,
                'is_active'  => true,
            ],
        ];

        foreach ($items as $item) {
            Faq::firstOrCreate(
                ['question' => $item['question']],
                $item
            );
        }
    }
}
