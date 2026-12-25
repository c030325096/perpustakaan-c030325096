<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Ruang Baca Utama', 'description' => 'Ruang baca nyaman berkapasitas 120 kursi dengan pencahayaan alami.', 'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1200&q=80'],
            ['name' => 'Ruang Diskusi', 'description' => 'Ruang diskusi kelompok yang dapat dipesan untuk kerja tugas dan presentasi.', 'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80'],
            ['name' => 'Area Komputer', 'description' => 'Komputer akses katalog daring, jurnal elektronik, dan repositori kampus.', 'image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1200&q=80'],
        ];

        foreach ($items as $item) {
            Facility::query()->updateOrCreate(['name' => $item['name']], $item);
        }
    }
}
