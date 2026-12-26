<x-admin-layout title="Ringkasan">
    <div class="flex flex-col gap-6">
        <section aria-label="Statistik ringkas" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-xl border border-outline-variant bg-surface-lowest p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="font-label text-[12px] font-semibold text-on-surface-variant">Jumlah Buku</span>
                    <span class="material-symbols-outlined text-primary" aria-hidden="true">library_books</span>
                </div>
                <p class="mt-3 font-headline text-[32px] font-bold text-primary">{{ number_format($bookCount, 0, ',', '.') }}</p>
                <p class="mt-1 font-label text-[12px] text-on-surface-variant">Total koleksi katalog</p>
            </article>
            <article class="rounded-xl border border-outline-variant bg-surface-lowest p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="font-label text-[12px] font-semibold text-on-surface-variant">Berita Terbit</span>
                    <span class="material-symbols-outlined text-secondary" aria-hidden="true">article</span>
                </div>
                <p class="mt-3 font-headline text-[32px] font-bold text-on-surface">{{ number_format($newsCount, 0, ',', '.') }}</p>
                <p class="mt-1 font-label text-[12px] text-on-surface-variant">Data berita</p>
            </article>
            <article class="rounded-xl border border-outline-variant bg-surface-lowest p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="font-label text-[12px] font-semibold text-on-surface-variant">Pengumuman</span>
                    <span class="material-symbols-outlined text-primary" aria-hidden="true">campaign</span>
                </div>
                <p class="mt-3 font-headline text-[32px] font-bold text-on-surface">{{ number_format($announcementCount, 0, ',', '.') }}</p>
                <p class="mt-1 font-label text-[12px] text-on-surface-variant">Data pengumuman</p>
            </article>
            <article class="rounded-xl border border-outline-variant bg-surface-lowest p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="font-label text-[12px] font-semibold text-on-surface-variant">Usulan Buku</span>
                    <span class="material-symbols-outlined text-secondary" aria-hidden="true">post_add</span>
                </div>
                <p class="mt-3 font-headline text-[32px] font-bold text-secondary">{{ number_format($suggestionCount, 0, ',', '.') }}</p>
                <p class="mt-1 font-label text-[12px] text-warning">Masuk dari publik</p>
            </article>
        </section>

        <section class="rounded-xl border border-outline-variant bg-surface-lowest shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant px-5 py-4">
                <div>
                    <h2 class="font-headline text-[18px] font-bold text-on-surface">Buku Terbaru</h2>
                    <p class="font-body text-[13px] text-on-surface-variant">Ringkasan data katalog terbaru (kelola konten menyusul).</p>
                </div>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}" class="inline-flex min-h-[40px] items-center gap-2 rounded-lg border border-outline-variant px-4 font-label text-[13px] font-semibold text-primary hover:bg-surface-low">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">group</span><span>Kelola Pengguna</span>
                    </a>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left">
                    <thead class="bg-surface-low">
                        <tr>
                            <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Judul</th>
                            <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Penulis</th>
                            <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Kategori</th>
                            <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($recentBooks as $book)
                            <tr>
                                <td class="px-5 py-3 font-body text-[14px] text-on-surface">{{ $book->title }}</td>
                                <td class="px-5 py-3 font-body text-[14px] text-on-surface-variant">{{ $book->author }}</td>
                                <td class="px-5 py-3 font-body text-[14px] text-on-surface-variant">{{ $book->category ?? '-' }}</td>
                                <td class="px-5 py-3">
                                    <span @class(['inline-flex rounded-full px-2.5 py-1 font-label text-[11px] font-semibold', 'bg-success-container text-on-success-container' => $book->stock > 0, 'bg-warning-container text-on-warning-container' => $book->stock <= 0])>{{ $book->status_label }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center font-body text-[14px] text-on-surface-variant">Belum ada data buku.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-admin-layout>
