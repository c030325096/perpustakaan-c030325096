<x-public-layout title="Pengumuman">
    <section class="bg-primary text-on-primary">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-1 px-4 py-8 sm:px-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-label text-[12px] font-semibold text-primary-container">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a><span aria-hidden="true">/</span><span class="text-on-primary">Pengumuman</span>
            </nav>
            <h1 class="font-headline text-[28px] font-bold leading-[36px] lg:text-[32px] lg:leading-[40px]">Pengumuman</h1>
            <p class="max-w-prose font-body text-[16px] leading-[26px] text-primary-container">Informasi penting terkait jam layanan, sirkulasi, dan kebijakan perpustakaan.</p>
        </div>
    </section>

    <section class="bg-surface">
        <div class="mx-auto max-w-[1280px] px-4 py-10 sm:px-6">
            <div class="flex flex-col gap-4">
                @foreach ($announcements as $item)
                    <article class="rounded-xl border border-outline-variant bg-surface-lowest p-5 shadow-sm transition hover:border-secondary sm:p-6">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="flex min-w-0 flex-col gap-3">
                                <div class="flex flex-wrap items-center gap-2 font-label text-[12px] font-semibold">
                                    <span class="rounded-full bg-secondary-container px-2.5 py-0.5 text-on-secondary-container">{{ $item->category ?? 'Pengumuman' }}</span>
                                    @if($item->is_important)
                                        <span class="rounded-full bg-warning-container px-2.5 py-0.5 text-on-warning-container">Penting</span>
                                    @endif
                                    <span class="text-on-surface-variant">{{ $item->published_at?->locale('id')->translatedFormat('d M Y') }}</span>
                                </div>
                                <h2 class="font-headline text-[20px] font-bold leading-[28px]">
                                    <a href="{{ route('announcements.show', $item->slug) }}" class="text-on-surface hover:text-primary">{{ $item->title }}</a>
                                </h2>
                                <p class="font-body text-[14px] leading-[22px] text-on-surface-variant">{{ $item->excerpt }}</p>
                            </div>
                            <a href="{{ route('announcements.show', $item->slug) }}" class="inline-flex min-h-[44px] shrink-0 items-center gap-1 font-label text-[14px] font-semibold text-secondary hover:underline">
                                Lihat Detail <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-public-layout>
