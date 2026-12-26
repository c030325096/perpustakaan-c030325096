<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ trim(($title ?? 'Dashboard') . ' | Pustaka Admin') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-on-surface antialiased">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen lg:flex">
        <div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-on-surface/40 lg:hidden"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 flex w-[260px] flex-col justify-between border-r border-primary-container/20 bg-primary text-on-primary transition-transform duration-200 lg:static lg:translate-x-0">
            <div class="flex flex-col gap-4 p-4">
                <div class="flex items-center justify-between gap-3 border-b border-primary-container/20 px-2 pb-4">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-secondary text-on-secondary">
                            <span class="material-symbols-outlined" aria-hidden="true">menu_book</span>
                        </div>
                        <div class="leading-tight">
                            <span class="block font-headline text-[16px] font-bold text-on-primary">Pustaka Admin</span>
                            <span class="block font-label text-[12px] font-semibold text-primary-container">Universitas Nusantara</span>
                        </div>
                    </a>
                    <button type="button" @click="sidebarOpen = false" class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-primary-container hover:bg-surface-lowest/10 lg:hidden" aria-label="Tutup menu">
                        <span class="material-symbols-outlined" aria-hidden="true">close</span>
                    </button>
                </div>

                <nav aria-label="Menu dashboard admin" class="flex flex-col gap-1">
                    @php
                        $navItem = function (string $route, string $icon, string $label, bool $active = false) {
                            $base = 'flex min-h-[40px] items-center gap-3 rounded-lg px-3 font-label text-[14px] font-semibold transition-colors';
                            $state = $active ? 'bg-secondary text-on-secondary' : 'text-primary-container hover:bg-surface-lowest/10 hover:text-on-primary';
                            $current = $active ? ' aria-current="page"' : '';
                            return '<a href="'.route($route).'" class="'.$base.' '.$state.'"'.$current.'><span class="material-symbols-outlined text-[20px]" aria-hidden="true">'.$icon.'</span><span>'.$label.'</span></a>';
                        };
                    @endphp
                    {!! $navItem('admin.dashboard', 'dashboard', 'Dashboard', request()->routeIs('admin.dashboard')) !!}

                    <div class="mt-2 px-3 pb-1 font-label text-[11px] font-semibold uppercase tracking-[0.08em] text-primary-container/70">Konten</div>
                    {!! $navItem('admin.news.index', 'article', 'Berita', request()->routeIs('admin.news.*')) !!}
                    {!! $navItem('admin.announcements.index', 'campaign', 'Pengumuman', request()->routeIs('admin.announcements.*')) !!}
                    {!! $navItem('admin.books.index', 'library_books', 'Buku / Katalog', request()->routeIs('admin.books.*')) !!}

                    @if(auth()->user()?->isAdmin())
                        <div class="mt-2 px-3 pb-1 font-label text-[11px] font-semibold uppercase tracking-[0.08em] text-primary-container/70">Administrasi</div>
                        {!! $navItem('admin.book-suggestions.index', 'inbox', 'Usulan Buku', request()->routeIs('admin.book-suggestions.*')) !!}
                        {!! $navItem('admin.study-programs.index', 'school', 'Program Studi', request()->routeIs('admin.study-programs.*')) !!}
                        {!! $navItem('admin.facilities.index', 'apartment', 'Fasilitas', request()->routeIs('admin.facilities.*')) !!}
                        {!! $navItem('admin.profile.edit', 'badge', 'Sambutan & Visi-Misi', request()->routeIs('admin.profile.*')) !!}
                        {!! $navItem('admin.users.index', 'group', 'Manajemen Pengguna', request()->routeIs('admin.users.*')) !!}
                    @endif
                </nav>
            </div>

            <div class="border-t border-primary-container/20 p-4">
                <div class="mb-3 flex items-center gap-3 px-2">
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-primary-container text-on-primary-container font-label text-[13px] font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="truncate font-label text-[13px] font-semibold text-on-primary">{{ auth()->user()->name }}</p>
                        <p class="truncate font-label text-[11px] text-primary-container">{{ ucfirst(auth()->user()->role) }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex min-h-[40px] w-full items-center gap-3 rounded-lg px-3 font-label text-[14px] font-semibold text-primary-container transition-colors hover:bg-surface-lowest/10 hover:text-on-primary">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex h-[72px] items-center justify-between gap-4 border-b border-outline-variant bg-surface-lowest px-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-outline-variant text-primary lg:hidden" aria-label="Buka menu">
                        <span class="material-symbols-outlined" aria-hidden="true">menu</span>
                    </button>
                    <div>
                        <nav aria-label="Breadcrumb" class="hidden items-center gap-1 font-label text-[12px] text-on-surface-variant sm:flex">
                            <span>Dashboard</span>
                            <span aria-hidden="true">/</span>
                            <span class="font-semibold text-primary">{{ $title ?? 'Ringkasan' }}</span>
                        </nav>
                        <h1 class="font-headline text-[20px] font-bold leading-[28px] text-on-surface sm:text-[24px]">{{ $title ?? 'Dashboard' }}</h1>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="hidden rounded-full bg-primary-container px-3 py-1 font-label text-[12px] font-semibold text-on-primary-container sm:inline-flex">{{ ucfirst(auth()->user()->role) }}</span>
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-primary text-on-primary font-label text-[13px] font-bold sm:hidden">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                @if (session('status'))
                    <div class="mb-4 flex items-start gap-3 rounded-xl border border-secondary/20 bg-success-container px-4 py-3 text-on-success-container" role="status">
                        <span class="material-symbols-outlined mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                        <p class="font-body text-[14px]">{{ session('status') }}</p>
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
