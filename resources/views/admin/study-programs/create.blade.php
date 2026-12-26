<x-admin-layout title="Tambah Program Studi">
  <div class="mx-auto max-w-2xl">
    <div class="mb-5"><a href="{{ route('admin.study-programs.index') }}" class="inline-flex min-h-[40px] items-center gap-1 font-label text-[14px] font-semibold text-primary hover:underline"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span><span>Kembali</span></a></div>
    <section class="rounded-xl border border-outline-variant bg-surface-lowest p-6 shadow-sm sm:p-8">
      <h2 class="font-headline text-[20px] font-bold text-on-surface">Tambah Program Studi</h2>
      @if ($errors->any())<div class="mt-5 rounded-xl border border-error/20 bg-error-container px-4 py-3 text-on-error-container" role="alert"><ul class="list-disc pl-5 font-body text-[14px]">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
      <form method="POST" action="{{ route('admin.study-programs.store') }}" class="mt-6 flex flex-col gap-5">
        @csrf
        <div class="flex flex-col gap-1.5"><label for="name" class="font-label text-[14px] font-semibold text-on-surface">Nama</label><input id="name" name="name" required value="{{ old('name') }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
        <div class="flex flex-col gap-1.5"><label for="icon" class="font-label text-[14px] font-semibold text-on-surface">Ikon (nama Material Symbol, opsional)</label><input id="icon" name="icon" value="{{ old('icon') }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]" placeholder="contoh: school"></div>
        <div class="flex flex-col gap-1.5"><label for="book_count" class="font-label text-[14px] font-semibold text-on-surface">Jumlah Buku (tampilan)</label><input id="book_count" name="book_count" type="number" min="0" value="{{ old('book_count', 0) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
        <div class="flex flex-col gap-1.5"><label for="description" class="font-label text-[14px] font-semibold text-on-surface">Deskripsi</label><textarea id="description" name="description" rows="4" class="rounded-lg border border-outline-variant px-3 py-2 font-body text-[14px]">{{ old('description') }}</textarea></div>
        <div class="flex flex-wrap items-center gap-3 border-t border-outline-variant pt-5">
          <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-primary px-6 font-label text-[14px] font-semibold text-on-primary hover:opacity-95">Simpan</button>
          <a href="{{ route('admin.study-programs.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg px-4 font-label text-[14px] font-semibold text-primary hover:bg-surface-low">Batal</a>
        </div>
      </form>
    </section>
  </div>
</x-admin-layout>
