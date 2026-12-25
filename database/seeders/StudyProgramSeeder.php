<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Teknik Informatika', 'slug' => 'teknik-informatika', 'icon' => 'code', 'book_count' => 3420, 'description' => 'Koleksi buku dan prosiding sistem komputer, perangkat lunak, dan kecerdasan buatan.'],
            ['name' => 'Manajemen & Bisnis', 'slug' => 'manajemen-bisnis', 'icon' => 'account_balance', 'book_count' => 2890, 'description' => 'Referensi ekonomi, akuntansi, pemasaran, dan strategi bisnis.'],
            ['name' => 'Ilmu Hukum', 'slug' => 'ilmu-hukum', 'icon' => 'gavel', 'book_count' => 1760, 'description' => 'Literatur hukum, peraturan, dan yurisprudensi.'],
            ['name' => 'Ilmu Kesehatan', 'slug' => 'ilmu-kesehatan', 'icon' => 'biotech', 'book_count' => 2150, 'description' => 'Buku ajar dan jurnal klinik terbaru.'],
        ];

        foreach ($items as $item) {
            StudyProgram::query()->updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
