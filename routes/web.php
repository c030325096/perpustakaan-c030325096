<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$books = [
    [
        'slug' => 'dasar-dasar-metodologi-penelitian',
        'title' => 'Dasar-Dasar Metodologi Penelitian',
        'author' => 'Prof. Dr. Siti Aminah, M.Pd.',
        'publisher' => 'Pustaka Edukasi',
        'year' => '2023',
        'isbn' => '978-602-1234-56-7',
        'category' => 'Metodologi',
        'program' => 'Umum',
        'call_number' => '001.42 AMI d',
        'location' => 'Lantai 2 - Rak Referensi Umum',
        'stock' => 5,
        'total' => 8,
        'status' => 'Tersedia',
        'cover' => 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=800&q=80',
        'synopsis' => 'Buku ini membahas fondasi metodologi penelitian ilmiah secara sistematis, mulai dari perumusan masalah, penyusunan landasan teori, pemilihan desain penelitian kualitatif dan kuantitatif, hingga teknik penulisan laporan akademik. Dilengkapi contoh studi kasus dari berbagai disiplin ilmu untuk membantu mahasiswa menyiapkan skripsi dan karya ilmiah dengan percaya diri.',
        'subjects' => ['Metode Penelitian', 'Penulisan Ilmiah', 'Skripsi'],
    ],
    [
        'slug' => 'algoritma-dan-struktur-data',
        'title' => 'Algoritma dan Struktur Data',
        'author' => 'Budi Santoso, M.Kom.',
        'publisher' => 'Informatika Press',
        'year' => '2024',
        'isbn' => '978-602-9876-54-3',
        'category' => 'Teknologi',
        'program' => 'Teknik Informatika',
        'call_number' => '005.1 SAN a',
        'location' => 'Lantai 3 - Rak Teknologi Informasi',
        'stock' => 3,
        'total' => 6,
        'status' => 'Tersedia',
        'cover' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=800&q=80',
        'synopsis' => 'Panduan praktis memahami algoritma fundamental dan struktur data modern. Materi mencakup kompleksitas waktu, array, linked list, stack, queue, tree, graph, sorting, dan searching dengan contoh implementasi yang mudah diikuti untuk kebutuhan perkuliahan dan pengembangan perangkat lunak.',
        'subjects' => ['Algoritma', 'Struktur Data', 'Pemrograman'],
    ],
    [
        'slug' => 'pengantar-ilmu-ekonomi',
        'title' => 'Pengantar Ilmu Ekonomi',
        'author' => 'Dr. Rina Wijaya, S.E., M.M.',
        'publisher' => 'Nusantara Business',
        'year' => '2022',
        'isbn' => '978-602-3344-21-0',
        'category' => 'Ekonomi',
        'program' => 'Manajemen',
        'call_number' => '330 WIJ p',
        'location' => 'Lantai 2 - Rak Ekonomi & Bisnis',
        'stock' => 0,
        'total' => 4,
        'status' => 'Dipinjam',
        'cover' => 'https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=800&q=80',
        'synopsis' => 'Membahas konsep dasar ekonomi mikro dan makro dengan bahasa yang ringkas dan relevan dengan konteks Indonesia. Cocok untuk mahasiswa semester awal yang ingin memahami perilaku konsumen, pasar, kebijakan fiskal, dan dinamika perekonomian modern.',
        'subjects' => ['Ekonomi Mikro', 'Ekonomi Makro', 'Bisnis'],
    ],
    [
        'slug' => 'sistem-basis-data',
        'title' => 'Sistem Basis Data',
        'author' => 'Andi Pratama, M.T.',
        'publisher' => 'Informatika Press',
        'year' => '2023',
        'isbn' => '978-602-7788-90-1',
        'category' => 'Teknologi',
        'program' => 'Teknik Informatika',
        'call_number' => '005.74 PRA s',
        'location' => 'Lantai 3 - Rak Teknologi Informasi',
        'stock' => 4,
        'total' => 5,
        'status' => 'Tersedia',
        'cover' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80',
        'synopsis' => 'Mengenalkan konsep perancangan basis data relasional, normalisasi, SQL, transaksi, hingga dasar pengelolaan data modern. Disertai studi kasus perancangan sistem informasi kampus untuk memperkuat pemahaman praktik.',
        'subjects' => ['Basis Data', 'SQL', 'Sistem Informasi'],
    ],
    [
        'slug' => 'manajemen-pemasaran-modern',
        'title' => 'Manajemen Pemasaran Modern',
        'author' => 'Dewi Lestari, M.M.',
        'publisher' => 'Nusantara Business',
        'year' => '2024',
        'isbn' => '978-602-5511-22-8',
        'category' => 'Ekonomi',
        'program' => 'Manajemen',
        'call_number' => '658.8 LES m',
        'location' => 'Lantai 2 - Rak Ekonomi & Bisnis',
        'stock' => 2,
        'total' => 3,
        'status' => 'Tersedia',
        'cover' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80',
        'synopsis' => 'Membahas strategi pemasaran di era digital, perilaku konsumen, branding, dan pemanfaatan kanal daring. Buku ini relevan untuk mahasiswa manajemen dan pelaku usaha pemula.',
        'subjects' => ['Pemasaran', 'Branding', 'Bisnis Digital'],
    ],
    [
        'slug' => 'pengantar-hukum-indonesia',
        'title' => 'Pengantar Hukum Indonesia',
        'author' => 'Dr. H. M. Yusuf, S.H., M.H.',
        'publisher' => 'Cakra Hukum',
        'year' => '2021',
        'isbn' => '978-602-4400-11-5',
        'category' => 'Hukum',
        'program' => 'Ilmu Hukum',
        'call_number' => '340 YUS p',
        'location' => 'Lantai 2 - Rak Hukum & Sosial',
        'stock' => 6,
        'total' => 6,
        'status' => 'Tersedia',
        'cover' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=800&q=80',
        'synopsis' => 'Pengantar komprehensif mengenai sistem hukum Indonesia, sumber hukum, lembaga peradilan, dan dasar-dasar hukum perdata serta pidana untuk mahasiswa baru.',
        'subjects' => ['Hukum', 'Hukum Indonesia', 'Peradilan'],
    ],
];

