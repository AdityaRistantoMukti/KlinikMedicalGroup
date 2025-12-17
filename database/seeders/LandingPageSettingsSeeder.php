<?php

namespace Database\Seeders;

use App\Models\LandingPageSettings;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LandingPageSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LandingPageSettings::create([
            'navbar' => [
                'brand_text' => 'Klinik Medical Group',
                'logo_path' => 'storage/assets/fasilitas/LOGO.jpg',
                'menu_items' => [
                    ['text' => 'Profile', 'href' => 'profile'],
                    ['text' => 'Fasilitas', 'href' => 'fasilitas'],
                    ['text' => 'Sertifikat', 'href' => 'sertifikat'],
                    ['text' => 'Pelayanan', 'href' => 'services'],
                    ['text' => 'Dokter', 'href' => 'doctors'],
                    ['text' => 'Obat', 'href' => 'medicines'],
                    ['text' => 'Butik', 'href' => 'boutique'],
                ],
            ],
            'hero' => [
                'badge' => 'Pusat Kesehatan Modern',
                'title' => 'Klinik Medical Group',
                'subtitle' => 'Kesehatan Anda Prioritas Kami',
                'description' => 'Pusat kesehatan modern dengan layanan medis berkualitas tinggi, tim dokter profesional, dan pendekatan holistik untuk kesejahteraan Anda.',
                'buttons' => [
                    ['text' => 'Jelajahi Layanan', 'href' => 'services', 'type' => 'active'],
                    ['text' => 'Tim Dokter Kami', 'href' => 'doctors', 'type' => 'hover'],
                ],
                'image_path' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80',
                'floating_elements' => [
                    ['text' => '24/7 Available', 'subtext' => 'Emergency Care'],
                    ['text' => '100%', 'subtext' => 'Profesional Dokter'],
                ],
            ],
            'stats' => [
                [
                    'number' => '500+',
                    'text' => 'Pasien Puas',
                    'icon' => 'users',
                ],
                [
                    'number' => '15+',
                    'text' => 'Dokter Ahli',
                    'icon' => 'user',
                ],
                [
                    'number' => '24/7',
                    'text' => 'Layanan 24 Jam',
                    'icon' => 'clock',
                ],
            ],
            'profile' => [
                'text' => 'Klinik Sehat adalah pusat kesehatan modern yang berkomitmen untuk memberikan layanan medis berkualitas tinggi dengan pendekatan holistik. Kami memiliki tim dokter profesional dan fasilitas terkini untuk memastikan kesejahteraan pasien kami.',
                'image_path' => 'storage/assets/fasilitas/TAMPAK LUAR.jpg',
                'description' => 'Dengan pengalaman bertahun-tahun, Klinik Sehat telah menjadi pilihan utama masyarakat dalam menjaga kesehatan dan mengatasi berbagai masalah kesehatan dengan solusi yang efektif dan efisien.',
            ],
            'facilities_header' => [
                'badge' => 'Fasilitas Terkini',
                'title' => 'Fasilitas Kami',
                'description' => 'Jelajahi fasilitas modern dan lengkap yang dirancang khusus untuk kenyamanan dan kesehatan Anda',
            ],
            'certificates_header' => [
                'badge' => '🏆 Sertifikat & Akreditasi',
                'title' => 'Penghargaan & Sertifikasi',
                'description' => 'Berbagai sertifikat dan penghargaan yang membuktikan komitmen kami terhadap kualitas layanan kesehatan terbaik',
            ],
            'services' => [
                [
                    'title' => 'Konsultasi Umum',
                    'description' => 'Layanan konsultasi kesehatan umum untuk semua keluarga.',
                    'icon' => 'stethoscope',
                    'color' => 'primary',
                ],
                [
                    'title' => 'Pemeriksaan Khusus',
                    'description' => 'Pemeriksaan kesehatan spesialis sesuai kebutuhan.',
                    'icon' => 'clipboard-list',
                    'color' => 'secondary',
                ],
                [
                    'title' => 'Vaksinasi',
                    'description' => 'Layanan vaksinasi untuk mencegah berbagai penyakit.',
                    'icon' => 'syringe',
                    'color' => 'green',
                ],
            ],
            'footer' => [
                'profile_title' => 'Klinik Sehat',
                'profile_desc' => 'Pusat kesehatan modern dengan layanan medis berkualitas dan pendekatan holistik untuk kesejahteraan Anda.',
                'social_media' => [
                    ['platform' => 'twitter', 'url' => '#'],
                    ['platform' => 'facebook', 'url' => '#'],
                    ['platform' => 'linkedin', 'url' => '#'],
                ],
                'services_list' => [
                    'Konsultasi Umum',
                    'Pemeriksaan Khusus',
                    'Vaksinasi',
                    'Terapi Holistik',
                ],
                'contacts' => [
                    ['type' => 'address', 'value' => 'Jl. Kesehatan No. 123, Jakarta Selatan'],
                    ['type' => 'phone', 'value' => '021-1234-5678'],
                    ['type' => 'email', 'value' => 'info@kliniksehat.com'],
                    ['type' => 'time', 'value' => '24 Jam'],
                ],
            ],
        ]);
    }
}