<x-public-layout title="Katalog Buku">
    <section class="bg-primary text-on-primary">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-1 px-4 py-8 sm:px-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-label text-[12px] font-semibold text-primary-container">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-on-primary">Katalog Buku</span>
            </nav>
            <h1 class="font-headline text-[28px] font-bold leading-[36px] lg:text-[32px] lg:leading-[40px]">Katalog Koleksi Perpustakaan</h1>
            <p class="max-w-prose font-body text-[16px] leading-[26px] text-primary-container">Telusuri buku ajar, referensi riset, dan literatur akademik berdasarkan kategori maupun program studi.</p>
        </div>
    </section>

    <section class="bg-surface">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-8 px-4 py-10 sm:px-6" x-data="{ filterOpen: false }">
            <form method="GET" action="{{ route('catalog.index') }}" class="flex flex-col gap-4 rounded-xl border border-outline-variant bg-surface-lowest p-4 shadow-sm lg:flex-row lg:items-end">
                <div class="flex flex-1 flex-col gap-1.5">
                    <label for="cari" class="font-label text-[14px] font-semibold text-on-surface">Cari Koleksi</label>
                    <div class="flex items-center gap-2 rounded-lg border border-outline-variant bg-surface-lowest px-3 focus-within:border-primary focus-within:ring-1 focus-within:ring-primary">
                        <span class="material-symbols-outlined text-on-surface-variant" aria-hidden="true">search</span>
                        <input id="cari" type="search" name="q" value="{{ $q }}" placeholder="Judul, penulis, atau ISBN..." class="min-h-[44px] w-full min-w-0 border-0 bg-transparent font-body text-[14px] focus:outline-none focus:ring-0">
                    </div>
                </div>
                <div class="flex flex-col gap-1.5 lg:w-64">
                    <label for="kategori" class="font-label text-[14px] font-semibold text-on-surface">Kategori</label>
                    <select id="kategori" name="kategori" class="min-h-[44px] rounded-lg border border-outline-variant bg-surface-lowest px-3 font-body text-[14px] focus:border-primary focus:ring-1 focus:ring-primary">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @selected($activeCategory === $cat)>{{ $cat === 'Semua' ? 'Semua Kategori' : $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex min-h-[44px] flex-1 items-center justify-center gap-2 rounded-lg bg-secondary px-5 font-label text-[14px] font-semibold text-on-secondary transition hover:opacity-95 lg:flex-none">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span><span>Terlusuri</span>
                    </button>
                    <a href="{{ route('catalog.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-outline-variant px-4 font-label text-[14px] font-semibold text-primary hover:bg-surface-low">Reset</a>
                </div>
            </form>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="font-body text-[14px] text-on-surface-variant">Menampilkan <span class="font-semibold text-on-surface">{{ count($books) }}</span> dari {{ $total }} buku</p>
                <div class="flex flex-wrap gap-2 lg:hidden">
                    @foreach ($categories as $cat)
                        <a href="{{ route('catalog.index', array_filter(['q' => $q, 'kategori' => $cat === 'Semua' ? null : $cat])) }}"
                           @class(['rounded-full px-3 py-1.5 font-label text-[12px] font-semibold border transition', 'bg-primary text-on-primary border-primary' => $activeCategory === $cat, 'bg-surface-lowest text-on-surface-variant border-outline-variant' => $activeCategory !== $cat])>{{ $cat === 'Semua' ? 'Semua' : $cat }}</a>
                    @endforeach
                </div>
            </div>

            @if (count($books) > 0)
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($books as $book)
                        <article class="flex flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface-lowest shadow-sm transition hover:border-secondary">
                            <a href="{{ route('catalog.show', $book->slug) }}" class="block bg-surface-low p-4">
                                <img src="{{ \App\Support\MediaUrl::resolve($book->cover) }}" alt="Sampul {{ $book->title }}" class="mx-auto h-56 w-full rounded-md object-cover" loading="lazy">
                            </a>
                            <div class="flex flex-1 flex-col gap-2 p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-full bg-secondary-container px-2.5 py-0.5 font-label text-[12px] font-semibold text-on-secondary-container">{{ $book->category }}</span>
                                    <span @class(['rounded-full px-2.5 py-0.5 font-label text-[12px] font-semibold', 'bg-success-container text-on-success-container' => $book->stock > 0, 'bg-warning-container text-on-warning-container' => $book->stock <= 0])>{{ $book->status_label }}</span>
                                </div>
                                <h2 class="font-headline text-[16px] font-bold leading-[24px]">
                                    <a href="{{ route('catalog.show', $book->slug) }}" class="text-on-surface hover:text-primary">{{ $book->title }}</a>
                                </h2>
                                <p class="font-body text-[14px] text-on-surface-variant">{{ $book->author }}</p>
                                <p class="font-mono text-[12px] text-on-surface-variant">{{ $book->year }} &bull; {{ $book->call_number }}</p>
                                <div class="mt-auto flex items-center justify-between border-t border-outline-variant pt-3">
                                    <span class="font-label text-[12px] text-on-surface-variant">{{ $book->stock }}/{{ $book->total }} tersedia</span>
                                    <a href="{{ route('catalog.show', $book->slug) }}" class="inline-flex min-h-[36px] items-center gap-1 font-label text-[14px] font-semibold text-primary hover:underline">Lihat Detail <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span></a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center gap-3 rounded-xl border border-outline-variant bg-surface-lowest px-6 py-16 text-center">
                    <span class="material-symbols-outlined text-[40px] text-outline" aria-hidden="true">search_off</span>
                    <h2 class="font-headline text-[20px] font-bold text-on-surface">Buku tidak ditemukan</h2>
                    <p class="max-w-sm font-body text-[14px] text-on-surface-variant">Coba kata kunci lain atau ajukan usulan pengadaan buku yang Anda butuhkan.</p>
                    <a href="{{ route('suggestions.create') }}" class="inline-flex min-h-[44px] items-center rounded-lg bg-secondary px-5 font-label text-[14px] font-semibold text-on-secondary">Usulkan Buku</a>
                </div>
            @endif
        </div>
    </section>
</x-public-layout>
