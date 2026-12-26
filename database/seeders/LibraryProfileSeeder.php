<?php

namespace Database\Seeders;

use App\Models\LibraryProfile;
use Illuminate\Database\Seeder;

class LibraryProfileSeeder extends Seeder
{
    public function run(): void
    {
        LibraryProfile::query()->updateOrCreate(
            ['id' => 1],
            [
                'hero_title' => 'Pusat Pengetahuan & Riset Akademik Kampus',
                'hero_description' => 'Jelajahi ribuan koleksi buku cetak, jurnal ilmiah, repositori tugas akhir, dan layanan ruang baca modern untuk mendukung studi dan penelitian Anda.',
                'greeting_name' => 'Dr. Ratna Sari, M.Lib.',
                'greeting_title' => 'Kepala Perpustakaan Politeknik Negeri Banjarmasin',
                'greeting_body' => 'Selamat datang di Pustaka Kampus. Perpustakaan kami berkomitmen menjadi mitra strategis dalam perjalanan belajar dan riset sivitas akademika. Melalui katalog daring ini, kami menghadirkan akses yang cepat dan mudah terhadap koleksi cetak maupun digital. Jangan ragu untuk menyampaikan usulan pengadaan buku agar koleksi kami terus tumbuh sesuai kebutuhan akademik Anda.',
                'greeting_photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=400&q=80',
                'vision' => 'Menjadi pusat sumber belajar dan informasi ilmiah berbasis teknologi yang unggul dalam mendukung tridharma perguruan tinggi di tingkat nasional pada tahun 2030.',
                'mission' => "Menyediakan koleksi referensi mutakhir yang relevan dengan seluruh program studi.\nMengembangkan layanan sirkulasi dan penelusuran katalog digital yang cepat dan inklusif.\nMeningkatkan budaya literasi informasi dan etika publikasi ilmiah bagi sivitas akademika.",
                'address' => 'Gedung Perpustakaan Pusat Lt. 1-3, Jl. Pendidikan Raya No. 45, Yogyakarta 55281',
                'phone' => '(0274) 551-209',
                'email' => 'pustaka@kampus.ac.id',
                'service_hours_weekdays' => 'Senin - Jumat: 07.30 - 20.00 WIB',
                'service_hours_saturday' => 'Sabtu: 08.00 - 15.00 WIB',
                'service_hours_sunday' => 'Minggu & Libur Nasional: Tutup',
                'instagram' => 'https://www.instagram.com',
                'youtube' => 'https://www.youtube.com',
            ]
        );
    }
}