$news = [
    [
        'slug' => 'workshop-literasi-informasi-digital-mahasiswa-baru',
        'title' => 'Workshop Literasi Informasi Digital untuk Mahasiswa Baru',
        'excerpt' => 'Perpustakaan menyelenggarakan pelatihan penelusuran jurnal ilmiah dan penggunaan basis data akademik untuk angkatan 2026.',
        'body' => "Perpustakaan Pustaka Kampus menyelenggarakan Workshop Literasi Informasi Digital bagi mahasiswa baru angkatan 2026. Kegiatan ini bertujuan membekali mahasiswa dengan kemampuan menelusuri sumber ilmiah yang kredibel, memanfaatkan basis data jurnal, serta memahami etika sitasi dalam penulisan akademik.\n\nWorkshop akan dipandu oleh pustakawan dan dosen tamu dari Fakultas Ilmu Pendidikan. Peserta juga akan mendapatkan sesi praktik langsung menggunakan katalog daring dan repositori kampus.\n\nPendaftaran dibuka hingga 26 Desember 2026 melalui meja layanan lantai 1 atau tautan yang tersedia pada pengumuman resmi perpustakaan.",
        'category' => 'Kegiatan',
        'author' => 'Tim Perpustakaan',
        'published_at' => '24 Des 2026',
        'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80',
    ],
    [
        'slug' => 'penambahan-koleksi-jurnal-teknik-informatika',
        'title' => 'Penambahan Koleksi Jurnal Teknik Informatika Terbaru',
        'excerpt' => 'Sebanyak 120 judul jurnal dan e-book baru bidang teknologi informasi kini tersedia untuk mendukung riset mahasiswa.',
        'body' => "Perpustakaan menambah 120 judul koleksi baru meliputi jurnal internasional, e-book, dan buku referensi bidang teknologi informasi. Koleksi ini mencakup topik kecerdasan buatan, rekayasa perangkat lunak, keamanan siber, dan ilmu data.\n\nSeluruh koleksi telah diproses dan dapat ditelusuri melalui katalog daring. Mahasiswa juga dapat mengajukan permintaan akses e-book melalui layanan referensi.\n\nKami berharap penambahan koleksi ini dapat memperkuat dukungan riset dan pembelajaran di lingkungan kampus.",
        'category' => 'Koleksi',
        'author' => 'Tim Perpustakaan',
        'published_at' => '20 Des 2026',
        'image' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1200&q=80',
    ],
    [
        'slug' => 'panduan-akses-repositori-skripsi-daring',
        'title' => 'Panduan Akses Repositori Skripsi Daring',
        'excerpt' => 'Mahasiswa tingkat akhir kini dapat mengakses panduan lengkap pemanfaatan repositori skripsi dan tugas akhir secara daring.',
        'body' => "Untuk mendukung penyelesaian studi mahasiswa tingkat akhir, perpustakaan menerbitkan panduan akses repositori skripsi daring. Panduan ini berisi langkah pencarian, filter berdasarkan program studi dan tahun, serta ketentuan akses dokumen penuh.\n\nRepositori dapat diakses menggunakan akun kampus. Jika mengalami kendala, mahasiswa dapat menghubungi petugas layanan referensi pada jam operasional.\n\nPanduan lengkap tersedia dalam format PDF di meja layanan dan halaman bantuan perpustakaan.",
        'category' => 'Layanan',
        'author' => 'Tim Perpustakaan',
        'published_at' => '15 Des 2026',
        'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=1200&q=80',
    ],
];

