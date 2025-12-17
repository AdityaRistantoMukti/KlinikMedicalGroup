<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Doctor::create([
            'nama' => 'Dr. Ahmad Santoso',
            'spesialisasi' => 'Spesialis Jantung',
            'jadwal' => 'Senin - Jumat: 08:00 - 16:00',
            'deskripsi' => 'Dokter spesialis jantung dengan pengalaman 10 tahun.',
        ]);

        \App\Models\Doctor::create([
            'nama' => 'Dr. Siti Nurhaliza',
            'spesialisasi' => 'Spesialis Anak',
            'jadwal' => 'Selasa - Sabtu: 09:00 - 17:00',
            'deskripsi' => 'Dokter spesialis anak yang ramah dan berpengalaman.',
        ]);

        \App\Models\Doctor::create([
            'nama' => 'Dr. Budi Prasetyo',
            'spesialisasi' => 'Spesialis Umum',
            'jadwal' => 'Senin - Sabtu: 07:00 - 15:00',
            'deskripsi' => 'Dokter umum yang siap membantu kesehatan keluarga Anda.',
        ]);

        \App\Models\Doctor::create([
            'nama' => 'Dr. Maya Sari',
            'spesialisasi' => 'Spesialis Kulit',
            'jadwal' => 'Rabu - Jumat: 13:00 - 19:00',
            'deskripsi' => 'Dokter spesialis kulit dengan keahlian dermatologi.',
        ]);

        \App\Models\Doctor::create([
            'nama' => 'Dr. Rudi Hartono',
            'spesialisasi' => 'Spesialis Mata',
            'jadwal' => 'Selasa - Kamis: 11:00 - 17:00',
            'deskripsi' => 'Dokter spesialis mata dengan keahlian oftalmologi.',
        ]);
    }
}