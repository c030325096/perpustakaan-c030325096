<x-admin-layout title="Berita">
    <div class="flex flex-col gap-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="font-body text-[14px] text-on-surface-variant">Kelola berita perpustakaan.</p>
            <a href="{{ route('admin.news.create') }}" class="inline-flex min-h-[44px] items-center gap-2 rounded-lg bg-primary px-5 font-label text-[14px] font-semibold text-on-primary shadow-sm hover:opacity-95">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span><span>Tambah Berita</span>
            </a>
        </div>
        <section class="overflow-hidden rounded-xl border border-outline-variant bg-surface-lowest shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left">
                    <thead class="bg-surface-low">
                        <tr>
                            <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Judul</th>
                            <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Kategori</th>
                            <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Status</th>
                            <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Tanggal</th>
                            <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($items as $item)
                            <tr>
                                <td class="px-5 py-3 font-body text-[14px] text-on-surface">{{ $item->title }}</td>
                                <td class="px-5 py-3 font-body text-[14px] text-on-surface-variant">{{ $item->category ?? '-' }}</td>
                                <td class="px-5 py-3">
                                    <span @class(['inline-flex rounded-full px-2.5 py-1 font-label text-[11px] font-semibold', 'bg-success-container text-on-success-container' => $item->is_published, 'bg-surface-container text-on-surface-variant' => ! $item->is_published])>{{ $item->is_published ? 'Terbit' : 'Draf' }}</span>
                                </td>
                                <td class="px-5 py-3 font-body text-[14px] text-on-surface-variant">{{ optional($item->published_at)->format('d M Y') ?? '-' }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('admin.news.edit', $item) }}" class="inline-flex min-h-[36px] items-center rounded-lg border border-outline-variant px-3 font-label text-[12px] font-semibold text-primary hover:bg-surface-low">Ubah</a>
                                        <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="inline-flex min-h-[36px] items-center rounded-lg border border-error/30 px-3 font-label text-[12px] font-semibold text-error hover:bg-error-container/40">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center font-body text-[14px] text-on-surface-variant">Belum ada berita.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($items->hasPages()) <div class="border-t border-outline-variant px-5 py-4">{{ $items->links() }}</div> @endif
        </section>
    </div>
</x-admin-layout>
