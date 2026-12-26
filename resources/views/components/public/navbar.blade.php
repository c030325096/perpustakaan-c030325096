@php
    $links = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Katalog', 'route' => 'catalog.index'],
        ['label' => 'Berita', 'route' => 'news.index'],
        ['label' => 'Pengumuman', 'route' => 'announcements.index'],
        ['label' => 'Usulan Buku', 'route' => 'suggestions.create'],
    ];
    $isActive = fn ($name) => request()->routeIs($name) || request()->routeIs($name . '.*');
@endphp
<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-outline-variant bg-surface-lowest/95 backdrop-blur">
    <div class="mx-auto flex h-[72px] max-w-[1280px] items-center justify-between gap-4 px-4 sm:px-6">
        <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary text-on-primary">
                <span class="material-symbols-outlined" aria-hidden="true">menu_book</span>
            </div>
            <div class="leading-tight">
                <span class="block font-headline text-[16px] font-bold text-primary">Pustaka Kampus</span>
                <span class="block font-label text-[12px] font-semibold tracking-[0.02em] text-on-surface-variant">Politeknik Negeri Banjarmasin</span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-6">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                   @class([
                       'font-label text-[14px] font-semibold transition-colors duration-150 py-1',
                       'text-primary border-b-2 border-secondary' => $isActive($link['route']),
                       'text-on-surface-variant hover:text-primary' => ! $isActive($link['route']),
                   ])
                   @if($isActive($link['route'])) aria-current="page" @endif>{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden lg:flex items-center gap-3">
            <a href="{{ route('catalog.index') }}" class="inline-flex min-h-[44px] items-center gap-2 rounded-lg bg-secondary px-5 font-label text-[14px] font-semibold text-on-secondary shadow-sm transition hover:opacity-95">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
                <span>Cari Koleksi</span>
            </a>
        </div>

        <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-controls="menu-mobile"
                class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-outline-variant text-primary lg:hidden">
            <span class="sr-only" x-text="open ? 'Tutup menu' : 'Buka menu'">Buka menu</span>
            <span class="material-symbols-outlined" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
        </button>
    </div>

    <nav id="menu-mobile" x-cloak x-show="open" x-transition.origin.top aria-label="Menu navigasi mobile"
         class="border-t border-outline-variant bg-surface-lowest px-4 py-3 lg:hidden">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-1">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                   @class([
                       'flex min-h-[44px] items-center rounded-lg px-3 font-label text-[14px] font-semibold',
                       'bg-primary-container text-on-primary-container' => $isActive($link['route']),
                       'text-on-surface hover:bg-surface-low' => ! $isActive($link['route']),
                   ])>{{ $link['label'] }}</a>
            @endforeach
            <a href="{{ route('catalog.index') }}" class="mt-2 inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg bg-secondary px-4 font-label text-[14px] font-semibold text-on-secondary">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
                <span>Cari Koleksi</span>
            </a>
        </div>
    </nav>
</header>
