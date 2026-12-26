<x-admin-layout title="Usulan Buku">
  <div class="flex flex-col gap-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <p class="font-body text-[14px] text-on-surface-variant">Tinjau usulan buku dari pengunjung.</p>
      <form method="GET" action="{{ route('admin.book-suggestions.index') }}" class="flex items-center gap-2">
        <label for="status" class="font-label text-[13px] text-on-surface-variant">Status</label>
        <select id="status" name="status" class="min-h-[40px] rounded-lg border border-outline-variant px-3 font-body text-[14px]" onchange="this.form.submit()">
          <option value="">Semua</option>
          @foreach (['baru'=>'Baru','diproses'=>'Diproses','selesai'=>'Selesai','ditolak'=>'Ditolak'] as $val=>$label)
            <option value="{{ $val }}" @selected($status===$val)>{{ $label }}</option>
          @endforeach
        </select>
      </form>
    </div>
    <section class="overflow-hidden rounded-xl border border-outline-variant bg-surface-lowest shadow-sm">
      <div class="overflow-x-auto">
        <table class="min-w-full text-left"><thead class="bg-surface-low"><tr>
          <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Judul Buku</th>
          <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Pengusul</th>
          <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Status</th>
          <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Tanggal</th>
          <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Aksi</th>
        </tr></thead>
        <tbody class="divide-y divide-outline-variant">
          @forelse ($items as $item)
            <tr>
              <td class="px-5 py-3 font-body text-[14px] text-on-surface">{{ $item->book_title }}</td>
              <td class="px-5 py-3 font-body text-[14px] text-on-surface-variant">{{ $item->name }}</td>
              <td class="px-5 py-3">
                @php $badge = match($item->status){'baru'=>'bg-primary-container text-on-primary-container','diproses'=>'bg-warning-container text-on-warning-container','selesai'=>'bg-success-container text-on-success-container','ditolak'=>'bg-error-container text-on-error-container',default=>'bg-surface-container text-on-surface-variant'}; @endphp
                <span class="inline-flex rounded-full px-2.5 py-1 font-label text-[11px] font-semibold {{ $badge }}">{{ ucfirst($item->status) }}</span>
              </td>
              <td class="px-5 py-3 font-body text-[14px] text-on-surface-variant">{{ $item->created_at?->format('d M Y') }}</td>
              <td class="px-5 py-3"><div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.book-suggestions.show', $item) }}" class="inline-flex min-h-[36px] items-center rounded-lg border border-outline-variant px-3 font-label text-[12px] font-semibold text-primary hover:bg-surface-low">Detail</a>
                <button type="button" @click="$dispatch('confirm-delete', { action: '{{ route('admin.book-suggestions.destroy', $item) }}', message: 'Hapus usulan ini? Tindakan ini tidak dapat dibatalkan.' })" class="inline-flex min-h-[36px] items-center rounded-lg border border-error/30 px-3 font-label text-[12px] font-semibold text-error hover:bg-error-container/40">Hapus</button>
              </div></td>
            </tr>
          @empty
            <tr><td colspan="5" class="px-5 py-8 text-center font-body text-[14px] text-on-surface-variant">Belum ada usulan buku.</td></tr>
          @endforelse
        </tbody></table>
      </div>
      @if ($items->hasPages()) <div class="border-t border-outline-variant px-5 py-4">{{ $items->links() }}</div> @endif
    </section>
  </div>
</x-admin-layout>
