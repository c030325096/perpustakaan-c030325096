<x-admin-layout title="Sambutan & Visi-Misi">
  <div class="mx-auto max-w-4xl">
    <section class="rounded-xl border border-outline-variant bg-surface-lowest p-6 shadow-sm sm:p-8">
      <h2 class="font-headline text-[20px] font-bold text-on-surface">Profil, Sambutan, dan Visi-Misi</h2>
      <p class="mt-1 font-body text-[14px] text-on-surface-variant">Konten ini ditampilkan pada halaman publik.</p>
      @if ($errors->any())<div class="mt-5 rounded-xl border border-error/20 bg-error-container px-4 py-3 text-on-error-container" role="alert"><ul class="list-disc pl-5 font-body text-[14px]">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
      <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="mt-6 flex flex-col gap-6">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
          <div class="sm:col-span-2 flex flex-col gap-1.5"><label for="hero_title" class="font-label text-[14px] font-semibold text-on-surface">Judul Hero</label><input id="hero_title" name="hero_title" value="{{ old('hero_title', $profile->hero_title) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
          <div class="sm:col-span-2 flex flex-col gap-1.5"><label for="hero_description" class="font-label text-[14px] font-semibold text-on-surface">Deskripsi Hero</label><textarea id="hero_description" name="hero_description" rows="3" class="rounded-lg border border-outline-variant px-3 py-2 font-body text-[14px]">{{ old('hero_description', $profile->hero_description) }}</textarea></div>
        </div>

        <div class="border-t border-outline-variant pt-5">
          <h3 class="font-headline text-[16px] font-bold text-on-surface">Sambutan</h3>
          <div class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div class="flex flex-col gap-1.5"><label for="greeting_name" class="font-label text-[14px] font-semibold text-on-surface">Nama</label><input id="greeting_name" name="greeting_name" value="{{ old('greeting_name', $profile->greeting_name) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
            <div class="flex flex-col gap-1.5"><label for="greeting_title" class="font-label text-[14px] font-semibold text-on-surface">Jabatan</label><input id="greeting_title" name="greeting_title" value="{{ old('greeting_title', $profile->greeting_title) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
            <div class="sm:col-span-2 flex flex-col gap-1.5"><label for="greeting_body" class="font-label text-[14px] font-semibold text-on-surface">Isi Sambutan</label><textarea id="greeting_body" name="greeting_body" rows="5" class="rounded-lg border border-outline-variant px-3 py-2 font-body text-[14px]">{{ old('greeting_body', $profile->greeting_body) }}</textarea></div>
            <div class="sm:col-span-2 flex flex-col gap-1.5"><label for="greeting_photo" class="font-label text-[14px] font-semibold text-on-surface">Foto (opsional)</label><input id="greeting_photo" name="greeting_photo" type="file" accept="image/*" class="font-body text-[14px]">@if ($profile->greeting_photo)<p class="font-label text-[12px] text-on-surface-variant">Foto saat ini tersimpan.</p>@endif</div>
          </div>
        </div>

        <div class="border-t border-outline-variant pt-5">
          <h3 class="font-headline text-[16px] font-bold text-on-surface">Visi & Misi</h3>
          <div class="mt-4 grid grid-cols-1 gap-5">
            <div class="flex flex-col gap-1.5"><label for="vision" class="font-label text-[14px] font-semibold text-on-surface">Visi</label><textarea id="vision" name="vision" rows="3" class="rounded-lg border border-outline-variant px-3 py-2 font-body text-[14px]">{{ old('vision', $profile->vision) }}</textarea></div>
            <div class="flex flex-col gap-1.5"><label for="mission" class="font-label text-[14px] font-semibold text-on-surface">Misi (satu poin per baris)</label><textarea id="mission" name="mission" rows="5" class="rounded-lg border border-outline-variant px-3 py-2 font-body text-[14px]">{{ old('mission', $profile->mission) }}</textarea></div>
          </div>
        </div>

        <div class="border-t border-outline-variant pt-5">
          <h3 class="font-headline text-[16px] font-bold text-on-surface">Kontak & Jam Layanan</h3>
          <div class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2 flex flex-col gap-1.5"><label for="address" class="font-label text-[14px] font-semibold text-on-surface">Alamat</label><input id="address" name="address" value="{{ old('address', $profile->address) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
            <div class="flex flex-col gap-1.5"><label for="phone" class="font-label text-[14px] font-semibold text-on-surface">Telepon</label><input id="phone" name="phone" value="{{ old('phone', $profile->phone) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
            <div class="flex flex-col gap-1.5"><label for="email" class="font-label text-[14px] font-semibold text-on-surface">Email</label><input id="email" name="email" type="email" value="{{ old('email', $profile->email) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
            <div class="flex flex-col gap-1.5"><label for="service_hours_weekdays" class="font-label text-[14px] font-semibold text-on-surface">Jam Layanan (Senin-Jumat)</label><input id="service_hours_weekdays" name="service_hours_weekdays" value="{{ old('service_hours_weekdays', $profile->service_hours_weekdays) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
            <div class="flex flex-col gap-1.5"><label for="service_hours_saturday" class="font-label text-[14px] font-semibold text-on-surface">Jam Layanan (Sabtu)</label><input id="service_hours_saturday" name="service_hours_saturday" value="{{ old('service_hours_saturday', $profile->service_hours_saturday) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
            <div class="flex flex-col gap-1.5"><label for="service_hours_sunday" class="font-label text-[14px] font-semibold text-on-surface">Jam Layanan (Minggu)</label><input id="service_hours_sunday" name="service_hours_sunday" value="{{ old('service_hours_sunday', $profile->service_hours_sunday) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
            <div class="flex flex-col gap-1.5"><label for="instagram" class="font-label text-[14px] font-semibold text-on-surface">Instagram</label><input id="instagram" name="instagram" value="{{ old('instagram', $profile->instagram) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
            <div class="flex flex-col gap-1.5"><label for="youtube" class="font-label text-[14px] font-semibold text-on-surface">YouTube</label><input id="youtube" name="youtube" value="{{ old('youtube', $profile->youtube) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px]"></div>
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 border-t border-outline-variant pt-5">
          <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-primary px-6 font-label text-[14px] font-semibold text-on-primary hover:opacity-95">Simpan Profil</button>
        </div>
      </form>
    </section>
  </div>
</x-admin-layout>