$announcements = [
    [
        'slug' => 'perpanjangan-jam-layanan-ujian-akhir-semester',
        'title' => 'Perpanjangan Jam Layanan Perpustakaan Selama Ujian Akhir Semester',
        'excerpt' => 'Layanan perpustakaan diperpanjang hingga pukul 22.00 WIB pada 5-16 Januari 2027 untuk mendukung masa ujian.',
        'body' => "Dalam rangka mendukung persiapan Ujian Akhir Semester, Perpustakaan Pustaka Kampus memperpanjang jam layanan pada tanggal 5-16 Januari 2027.\n\nSenin - Jumat: 07.30 - 22.00 WIB\nSabtu: 08.00 - 18.00 WIB\nMinggu & Libur Nasional: Tutup\n\nLayanan sirkulasi tetap mengikuti ketentuan yang berlaku. Mohon menjaga ketertiban ruang baca selama periode ujian.",
        'category' => 'Jam Layanan',
        'important' => true,
        'published_at' => '24 Des 2026',
    ],
    [
        'slug' => 'pemeliharaan-sistem-katalog-daring',
        'title' => 'Pemeliharaan Sistem Katalog Daring',
        'excerpt' => 'Katalog daring tidak dapat diakses pada 28 Desember 2026 pukul 22.00-01.00 WIB untuk pemeliharaan sistem.',
        'body' => "Akan dilakukan pemeliharaan sistem katalog daring pada:\n\nTanggal: 28 Desember 2026\nWaktu: 22.00 - 01.00 WIB\n\nSelama proses ini, pencarian katalog dan cek ketersediaan buku mungkin tidak dapat diakses. Layanan sirkulasi di meja layanan tetap berjalan normal pada jam operasional.",
        'category' => 'Sistem',
        'important' => false,
        'published_at' => '22 Des 2026',
    ],
    [
        'slug' => 'batas-pengembalian-buku-semester-ganjil',
        'title' => 'Batas Pengembalian Buku Semester Ganjil',
        'excerpt' => 'Pengembalian buku pinjaman semester ganjil paling lambat 30 Desember 2026 tanpa denda keterlambatan.',
        'body' => "Diberitahukan kepada seluruh pemustaka bahwa batas pengembalian buku pinjaman semester ganjil adalah 30 Desember 2026.\n\nPengembalian setelah tanggal tersebut akan dikenakan ketentuan denda sesuai peraturan perpustakaan. Perpanjangan pinjaman dapat dilakukan melalui meja layanan sebelum tanggal jatuh tempo.",
        'category' => 'Sirkulasi',
        'important' => false,
        'published_at' => '18 Des 2026',
    ],
];

