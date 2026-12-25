<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Workshop Literasi Informasi Digital untuk Mahasiswa Baru',
                'slug' => 'workshop-literasi-informasi-digital-mahasiswa-baru',
                'excerpt' => 'Perpustakaan menyelenggarakan pelatihan penelusuran jurnal ilmiah dan penggunaan basis data akademik untuk angkatan 2026.',
                'body' => "Perpustakaan Pustaka Kampus menyelenggarakan Workshop Literasi Informasi Digital bagi mahasiswa baru angkatan 2026. Kegiatan ini bertujuan membekali mahasiswa dengan kemampuan menelusuri sumber ilmiah yang kredibel, memanfaatkan basis data jurnal, serta memahami etika sitasi dalam penulisan akademik.\n\nWorkshop akan dipandu oleh pustakawan dan dosen tamu dari Fakultas Ilmu Pendidikan. Peserta juga akan mendapatkan sesi praktik langsung menggunakan katalog daring dan repositori kampus.\n\nPendaftaran dibuka hingga 26 Desember 2026 melalui meja layanan lantai 1 atau tautan yang tersedia pada pengumuman resmi perpustakaan.",
                'category' => 'Kegiatan',
                'author' => 'Tim Perpustakaan',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80',
                'is_published' => true,
                'published_at' => '2026-12-24 08:00:00',
            ],
            [
                'title' => 'Penambahan Koleksi Jurnal Teknik Informatika Terbaru',
                'slug' => 'penambahan-koleksi-jurnal-teknik-informatika',
                'excerpt' => 'Sebanyak 120 judul jurnal dan e-book baru bidang teknologi informasi kini tersedia untuk mendukung riset mahasiswa.',
                'body' => "Perpustakaan menambah 120 judul koleksi baru meliputi jurnal internasional, e-book, dan buku referensi bidang teknologi informasi. Koleksi ini mencakup topik kecerdasan buatan, rekayasa perangkat lunak, keamanan siber, dan ilmu data.\n\nSeluruh koleksi telah diproses dan dapat ditelusuri melalui katalog daring. Mahasiswa juga dapat mengajukan permintaan akses e-book melalui layanan referensi.\n\nKami berharap penambahan koleksi ini dapat memperkuat dukungan riset dan pembelajaran di lingkungan kampus.",
                'category' => 'Koleksi',
                'author' => 'Tim Perpustakaan',
                'image' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1200&q=80',
                'is_published' => true,
                'published_at' => '2026-12-20 08:00:00',
            ],
            [
                'title' => 'Panduan Akses Repositori Skripsi Daring',
                'slug' => 'panduan-akses-repositori-skripsi-daring',
                'excerpt' => 'Mahasiswa tingkat akhir kini dapat mengakses panduan lengkap pemanfaatan repositori skripsi dan tugas akhir secara daring.',
                'body' => "Untuk mendukung penyelesaian studi mahasiswa tingkat akhir, perpustakaan menerbitkan panduan akses repositori skripsi daring. Panduan ini berisi langkah pencarian, filter berdasarkan program studi dan tahun, serta ketentuan akses dokumen penuh.\n\nRepositori dapat diakses menggunakan akun kampus. Jika mengalami kendala, mahasiswa dapat menghubungi petugas layanan referensi pada jam operasional.\n\nPanduan lengkap tersedia dalam format PDF di meja layanan dan halaman bantuan perpustakaan.",
                'category' => 'Layanan',
                'author' => 'Tim Perpustakaan',
                'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=1200&q=80',
                'is_published' => true,
                'published_at' => '2026-12-15 08:00:00',
            ],
        ];

        foreach ($items as $item) {
            News::query()->updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
