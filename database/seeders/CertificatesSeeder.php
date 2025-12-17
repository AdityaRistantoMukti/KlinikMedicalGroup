<?php

namespace Database\Seeders;

use App\Models\Certificate;
use Illuminate\Database\Seeder;

class CertificatesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $certificates = [
            [
                'title' => 'BPJS - FKTP Unggul 2019 ',
                'description' => 'Sertifikat dari BPJS Kesehatan untuk layanan kesehatan berkualitas tinggi',
                'image_path' => 'FKTPUnggul2019.png',
                'order' => 1,
            ],
            [
                'title' => 'Mandiri - Top 10 Provider',
                'description' => 'Penghargaan dari Mandiri Inhealth untuk pelayanan kesehatan terbaik di daerah',
                'image_path' => 'Top10_Provider',
                'order' => 2,
            ],
            [
                'title' => 'Mandiri - Top 10 Provider',
                'description' => 'Penghargaan dari Mandiri Inhealth untuk pelayanan kesehatan terbaik di daerah',
                'image_path' => 'Top10_Provider',
                'order' => 2,
            ],  
            [
                'title' => 'Mandiri - Top 10 Provider',
                'description' => 'Penghargaan dari Mandiri Inhealth untuk pelayanan kesehatan terbaik di daerah',
                'image_path' => 'Top10_Provider',
                'order' => 2,
            ],
        ];

        foreach ($certificates as $certificate) {
            Certificate::create($certificate);
        }
    }
}