Route::get('/', function () use ($books, $news, $announcements) {
    return view('public.home', [
        'featuredBooks' => array_slice($books, 0, 4),
        'latestNews' => array_slice($news, 0, 3),
        'latestAnnouncements' => array_slice($announcements, 0, 3),
    ]);
})->name('home');

Route::get('/katalog', function (Request $request) use ($books) {
    $q = trim((string) $request->query('q', ''));
    $category = (string) $request->query('kategori', 'Semua');
    $filtered = array_values(array_filter($books, function ($book) use ($q, $category) {
        $matchCategory = $category === 'Semua' || $category === '' || $book['category'] === $category;
        $haystack = strtolower($book['title'].' '.$book['author'].' '.$book['isbn'].' '.$book['category']);
        $matchQuery = $q === '' || str_contains($haystack, strtolower($q));
        return $matchCategory && $matchQuery;
    }));
    $categories = array_values(array_unique(array_merge(['Semua'], array_map(fn ($b) => $b['category'], $books))));
    return view('public.catalog.index', [
        'books' => $filtered,
        'categories' => $categories,
        'activeCategory' => $category ?: 'Semua',
        'q' => $q,
        'total' => count($books),
    ]);
})->name('catalog.index');

Route::get('/katalog/{slug}', function (string $slug) use ($books) {
    $book = collect($books)->firstWhere('slug', $slug);
    abort_unless($book, 404);
    $related = array_slice(array_values(array_filter($books, fn ($b) => $b['slug'] !== $slug && $b['category'] === $book['category'])), 0, 3);
    if (count($related) < 2) {
        $related = array_slice(array_values(array_filter($books, fn ($b) => $b['slug'] !== $slug)), 0, 3);
    }
    return view('public.catalog.show', ['book' => $book, 'relatedBooks' => $related]);
})->name('catalog.show');

Route::get('/berita', function () use ($news) {
    return view('public.news.index', ['news' => $news]);
})->name('news.index');

Route::get('/berita/{slug}', function (string $slug) use ($news) {
    $item = collect($news)->firstWhere('slug', $slug);
    abort_unless($item, 404);
    $others = array_values(array_filter($news, fn ($n) => $n['slug'] !== $slug));
    return view('public.news.show', ['item' => $item, 'others' => array_slice($others, 0, 2)]);
})->name('news.show');

Route::get('/pengumuman', function () use ($announcements) {
    return view('public.announcements.index', ['announcements' => $announcements]);
})->name('announcements.index');

Route::get('/pengumuman/{slug}', function (string $slug) use ($announcements) {
    $item = collect($announcements)->firstWhere('slug', $slug);
    abort_unless($item, 404);
    $others = array_values(array_filter($announcements, fn ($n) => $n['slug'] !== $slug));
    return view('public.announcements.show', ['item' => $item, 'others' => array_slice($others, 0, 2)]);
})->name('announcements.show');

Route::get('/usulan-buku', function () {
    return view('public.suggestions.create');
})->name('suggestions.create');

Route::post('/usulan-buku', function (Request $request) {
    $request->validate([
        'nama' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email'],
        'prodi' => ['required', 'string', 'max:100'],
        'kategori' => ['required', 'string', 'max:100'],
        'judul' => ['required', 'string', 'max:200'],
        'penulis' => ['required', 'string', 'max:150'],
        'alasan' => ['required', 'string', 'max:1000'],
        'tahun' => ['nullable', 'string', 'max:4'],
        'isbn' => ['nullable', 'string', 'max:50'],
    ]);
    return back()->with('success', 'Usulan buku berhasil dikirim. Terima kasih, tim perpustakaan akan meninjau usulan Anda.');
})->name('suggestions.store');
