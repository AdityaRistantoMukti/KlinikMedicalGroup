<?php

namespace App\Livewire;

use App\Models\Service;
use Livewire\Component;

class Services extends Component
{
    public function render()
    {
        // Gunakan data dummy karena tabel services tidak ada di database
        $services = collect([
            (object) ['name' => 'BPJS', 'description' => 'Layanan kesehatan dengan BPJS untuk masyarakat Indonesia dengan akses mudah dan terjangkau.', 'price' => null],
            (object) ['name' => 'Inhealth', 'description' => 'Asuransi kesehatan Inhealth untuk perlindungan kesehatan komprehensif dan tenang.', 'price' => null],
            (object) ['name' => 'Dokter Umum', 'description' => 'Konsultasi dengan dokter umum untuk kesehatan primer dan pencegahan penyakit.', 'price' => null],
            (object) ['name' => 'Dokter Gigi', 'description' => 'Perawatan gigi dan mulut oleh dokter spesialis gigi untuk senyum sehat.', 'price' => null],
            (object) ['name' => 'Laboratorium', 'description' => 'Pemeriksaan laboratorium untuk diagnosis akurat dan pemantauan kesehatan.', 'price' => null],
        ]);
        return view('livewire.services', compact('services'));
    }
}
