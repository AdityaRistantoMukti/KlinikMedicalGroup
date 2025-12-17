<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $facilities = [
            [
                'title' => 'Ruang Tunggu AC',
                'description' => 'Ruang tunggu nyaman dengan AC full, WiFi gratis, dan hiburan TV',
                'image_path' => 'RuangTungguAC2.jpg',
                'order' => 1,
            ],
            [
                'title' => 'Ruang Pemeriksaan 1',
                'description' => 'Ruang tunggu nyaman dengan AC full, WiFi gratis, dan hiburan TV',
                'image_path' => 'RuangPeriksa1.jpg',
                'order' => 2,
            ],
            [
                'title' => 'Ruang Pemeriksaan 2',
                'description' => 'Ruang pemeriksaan lengkap dengan peralatan medis modern dan steril',
                'image_path' => 'RuangPeriksa3.jpg',
                'order' => 3,
            ],
            [
                'title' => 'Ruang Periksa Gigi',
                'description' => 'Fasilitas dental care modern dengan teknologi terkini',
                'image_path' => 'Ruang periksa gigi.jpg',
                'order' => 4,
            ],
            [
                'title' => 'Apotek Modern',
                'description' => 'Apotek lengkap dengan obat-obatan berkualitas dan pelayanan farmasi profesional',
                'image_path' => 'Ruang obat dan ruang.jpg',
                'order' => 5,
            ],
            [
                'title' => 'Ruang Pendaftaran',
                'description' => 'Pendaftaran pasien yang mudah dan cepat dengan sistem modern',
                'image_path' => 'RuangPendaftaran1.jpg',
                'order' => 6,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::create($facility);
        }
    }
}