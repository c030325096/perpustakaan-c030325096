<x-public-layout title="Beranda">
    <section class="bg-primary text-on-primary">
        <div class="mx-auto grid max-w-[1280px] grid-cols-1 items-center gap-8 px-4 py-12 sm:px-6 lg:grid-cols-12 lg:gap-8 lg:py-14">
            <div class="flex flex-col gap-6 lg:col-span-6">
                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-primary-container/30 bg-surface-lowest/10 px-3 py-1 font-label text-[12px] font-semibold text-primary-container">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">school</span>
                    Politeknik Negeri Banjarmasin
                </span>
                <h1 class="font-display text-[30px] font-extrabold leading-[38px] tracking-[-0.25px] text-balance lg:text-[44px] lg:leading-[52px] lg:tracking-[-0.5px]">
                    Pusat Pengetahuan &amp; Riset Akademik Kampus
                </h1>
                <p class="max-w-prose font-body text-[16px] leading-[26px] text-primary-container text-pretty">
                    Jelajahi ribuan koleksi buku cetak, jurnal ilmiah, repositori tugas akhir, dan layanan ruang baca modern untuk mendukung studi dan penelitian Anda.
                </p>
                <form action="{{ route('catalog.index') }}" method="GET" class="flex flex-wrap items-center gap-2 rounded-xl border border-primary-container/30 bg-surface-lowest p-1.5 shadow-md">
                    <span class="material-symbols-outlined shrink-0 pl-2 text-on-surface-variant" aria-hidden="true">search</span>
                    <label for="hero-q" class="sr-only">Cari koleksi buku</label>
                    <input id="hero-q" type="search" name="q" placeholder="Cari judul buku, penulis, atau ISBN..." class="min-h-[44px] min-w-0 flex-1 border-0 bg-transparent px-1 font-body text-[14px] text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:ring-0">
                    <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center gap-1 rounded-lg bg-secondary px-5 font-label text-[14px] font-semibold text-on-secondary shadow-sm transition hover:opacity-95 sm:w-auto">
                        <span>Cari Buku</span>
                    </button>
                </form>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('catalog.index') }}" class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg border border-primary-container/40 px-4 font-label text-[14px] font-semibold text-on-primary transition hover:bg-surface-lowest/10">
                        <span>Lihat Semua Katalog</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('suggestions.create') }}" class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg border border-primary-container/40 px-4 font-label text-[14px] font-semibold text-on-primary transition hover:bg-surface-lowest/10">
                        <span>Usulkan Buku</span>
                    </a>
                </div>
                <div class="grid grid-cols-3 gap-3 border-t border-primary-container/20 pt-5">
                    <div><p class="font-headline text-[22px] font-bold lg:text-[26px]">14.280</p><p class="font-label text-[12px] text-primary-container">Koleksi Buku</p></div>
                    <div><p class="font-headline text-[22px] font-bold lg:text-[26px]">320</p><p class="font-label text-[12px] text-primary-container">Jurnal Aktif</p></div>
                    <div><p class="font-headline text-[22px] font-bold lg:text-[26px]">120</p><p class="font-label text-[12px] text-primary-container">Kursi Baca</p></div>
                </div>
            </div>
            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-2xl border border-primary-container/20 shadow-md">
                    <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1200&q=80" alt="Ruang baca Perpustakaan Pustaka Kampus" class="h-[240px] w-full object-cover sm:h-[320px] lg:h-[400px]" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface-container-low">
        <div class="mx-auto max-w-[1280px] px-4 py-14 sm:px-6">
            <div class="flex flex-col gap-6 rounded-xl border border-outline-variant bg-surface-lowest p-6 shadow-sm md:flex-row md:items-center md:gap-8 md:p-8">
                <div class="flex items-center gap-4 md:shrink-0">
                    <img src="{{ \App\Support\MediaUrl::resolve($profile?->greeting_photo) ?? 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=400&q=80' }}" alt="{{ $profile?->greeting_name ?: 'Dr. Ratna Sari, M.Lib.' }}" class="h-24 w-24 rounded-lg object-cover ring-2 ring-primary-container sm:h-28 sm:w-28" loading="lazy">
                </div>
                <div class="flex flex-col gap-3">
                    <span class="font-label text-[12px] font-semibold uppercase tracking-[0.08em] text-secondary">Sambutan</span>
                    <h2 class="font-headline text-[24px] font-bold leading-[32px] text-on-surface">{{ $profile?->greeting_name ?: 'Dr. Ratna Sari, M.Lib.' }}</h2>
                    <p class="font-label text-[14px] font-semibold text-on-surface-variant">{{ $profile?->greeting_title ?: 'Kepala Perpustakaan Politeknik Negeri Banjarmasin' }}</p>
                    <p class="max-w-prose font-body text-[14px] leading-[22px] text-on-surface-variant">{{ $profile?->greeting_body ?: 'Selamat datang di Pustaka Kampus. Perpustakaan kami berkomitmen menjadi mitra strategis dalam perjalanan belajar dan riset sivitas akademika. Melalui katalog daring ini, kami menghadirkan akses yang cepat dan mudah terhadap koleksi cetak maupun digital. Jangan ragu untuk menyampaikan usulan pengadaan buku agar koleksi kami terus tumbuh sesuai kebutuhan akademik Anda.' }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-8 px-4 py-14 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <h2 class="font-headline text-[24px] font-bold leading-[32px] text-on-surface">Berita Terbaru</h2>
                    <p class="font-body text-[14px] text-on-surface-variant">Informasi kegiatan dan pembaruan koleksi perpustakaan.</p>
                </div>
                <a href="{{ route('news.index') }}" class="inline-flex min-h-[44px] items-center gap-1 font-label text-[14px] font-semibold text-secondary hover:underline">
                    Lihat Semua Berita <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($latestNews as $item)
                    <article class="flex flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface-lowest shadow-sm transition hover:border-secondary">
                        <a href="{{ route('news.show', $item->slug) }}" class="block overflow-hidden">
                            <img src="{{ \App\Support\MediaUrl::resolve($item->image) }}" alt="{{ $item->title }}" class="h-44 w-full object-cover" loading="lazy">
                        </a>
                        <div class="flex flex-1 flex-col gap-3 p-5">
                            <div class="flex items-center gap-2 font-label text-[12px] font-semibold text-on-surface-variant">
                                <span class="rounded-full bg-primary-container px-2.5 py-0.5 text-on-primary-container">{{ $item->category }}</span>
                                <span aria-hidden="true">&bull;</span>
                                <span>{{ $item->published_at?->translatedFormat('d M Y') }}</span>
                            </div>
                            <h3 class="font-headline text-[18px] font-bold leading-[26px]">
                                <a href="{{ route('news.show', $item->slug) }}" class="text-on-surface hover:text-primary">{{ $item->title }}</a>
                            </h3>
                            <p class="flex-1 font-body text-[14px] leading-[22px] text-on-surface-variant">{{ $item->excerpt }}</p>
                            <a href="{{ route('news.show', $item->slug) }}" class="inline-flex min-h-[44px] items-center gap-1 font-label text-[14px] font-semibold text-secondary hover:underline">Baca Selengkapnya <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-surface-container-low">
        <div class="mx-auto max-w-[1280px] px-4 py-14 sm:px-6">
            <h2 class="font-headline text-[24px] font-bold leading-[32px] text-on-surface">Visi &amp; Misi Perpustakaan</h2>
            <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                <article class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface-lowest p-6 shadow-sm">
                    <div class="flex items-center gap-2"><span class="material-symbols-outlined text-primary" aria-hidden="true">visibility</span><h3 class="font-headline text-[20px] font-bold text-primary">Visi</h3></div>
                    <p class="font-body text-[16px] leading-[26px] text-on-surface">Menjadi pusat sumber belajar dan informasi ilmiah berbasis teknologi yang unggul dalam mendukung tridharma perguruan tinggi di tingkat nasional pada tahun 2030.</p>
                </article>
                <article class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface-lowest p-6 shadow-sm">
                    <div class="flex items-center gap-2"><span class="material-symbols-outlined text-secondary" aria-hidden="true">flag</span><h3 class="font-headline text-[20px] font-bold text-secondary">Misi</h3></div>
                    <ul class="list-disc space-y-2 pl-5 font-body text-[14px] leading-[22px] text-on-surface">
                        <li>Menyediakan koleksi referensi mutakhir yang relevan dengan seluruh program studi.</li>
                        <li>Mengembangkan layanan sirkulasi dan penelusuran katalog digital yang cepat dan inklusif.</li>
                        <li>Meningkatkan budaya literasi informasi dan etika publikasi ilmiah bagi sivitas akademika.</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <section class="bg-surface">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-6 px-4 py-14 sm:px-6">
            <div class="flex flex-col gap-1">
                <h2 class="font-headline text-[24px] font-bold leading-[32px] text-on-surface">Koleksi Berdasarkan Program Studi</h2>
                <p class="font-body text-[14px] text-on-surface-variant">Akses panduan pustaka dan buku wajib sesuai bidang keilmuan Anda.</p>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['Teknik Informatika', 'code', '3.420 judul buku & prosiding sistem komputer.'],
                    ['Manajemen & Bisnis', 'account_balance', '2.890 referensi ekonomi, akuntansi, dan strategi.'],
                    ['Ilmu Hukum', 'gavel', '1.760 literatur hukum, peraturan, dan yurisprudensi.'],
                    ['Ilmu Kesehatan', 'biotech', '2.150 buku ajar dan jurnal klinik terbaru.'],
                ] as [$prodi, $icon, $desc])
                    <a href="{{ route('catalog.index') }}" class="flex flex-col gap-2 rounded-xl border border-outline-variant bg-surface-lowest p-5 shadow-sm transition hover:border-secondary">
                        <div class="flex items-center gap-2"><span class="material-symbols-outlined text-primary" aria-hidden="true">{{ $icon }}</span><h3 class="font-headline text-[16px] font-bold text-on-surface">{{ $prodi }}</h3></div>
                        <p class="font-body text-[14px] leading-[22px] text-on-surface-variant">{{ $desc }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-surface-container-low">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-8 px-4 py-14 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <h2 class="font-headline text-[24px] font-bold leading-[32px] text-on-surface">Buku Unggulan</h2>
                    <p class="font-body text-[14px] text-on-surface-variant">Referensi pilihan untuk mendukung perkuliahan dan riset Anda.</p>
                </div>
                <a href="{{ route('catalog.index') }}" class="inline-flex min-h-[44px] items-center gap-1 font-label text-[14px] font-semibold text-secondary hover:underline">
                    Lihat Katalog <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($featuredBooks as $book)
                    <article class="flex flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface-lowest shadow-sm transition hover:border-secondary">
                        <a href="{{ route('catalog.show', $book->slug) }}" class="block bg-surface-low p-4">
                            <img src="{{ \App\Support\MediaUrl::resolve($book->cover) }}" alt="Sampul {{ $book->title }}" class="mx-auto h-52 w-full rounded-md object-cover" loading="lazy">
                        </a>
                        <div class="flex flex-1 flex-col gap-2 p-4">
                            <span class="w-fit rounded-full bg-secondary-container px-2.5 py-0.5 font-label text-[12px] font-semibold text-on-secondary-container">{{ $book->category }}</span>
                            <h3 class="font-headline text-[16px] font-bold leading-[24px]">
                                <a href="{{ route('catalog.show', $book->slug) }}" class="text-on-surface hover:text-primary">{{ $book->title }}</a>
                            </h3>
                            <p class="font-body text-[14px] text-on-surface-variant">{{ $book->author }}</p>
                            <div class="mt-auto flex items-center justify-between pt-2">
                                <span class="font-label text-[12px] font-semibold {{ $book->stock > 0 ? 'text-secondary' : 'text-warning' }}">{{ $book->status_label }}</span>
                                <a href="{{ route('catalog.show', $book->slug) }}" class="font-label text-[14px] font-semibold text-primary hover:underline">Detail</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-surface">
        <div class="mx-auto max-w-[1280px] px-4 py-14 sm:px-6">
            <div class="flex flex-col items-start justify-between gap-6 rounded-2xl bg-primary p-6 text-on-primary sm:p-10 lg:flex-row lg:items-center">
                <div class="flex flex-col gap-2">
                    <span class="font-label text-[12px] font-semibold uppercase tracking-[0.08em] text-primary-container">Partisipasi Pemustaka</span>
                    <h2 class="font-headline text-[24px] font-bold leading-[32px]">Belum Menemukan Buku yang Anda Cari?</h2>
                    <p class="max-w-prose font-body text-[14px] leading-[22px] text-primary-container">Ajukan usulan pengadaan buku teks, literatur riset, atau referensi perkuliahan. Tim perpustakaan akan meninjau setiap usulan Anda.</p>
                </div>
                <a href="{{ route('suggestions.create') }}" class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-2 rounded-lg bg-secondary px-6 font-label text-[14px] font-semibold text-on-secondary transition hover:opacity-95">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add_task</span>
                    <span>Usulkan Buku</span>
                </a>
            </div>
        </div>
    </section>
</x-public-layout>
