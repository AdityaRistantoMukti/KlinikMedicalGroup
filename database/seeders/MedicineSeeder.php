<?php

namespace Database\Seeders;

use App\Models\Medicine;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Medicine::create([
            'name' => 'Paracetamol',
            'description' => 'Obat untuk mengurangi demam dan nyeri.',
            'price' => 5000,
            'stock' => 50,
        ]);

        Medicine::create([
            'name' => 'Vitamin C',
            'description' => 'Suplemen vitamin untuk meningkatkan daya tahan tubuh.',
            'price' => 15000,
            'stock' => 30,
        ]);

        Medicine::create([
            'name' => 'Antibiotik',
            'description' => 'Obat antibiotik untuk infeksi bakteri.',
            'price' => 25000,
            'stock' => 20,
        ]);
    }
}