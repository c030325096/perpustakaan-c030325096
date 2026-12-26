<x-admin-layout title="Ubah Berita">
  <div class="mx-auto max-w-3xl">
    <div class="mb-5"><a href="{{ route('admin.news.index') }}" class="inline-flex min-h-[40px] items-center gap-1 font-label text-[14px] font-semibold text-primary hover:underline"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span><span>Kembali</span></a></div>
    <section class="rounded-xl border border-outline-variant bg-surface-lowest p-6 shadow-sm sm:p-8">
      <h2 class="font-headline text-[20px] font-bold text-on-surface">Ubah Berita</h2>
      @if ($errors->any())<div class="mt-5 rounded-xl border border-error/20 bg-error-container px-4 py-3 text-on-error-container" role="alert"><ul class="list-disc pl-5 font-body text-[14px]">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
      <form method="POST" action="{{ route('admin.news.update', $item) }}" enctype="multipart/form-data" class="mt-6 flex flex-col gap-5">
        @csrf @method('PUT')
        <div class="flex flex-col gap-1.5"><label for="title" class="font-label text-[14px] font-semibold text-on-surface">Judul</label><input id="title" name="title" required value="{{ old('title', $item->title) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px] focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20"></div>
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
          <div class="flex flex-col gap-1.5"><label for="category" class="font-label text-[14px] font-semibold text-on-surface">Kategori</label><input id="category" name="category" value="{{ old('category', $item->category) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px] focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20"></div>
          <div class="flex flex-col gap-1.5"><label for="author" class="font-label text-[14px] font-semibold text-on-surface">Penulis</label><input id="author" name="author" value="{{ old('author', $item->author) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px] focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20"></div>
        </div>
        <div class="flex flex-col gap-1.5"><label for="excerpt" class="font-label text-[14px] font-semibold text-on-surface">Ringkasan</label><textarea id="excerpt" name="excerpt" rows="2" class="rounded-lg border border-outline-variant px-3 py-2 font-body text-[14px] focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">{{ old('excerpt', $item->excerpt) }}</textarea></div>
        <div class="flex flex-col gap-1.5"><label for="body" class="font-label text-[14px] font-semibold text-on-surface">Isi berita</label><textarea id="body" name="body" rows="8" required class="rounded-lg border border-outline-variant px-3 py-2 font-body text-[14px] focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">{{ old('body', $item->body) }}</textarea></div>
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
          <div class="flex flex-col gap-1.5">
            <label for="image" class="font-label text-[14px] font-semibold text-on-surface">Gambar (ganti opsional)</label>
            <input id="image" name="image" type="file" accept="image/*" class="font-body text-[14px]">
            @if ($item->image)<p class="font-label text-[12px] text-on-surface-variant">Gambar saat ini tersimpan.</p>@endif
          </div>
          <div class="flex flex-col gap-1.5"><label for="published_at" class="font-label text-[14px] font-semibold text-on-surface">Tanggal terbit</label><input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', optional($item->published_at)->format('Y-m-d\TH:i')) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px] focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20"></div>
        </div>
        <label class="inline-flex items-center gap-2 font-body text-[14px] text-on-surface"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published)) class="h-4 w-4 rounded border-outline-variant text-primary"> Terbitkan</label>
        <div class="flex flex-wrap items-center gap-3 border-t border-outline-variant pt-5">
          <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-primary px-6 font-label text-[14px] font-semibold text-on-primary hover:opacity-95">Simpan Perubahan</button>
          <a href="{{ route('admin.news.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg px-4 font-label text-[14px] font-semibold text-primary hover:bg-surface-low">Batal</a>
        </div>
      </form>
    </section>
  </div>
</x-admin-layout>
