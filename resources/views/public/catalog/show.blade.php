<x-public-layout title="{{ $book->title }}">
    <section class="bg-surface">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-6 px-4 py-8 sm:px-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-label text-[12px] font-semibold text-on-surface-variant">
                    <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span aria-hidden="true">/</span>
                    <a href="{{ route('catalog.index') }}" class="hover:text-primary">Katalog</a><span aria-hidden="true">/</span>
                    <span class="text-primary">Detail Buku</span>
                </nav>
                <a href="{{ route('catalog.index') }}" class="inline-flex min-h-[44px] items-center gap-1 font-label text-[14px] font-semibold text-primary hover:underline">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span><span>Kembali ke Katalog</span>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-8 rounded-2xl border border-outline-variant bg-surface-lowest p-5 shadow-sm md:grid-cols-12 md:p-8">
                <div class="flex flex-col gap-4 md:col-span-4">
                    <div class="overflow-hidden rounded-xl border border-outline-variant bg-surface-low p-4">
                        <img src="{{ \App\Support\MediaUrl::resolve($book->cover) }}" alt="Sampul {{ $book->title }}" class="mx-auto h-[320px] w-full rounded-lg object-cover md:h-[380px]">
                    </div>
                    <div @class(['flex items-center justify-center gap-2 rounded-lg px-4 py-3 font-label text-[14px] font-semibold', 'bg-success-container text-on-success-container' => $book['stock'] > 0, 'bg-warning-container text-on-warning-container' => $book['stock'] === 0])>
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $book->stock > 0 ? 'check_circle' : 'schedule' }}</span>
                        <span>{{ $book->stock > 0 ? 'Tersedia untuk dipinjam' : 'Sedang tidak tersedia' }}</span>
                    </div>
                </div>

                <div class="flex flex-col gap-6 md:col-span-8">
                    <div class="flex flex-col gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-secondary-container px-3 py-1 font-label text-[12px] font-semibold text-on-secondary-container">{{ $book->category }}</span>
                            <span class="rounded-full bg-primary-container px-3 py-1 font-label text-[12px] font-semibold text-on-primary-container">{{ $book->program_studi }}</span>
                        </div>
                        <h1 class="font-headline text-[24px] font-bold leading-[32px] text-on-surface lg:text-[32px] lg:leading-[40px]">{{ $book->title }}</h1>
                        <p class="font-body text-[16px] text-on-surface-variant">Oleh <span class="font-semibold text-on-surface">{{ $book->author }}</span></p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 rounded-xl border border-outline-variant bg-surface p-5 sm:grid-cols-2">
                        @foreach ([
                            ['Penerbit', $book['publisher']],
                            ['Tahun Terbit', $book['year']],
                            ['ISBN', $book['isbn']],
                            ['Nomor Panggil', $book['call_number']],
                            ['Lokasi Rak', $book['location']],
                            ['Ketersediaan', $book['stock'].' dari '.$book['total'].' eksemplar'],
                        ] as [$label, $value])
                            <div class="flex flex-col gap-1">
                                <dt class="font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">{{ $label }}</dt>
                                <dd class="font-mono text-[13px] font-medium text-on-surface">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex flex-col gap-2">
                        <h2 class="font-headline text-[20px] font-bold text-on-surface">Sinopsis</h2>
                        <p class="font-body text-[14px] leading-[22px] text-on-surface-variant">{{ $book->synopsis }}</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h2 class="font-headline text-[16px] font-bold text-on-surface">Subjek</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach (collect(preg_split('/\s*,\s*/', (string) $book->category))->filter() as $subject)
                                <span class="rounded-lg border border-outline-variant bg-surface-low px-3 py-1.5 font-label text-[12px] font-semibold text-on-surface-variant">{{ $subject }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 border-t border-outline-variant pt-5">
                        <a href="{{ route('suggestions.create') }}" class="inline-flex min-h-[44px] items-center gap-2 rounded-lg bg-secondary px-5 font-label text-[14px] font-semibold text-on-secondary transition hover:opacity-95">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add_task</span><span>Usulkan Buku Serupa</span>
                        </a>
                        <a href="{{ route('catalog.index', ['kategori' => $book->category]) }}" class="inline-flex min-h-[44px] items-center gap-2 rounded-lg border border-outline-variant px-5 font-label text-[14px] font-semibold text-primary hover:bg-surface-low">Lihat Kategori {{ $book->category }}</a>
                    </div>
                </div>
            </div>

            @if ($relatedBooks->count() > 0)
                <div class="flex flex-col gap-5 pt-6">
                    <h2 class="font-headline text-[24px] font-bold text-on-surface">Buku Terkait</h2>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($relatedBooks as $related)
                            <article class="flex gap-4 rounded-xl border border-outline-variant bg-surface-lowest p-4 shadow-sm transition hover:border-secondary">
                                <a href="{{ route('catalog.show', $related->slug) }}" class="shrink-0">
                                    <img src="{{ \App\Support\MediaUrl::resolve($related->cover) }}" alt="Sampul {{ $related->title }}" class="h-28 w-20 rounded-md object-cover" loading="lazy">
                                </a>
                                <div class="flex flex-col gap-1.5">
                                    <span class="w-fit rounded-full bg-secondary-container px-2 py-0.5 font-label text-[11px] font-semibold text-on-secondary-container">{{ $related->category }}</span>
                                    <h3 class="font-headline text-[15px] font-bold leading-[22px]">
                                        <a href="{{ route('catalog.show', $related->slug) }}" class="text-on-surface hover:text-primary">{{ $related->title }}</a>
                                    </h3>
                                    <p class="font-body text-[13px] text-on-surface-variant">{{ $related->author }}</p>
                                    <a href="{{ route('catalog.show', $related->slug) }}" class="mt-auto font-label text-[13px] font-semibold text-secondary hover:underline">Lihat Detail</a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-public-layout>
