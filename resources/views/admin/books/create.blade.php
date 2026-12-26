<x-admin-layout title="Tambah Buku">
  <div class="mx-auto max-w-4xl">
    <div class="mb-5"><a href="{{ route('admin.books.index') }}" class="inline-flex min-h-[40px] items-center gap-1 font-label text-[14px] font-semibold text-primary hover:underline"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span><span>Kembali</span></a></div>
    <section class="rounded-xl border border-outline-variant bg-surface-lowest p-6 shadow-sm sm:p-8">
      <h2 class="font-headline text-[20px] font-bold text-on-surface">Tambah Buku</h2>
      @if ($errors->any())<div class="mt-5 rounded-xl border border-error/20 bg-error-container px-4 py-3 text-on-error-container" role="alert"><ul class="list-disc pl-5 font-body text-[14px]">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
      <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data" class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
        @csrf
        <div class="sm:col-span-2 flex flex-col gap-1.5"><label for="title" class="font-label text-[14px] font-semibold text-on-surface">Judul</label><input id="title" name="title" required value="{{ old('title') }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
        <div class="flex flex-col gap-1.5"><label for="author" class="font-label text-[14px] font-semibold text-on-surface">Penulis</label><input id="author" name="author" required value="{{ old('author') }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
        <div class="flex flex-col gap-1.5"><label for="publisher" class="font-label text-[14px] font-semibold text-on-surface">Penerbit</label><input id="publisher" name="publisher" value="{{ old('publisher') }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
        <div class="flex flex-col gap-1.5"><label for="year" class="font-label text-[14px] font-semibold text-on-surface">Tahun</label><input id="year" name="year" value="{{ old('year') }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
        <div class="flex flex-col gap-1.5"><label for="isbn" class="font-label text-[14px] font-semibold text-on-surface">ISBN</label><input id="isbn" name="isbn" value="{{ old('isbn') }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
        <div class="flex flex-col gap-1.5"><label for="category" class="font-label text-[14px] font-semibold text-on-surface">Kategori</label><input id="category" name="category" value="{{ old('category') }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
        <div class="flex flex-col gap-1.5"><label for="program_studi" class="font-label text-[14px] font-semibold text-on-surface">Program Studi</label><input id="program_studi" name="program_studi" value="{{ old('program_studi') }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
        <div class="flex flex-col gap-1.5"><label for="call_number" class="font-label text-[14px] font-semibold text-on-surface">Nomor Panggil</label><input id="call_number" name="call_number" value="{{ old('call_number') }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
        <div class="flex flex-col gap-1.5"><label for="location" class="font-label text-[14px] font-semibold text-on-surface">Lokasi Rak</label><input id="location" name="location" value="{{ old('location') }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
        <div class="flex flex-col gap-1.5"><label for="stock" class="font-label text-[14px] font-semibold text-on-surface">Stok Tersedia</label><input id="stock" name="stock" type="number" min="0" required value="{{ old('stock', 0) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
        <div class="flex flex-col gap-1.5"><label for="total" class="font-label text-[14px] font-semibold text-on-surface">Total Eksemplar</label><input id="total" name="total" type="number" min="0" required value="{{ old('total', 0) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
        <div class="sm:col-span-2 flex flex-col gap-1.5"><label for="synopsis" class="font-label text-[14px] font-semibold text-on-surface">Sinopsis</label><textarea id="synopsis" name="synopsis" rows="4" class="rounded-lg border border-outline-variant px-3 py-2 font-body text-[14px]">{{ old('synopsis') }}</textarea></div>
        <div class="sm:col-span-2 flex flex-col gap-1.5"><label for="cover" class="font-label text-[14px] font-semibold text-on-surface">Sampul (opsional)</label><input id="cover" name="cover" type="file" accept="image/*" class="font-body text-[14px]"></div>
        <div class="sm:col-span-2"><label class="inline-flex items-center gap-2 font-body text-[14px] text-on-surface"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', true)) class="h-4 w-4 rounded border-outline-variant text-primary"> Terbitkan di katalog</label></div>
        <div class="sm:col-span-2 flex flex-wrap items-center gap-3 border-t border-outline-variant pt-5">
          <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-primary px-6 font-label text-[14px] font-semibold text-on-primary hover:opacity-95">Simpan</button>
          <a href="{{ route('admin.books.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg px-4 font-label text-[14px] font-semibold text-primary hover:bg-surface-low">Batal</a>
        </div>
      </form>
    </section>
  </div>
</x-admin-layout>
