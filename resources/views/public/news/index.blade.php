<x-public-layout title="Berita">
    <section class="bg-primary text-on-primary">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-1 px-4 py-8 sm:px-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-label text-[12px] font-semibold text-primary-container">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a><span aria-hidden="true">/</span><span class="text-on-primary">Berita</span>
            </nav>
            <h1 class="font-headline text-[28px] font-bold leading-[36px] lg:text-[32px] lg:leading-[40px]">Berita Perpustakaan</h1>
            <p class="max-w-prose font-body text-[16px] leading-[26px] text-primary-container">Kabar terbaru seputar kegiatan, layanan, dan pembaruan koleksi Pustaka Kampus.</p>
        </div>
    </section>

    <section class="bg-surface">
        <div class="mx-auto max-w-[1280px] px-4 py-10 sm:px-6">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($news as $item)
                    <article class="flex flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface-lowest shadow-sm transition hover:border-secondary">
                        <a href="{{ route('news.show', $item->slug) }}" class="block overflow-hidden">
                            <img src="{{ \App\Support\MediaUrl::resolve($item->image) }}" alt="{{ $item->title }}" class="h-48 w-full object-cover" loading="lazy">
                        </a>
                        <div class="flex flex-1 flex-col gap-3 p-5">
                            <div class="flex flex-wrap items-center gap-2 font-label text-[12px] font-semibold text-on-surface-variant">
                                <span class="rounded-full bg-primary-container px-2.5 py-0.5 text-on-primary-container">{{ $item->category ?? 'Berita' }}</span>
                                <span aria-hidden="true">&bull;</span><span>{{ $item->published_at?->locale('id')->translatedFormat('d M Y') }}</span>
                            </div>
                            <h2 class="font-headline text-[18px] font-bold leading-[26px]">
                                <a href="{{ route('news.show', $item->slug) }}" class="text-on-surface hover:text-primary">{{ $item->title }}</a>
                            </h2>
                            <p class="flex-1 font-body text-[14px] leading-[22px] text-on-surface-variant">{{ $item->excerpt }}</p>
                            <div class="flex items-center justify-between border-t border-outline-variant pt-3">
                                <span class="font-label text-[12px] text-on-surface-variant">{{ $item->author ?? 'Tim Perpustakaan' }}</span>
                                <a href="{{ route('news.show', $item->slug) }}" class="inline-flex min-h-[36px] items-center gap-1 font-label text-[14px] font-semibold text-secondary hover:underline">Baca Selengkapnya <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span></a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-public-layout>
