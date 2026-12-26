<x-public-layout title="{{ $item->title }}">
    <section class="bg-surface">
        <div class="mx-auto max-w-[1280px] px-4 py-8 sm:px-6">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 font-label text-[12px] font-semibold text-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span aria-hidden="true">/</span>
                <a href="{{ route('news.index') }}" class="hover:text-primary">Berita</a><span aria-hidden="true">/</span>
                <span class="text-primary">Detail Berita</span>
            </nav>

            <div class="mt-6 grid grid-cols-1 gap-8 lg:grid-cols-12">
                <article class="flex flex-col gap-6 rounded-xl border border-outline-variant bg-surface-lowest p-5 shadow-sm sm:p-8 lg:col-span-8">
                    <div class="flex flex-col gap-3">
                        <div class="flex flex-wrap items-center gap-2 font-label text-[12px] font-semibold text-on-surface-variant">
                            <span class="rounded-full bg-primary-container px-3 py-1 text-on-primary-container">{{ $item->category ?? 'Berita' }}</span>
                            <span aria-hidden="true">&bull;</span><span>{{ $item->published_at?->locale('id')->translatedFormat('d M Y') }}</span>
                            <span aria-hidden="true">&bull;</span><span>{{ $item->author ?? 'Tim Perpustakaan' }}</span>
                        </div>
                        <h1 class="font-headline text-[24px] font-bold leading-[32px] text-on-surface lg:text-[32px] lg:leading-[40px]">{{ $item->title }}</h1>
                    </div>
                    <img src="{{ \App\Support\MediaUrl::resolve($item->image) }}" alt="{{ $item->title }}" class="h-[220px] w-full rounded-xl object-cover sm:h-[340px]">
                    <div class="flex flex-col gap-4 font-body text-[16px] leading-[26px] text-on-surface">
                        @foreach (preg_split("/\n\s*\n/", (string) $item->body) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                    <div class="border-t border-outline-variant pt-5">
                        <a href="{{ route('news.index') }}" class="inline-flex min-h-[44px] items-center gap-2 font-label text-[14px] font-semibold text-primary hover:underline">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span><span>Kembali ke Daftar Berita</span>
                        </a>
                    </div>
                </article>

                <aside class="flex flex-col gap-4 lg:col-span-4">
                    <div class="rounded-xl border border-outline-variant bg-surface-lowest p-5 shadow-sm">
                        <h2 class="font-headline text-[18px] font-bold text-on-surface">Berita Lainnya</h2>
                        <div class="mt-4 flex flex-col divide-y divide-outline-variant">
                            @foreach ($others as $other)
                                <a href="{{ route('news.show', $other->slug) }}" class="flex flex-col gap-1 py-3 first:pt-0 last:pb-0">
                                    <span class="font-label text-[12px] font-semibold text-secondary">{{ $other->published_at?->locale('id')->translatedFormat('d M Y') }}</span>
                                    <span class="font-headline text-[15px] font-bold leading-[22px] text-on-surface hover:text-primary">{{ $other->title }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <div class="rounded-xl border border-outline-variant bg-primary p-5 text-on-primary">
                        <h2 class="font-headline text-[16px] font-bold">Butuh Referensi Buku?</h2>
                        <p class="mt-2 font-body text-[14px] leading-[22px] text-primary-container">Telusuri katalog atau ajukan usulan pengadaan buku untuk mendukung riset Anda.</p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ route('catalog.index') }}" class="inline-flex min-h-[40px] items-center rounded-lg bg-secondary px-4 font-label text-[13px] font-semibold text-on-secondary">Lihat Katalog</a>
                            <a href="{{ route('suggestions.create') }}" class="inline-flex min-h-[40px] items-center rounded-lg border border-primary-container/40 px-4 font-label text-[13px] font-semibold text-on-primary">Usulkan Buku</a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-public-layout>
