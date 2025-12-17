<?php

namespace Database\Seeders;

use App\Models\Boutique;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BoutiqueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Boutique::create([
            'name' => 'Masker Medis',
            'description' => 'Masker medis berkualitas tinggi untuk perlindungan kesehatan.',
            'price' => 50000,
            'category' => 'Perlengkapan',
        ]);

        Boutique::create([
            'name' => 'Suplemen Vitamin',
            'description' => 'Suplemen vitamin lengkap untuk kesehatan optimal.',
            'price' => 75000,
            'category' => 'Suplemen',
        ]);

        Boutique::create([
            'name' => 'Alat Ukur Tekanan Darah',
            'description' => 'Alat ukur tekanan darah digital akurat.',
            'price' => 150000,
            'category' => 'Alat Kesehatan',
        ]);
    }
}