<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call(DoctorSeeder::class);
        $this->call(MedicineSeeder::class);
        $this->call(BoutiqueSeeder::class);
        $this->call(FacilitiesSeeder::class);
        $this->call(CertificatesSeeder::class);
        $this->call(LandingPageSettingsSeeder::class);
    }
}
