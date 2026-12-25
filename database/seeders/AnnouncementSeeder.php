<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Perpanjangan Jam Layanan Perpustakaan Selama Ujian Akhir Semester',
                'slug' => 'perpanjangan-jam-layanan-ujian-akhir-semester',
                'excerpt' => 'Layanan perpustakaan diperpanjang hingga pukul 22.00 WIB pada 5-16 Januari 2027 untuk mendukung masa ujian.',
                'body' => "Dalam rangka mendukung persiapan Ujian Akhir Semester, Perpustakaan Pustaka Kampus memperpanjang jam layanan pada tanggal 5-16 Januari 2027.\n\nSenin - Jumat: 07.30 - 22.00 WIB\nSabtu: 08.00 - 18.00 WIB\nMinggu & Libur Nasional: Tutup\n\nLayanan sirkulasi tetap mengikuti ketentuan yang berlaku. Mohon menjaga ketertiban ruang baca selama periode ujian.",
                'category' => 'Jam Layanan',
                'is_important' => true,
                'is_published' => true,
                'published_at' => '2026-12-24 08:00:00',
            ],
            [
                'title' => 'Pemeliharaan Sistem Katalog Daring',
                'slug' => 'pemeliharaan-sistem-katalog-daring',
                'excerpt' => 'Katalog daring tidak dapat diakses pada 28 Desember 2026 pukul 22.00-01.00 WIB untuk pemeliharaan sistem.',
                'body' => "Akan dilakukan pemeliharaan sistem katalog daring pada:\n\nTanggal: 28 Desember 2026\nWaktu: 22.00 - 01.00 WIB\n\nSelama proses ini, pencarian katalog dan cek ketersediaan buku mungkin tidak dapat diakses. Layanan sirkulasi di meja layanan tetap berjalan normal pada jam operasional.",
                'category' => 'Sistem',
                'is_important' => false,
                'is_published' => true,
                'published_at' => '2026-12-22 08:00:00',
            ],
            [
                'title' => 'Batas Pengembalian Buku Semester Ganjil',
                'slug' => 'batas-pengembalian-buku-semester-ganjil',
                'excerpt' => 'Pengembalian buku pinjaman semester ganjil paling lambat 30 Desember 2026 tanpa denda keterlambatan.',
                'body' => "Diberitahukan kepada seluruh pemustaka bahwa batas pengembalian buku pinjaman semester ganjil adalah 30 Desember 2026.\n\nPengembalian setelah tanggal tersebut akan dikenakan ketentuan denda sesuai peraturan perpustakaan. Perpanjangan pinjaman dapat dilakukan melalui meja layanan sebelum tanggal jatuh tempo.",
                'category' => 'Sirkulasi',
                'is_important' => false,
                'is_published' => true,
                'published_at' => '2026-12-18 08:00:00',
            ],
        ];

        foreach ($items as $item) {
            Announcement::query()->updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
