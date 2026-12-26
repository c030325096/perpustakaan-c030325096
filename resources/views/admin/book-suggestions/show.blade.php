<x-admin-layout title="Detail Usulan Buku">
  <div class="mx-auto max-w-3xl">
    <div class="mb-5 flex items-center justify-between gap-3">
      <a href="{{ route('admin.book-suggestions.index') }}" class="inline-flex min-h-[40px] items-center gap-1 font-label text-[14px] font-semibold text-primary hover:underline"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span><span>Kembali</span></a>
      <button type="button" @click="$dispatch('confirm-delete', { action: '{{ route('admin.book-suggestions.destroy', $item) }}', message: 'Hapus usulan ini? Tindakan ini tidak dapat dibatalkan.' })" class="inline-flex min-h-[40px] items-center rounded-lg border border-error/30 px-4 font-label text-[13px] font-semibold text-error hover:bg-error-container/40">Hapus Usulan</button>
    </div>
    <section class="rounded-xl border border-outline-variant bg-surface-lowest p-6 shadow-sm sm:p-8">
      <h2 class="font-headline text-[20px] font-bold text-on-surface">{{ $item->book_title }}</h2>
      <p class="mt-1 font-body text-[14px] text-on-surface-variant">Diusulkan oleh {{ $item->name }} ({{ $item->email }})</p>
      <dl class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div><dt class="font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Penulis</dt><dd class="mt-1 font-body text-[14px] text-on-surface">{{ $item->author }}</dd></div>
        <div><dt class="font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Kategori</dt><dd class="mt-1 font-body text-[14px] text-on-surface">{{ $item->category }}</dd></div>
        <div><dt class="font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Program Studi</dt><dd class="mt-1 font-body text-[14px] text-on-surface">{{ $item->program_studi }}</dd></div>
        <div><dt class="font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Tahun</dt><dd class="mt-1 font-body text-[14px] text-on-surface">{{ $item->year ?? '-' }}</dd></div>
        <div class="sm:col-span-2"><dt class="font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">ISBN/Penerbit</dt><dd class="mt-1 font-body text-[14px] text-on-surface">{{ $item->isbn_publisher ?? '-' }}</dd></div>
        <div class="sm:col-span-2"><dt class="font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Alasan</dt><dd class="mt-1 whitespace-pre-line font-body text-[14px] text-on-surface">{{ $item->reason }}</dd></div>
      </dl>

      <div class="mt-8 border-t border-outline-variant pt-6">
        <h3 class="font-headline text-[16px] font-bold text-on-surface">Perbarui Status</h3>
        <form method="POST" action="{{ route('admin.book-suggestions.update', $item) }}" class="mt-4 flex flex-wrap items-end gap-3">
          @csrf @method('PATCH')
          <div class="flex flex-col gap-1.5">
            <label for="status" class="font-label text-[13px] font-semibold text-on-surface">Status</label>
            <select id="status" name="status" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]">
              @foreach (['baru'=>'Baru','diproses'=>'Diproses','selesai'=>'Selesai','ditolak'=>'Ditolak'] as $val=>$label)
                <option value="{{ $val }}" @selected(old('status', $item->status)===$val)>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-primary px-6 font-label text-[14px] font-semibold text-on-primary hover:opacity-95">Simpan Status</button>
        </form>
        @error('status')<p class="mt-2 font-body text-[13px] text-error">{{ $message }}</p>@enderror
      </div>
    </section>
  </div>
</x-admin-layout>
