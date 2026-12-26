<footer class="bg-primary text-on-primary">
    <div class="mx-auto grid max-w-[1280px] grid-cols-1 gap-8 px-4 py-12 sm:px-6 md:grid-cols-2 xl:grid-cols-12 xl:gap-10">
        <div class="xl:col-span-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-surface-lowest/10 text-on-primary ring-1 ring-primary-container/30">
                    <span class="material-symbols-outlined" aria-hidden="true">menu_book</span>
                </div>
                <span class="font-headline text-[20px] font-bold">Pustaka Kampus</span>
            </div>
            <p class="mt-4 max-w-sm font-body text-[14px] leading-[22px] text-primary-container">
                Gedung Perpustakaan Pusat Lt. 1-3, Jl. Pendidikan Raya No. 45, Yogyakarta 55281
            </p>
            <p class="mt-2 font-body text-[14px] leading-[22px] text-primary-container">Telp: (0274) 551-209 &bull; Email: pustaka@kampus.ac.id</p>
        </div>
        <div class="xl:col-span-3">
            <h3 class="font-headline text-[16px] font-bold">Jam Layanan</h3>
            <ul class="mt-3 space-y-2 font-body text-[14px] leading-[22px] text-primary-container">
                <li>Senin - Jumat: 07.30 - 20.00 WIB</li>
                <li>Sabtu: 08.00 - 15.00 WIB</li>
                <li>Minggu &amp; Libur Nasional: Tutup</li>
            </ul>
        </div>
        <div class="xl:col-span-3">
            <h3 class="font-headline text-[16px] font-bold">Tautan Cepat</h3>
            <ul class="mt-3 space-y-2 font-body text-[14px] leading-[22px]">
                <li><a href="{{ route('home') }}" class="text-primary-container hover:text-on-primary hover:underline">Beranda Portal</a></li>
                <li><a href="{{ route('catalog.index') }}" class="text-primary-container hover:text-on-primary hover:underline">Katalog Buku</a></li>
                <li><a href="{{ route('news.index') }}" class="text-primary-container hover:text-on-primary hover:underline">Berita</a></li>
                <li><a href="{{ route('announcements.index') }}" class="text-primary-container hover:text-on-primary hover:underline">Pengumuman</a></li>
                <li><a href="{{ route('suggestions.create') }}" class="text-primary-container hover:text-on-primary hover:underline">Usulan Pengadaan</a></li>
            </ul>
        </div>
        <div class="xl:col-span-2">
            <h3 class="font-headline text-[16px] font-bold">Ikuti Kami</h3>
            <div class="mt-3 flex items-center gap-3">
                <a href="https://www.instagram.com" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-primary-container/30 text-primary-container hover:bg-surface-lowest/10 hover:text-on-primary" aria-label="Instagram">
                    <span class="material-symbols-outlined" aria-hidden="true">photo_camera</span>
                </a>
                <a href="https://www.youtube.com" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-primary-container/30 text-primary-container hover:bg-surface-lowest/10 hover:text-on-primary" aria-label="YouTube">
                    <span class="material-symbols-outlined" aria-hidden="true">smart_display</span>
                </a>
                <a href="mailto:pustaka@kampus.ac.id" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-primary-container/30 text-primary-container hover:bg-surface-lowest/10 hover:text-on-primary" aria-label="Email">
                    <span class="material-symbols-outlined" aria-hidden="true">mail</span>
                </a>
            </div>
        </div>
    </div>
    <div class="border-t border-primary-container/20">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-2 px-4 py-5 font-body text-[12px] leading-[18px] text-primary-container sm:px-6 md:flex-row md:items-center md:justify-between">
            <p>&copy; {{ date('Y') }} Pustaka Kampus Politeknik Negeri Banjarmasin. Seluruh hak cipta dilindungi.</p>
            <p>Portal informasi &amp; katalog perpustakaan kampus.</p>
        </div>
    </div>
</footer>
