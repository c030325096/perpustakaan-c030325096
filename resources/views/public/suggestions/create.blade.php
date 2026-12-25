<x-public-layout title="Usulan Buku">
    <section class="bg-primary text-on-primary">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-1 px-4 py-8 sm:px-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-label text-[12px] font-semibold text-primary-container">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a><span aria-hidden="true">/</span><span class="text-on-primary">Usulan Buku</span>
            </nav>
            <h1 class="font-headline text-[28px] font-bold leading-[36px] lg:text-[32px] lg:leading-[40px]">Form Usulan Pengadaan Buku</h1>
            <p class="max-w-prose font-body text-[16px] leading-[26px] text-primary-container">Bantu kami melengkapi koleksi perpustakaan. Ajukan referensi buku teks, literatur riset, atau buku ajar yang dibutuhkan untuk perkuliahan.</p>
        </div>
    </section>

    <section class="bg-surface">
        <div class="mx-auto grid max-w-[1280px] grid-cols-1 items-start gap-8 px-4 py-10 sm:px-6 lg:grid-cols-12">
            <aside class="flex flex-col gap-4 lg:col-span-4">
                <div class="rounded-xl border border-outline-variant bg-surface-lowest p-6 shadow-sm">
                    <h2 class="font-headline text-[20px] font-bold text-on-surface">Panduan Pengusulan</h2>
                    <ul class="mt-4 flex flex-col gap-3 font-body text-[14px] leading-[22px] text-on-surface-variant">
                        <li class="flex gap-3"><span class="material-symbols-outlined mt-0.5 shrink-0 text-secondary" aria-hidden="true">check_circle</span><span>Terbuka untuk seluruh dosen, mahasiswa aktif, dan tenaga kependidikan Universitas Nusantara.</span></li>
                        <li class="flex gap-3"><span class="material-symbols-outlined mt-0.5 shrink-0 text-secondary" aria-hidden="true">check_circle</span><span>Pastikan buku relevan dengan kurikulum, riset, atau kebutuhan pembelajaran.</span></li>
                        <li class="flex gap-3"><span class="material-symbols-outlined mt-0.5 shrink-0 text-secondary" aria-hidden="true">check_circle</span><span>Isi data buku selengkap mungkin agar proses verifikasi lebih cepat.</span></li>
                        <li class="flex gap-3"><span class="material-symbols-outlined mt-0.5 shrink-0 text-secondary" aria-hidden="true">check_circle</span><span>Usulan akan ditinjau oleh tim perpustakaan dalam 3-5 hari kerja.</span></li>
                    </ul>
                </div>
                <div class="rounded-xl border border-outline-variant bg-surface-low p-5">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined mt-0.5 text-primary" aria-hidden="true">info</span>
                        <div>
                            <h3 class="font-headline text-[16px] font-bold text-on-surface">Butuh bantuan?</h3>
                            <p class="mt-1 font-body text-[14px] leading-[22px] text-on-surface-variant">Hubungi layanan referensi di <span class="font-semibold text-on-surface">pustaka@kampus.ac.id</span> atau kunjungi meja layanan lantai 1.</p>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="lg:col-span-8">
                <div class="rounded-xl border border-outline-variant bg-surface-lowest p-5 shadow-sm sm:p-8">
                    @if (session('success'))
                        <div class="mb-6 flex gap-3 rounded-xl border border-secondary/20 bg-success-container px-4 py-3 text-on-success-container" role="status">
                            <span class="material-symbols-outlined mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                            <p class="font-body text-[14px] leading-[22px]">{{ session('success') }}</p>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-error/20 bg-error-container px-4 py-3 text-on-error-container" role="alert">
                            <div class="flex gap-3">
                                <span class="material-symbols-outlined mt-0.5 shrink-0" aria-hidden="true">error</span>
                                <div>
                                    <p class="font-label text-[14px] font-semibold">Periksa kembali data Anda.</p>
                                    <ul class="mt-1 list-disc pl-5 font-body text-[14px]">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('suggestions.store') }}" method="POST" class="flex flex-col gap-5" x-data="{ submitting: false }" @submit="submitting = true">
                        @csrf
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div class="flex flex-col gap-1.5">
                                <label for="nama" class="font-label text-[14px] font-semibold text-on-surface">Nama Lengkap <span class="text-error">*</span></label>
                                <input id="nama" name="nama" type="text" required value="{{ old('nama') }}" placeholder="Contoh: Rina Kartika, M.Kom." class="min-h-[44px] rounded-lg border border-outline-variant bg-surface-lowest px-3 font-body text-[14px] focus:border-primary focus:ring-1 focus:ring-primary">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label for="email" class="font-label text-[14px] font-semibold text-on-surface">Email Kampus <span class="text-error">*</span></label>
                                <input id="email" name="email" type="email" required value="{{ old('email') }}" placeholder="nama@kampus.ac.id" class="min-h-[44px] rounded-lg border border-outline-variant bg-surface-lowest px-3 font-body text-[14px] focus:border-primary focus:ring-1 focus:ring-primary">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label for="prodi" class="font-label text-[14px] font-semibold text-on-surface">Program Studi / Unit <span class="text-error">*</span></label>
                                <select id="prodi" name="prodi" required class="min-h-[44px] rounded-lg border border-outline-variant bg-surface-lowest px-3 font-body text-[14px] focus:border-primary focus:ring-1 focus:ring-primary">
                                    <option value="">Pilih program studi</option>
                                    @foreach (['Teknik Informatika', 'Manajemen', 'Ilmu Kesehatan', 'Ilmu Hukum', 'Unit Perpustakaan'] as $prodi)
                                        <option value="{{ $prodi }}" @selected(old('prodi') === $prodi)>{{ $prodi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label for="kategori" class="font-label text-[14px] font-semibold text-on-surface">Kategori Bidang Ilmu <span class="text-error">*</span></label>
                                <select id="kategori" name="kategori" required class="min-h-[44px] rounded-lg border border-outline-variant bg-surface-lowest px-3 font-body text-[14px] focus:border-primary focus:ring-1 focus:ring-primary">
                                    <option value="">Pilih kategori</option>
                                    @foreach (['Teknologi Informasi', 'Metodologi Penelitian', 'Ekonomi & Bisnis', 'Kesehatan', 'Hukum & Sosial'] as $kategori)
                                        <option value="{{ $kategori }}" @selected(old('kategori') === $kategori)>{{ $kategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex flex-col gap-1.5 sm:col-span-2 lg:col-span-1">
                                <label for="judul" class="font-label text-[14px] font-semibold text-on-surface">Judul Buku <span class="text-error">*</span></label>
                                <input id="judul" name="judul" type="text" required value="{{ old('judul') }}" placeholder="Masukkan judul lengkap buku" class="min-h-[44px] rounded-lg border border-outline-variant bg-surface-lowest px-3 font-body text-[14px] focus:border-primary focus:ring-1 focus:ring-primary">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label for="tahun" class="font-label text-[14px] font-semibold text-on-surface">Tahun Terbit</label>
                                <input id="tahun" name="tahun" type="text" inputmode="numeric" value="{{ old('tahun') }}" placeholder="Contoh: 2025" class="min-h-[44px] rounded-lg border border-outline-variant bg-surface-lowest px-3 font-body text-[14px] focus:border-primary focus:ring-1 focus:ring-primary">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label for="penulis" class="font-label text-[14px] font-semibold text-on-surface">Penulis <span class="text-error">*</span></label>
                                <input id="penulis" name="penulis" type="text" required value="{{ old('penulis') }}" placeholder="Nama penulis atau editor" class="min-h-[44px] rounded-lg border border-outline-variant bg-surface-lowest px-3 font-body text-[14px] focus:border-primary focus:ring-1 focus:ring-primary">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label for="isbn" class="font-label text-[14px] font-semibold text-on-surface">ISBN / Penerbit (Opsional)</label>
                                <input id="isbn" name="isbn" type="text" value="{{ old('isbn') }}" placeholder="Nomor ISBN atau nama penerbit" class="min-h-[44px] rounded-lg border border-outline-variant bg-surface-lowest px-3 font-body text-[14px] focus:border-primary focus:ring-1 focus:ring-primary">
                            </div>
                            <div class="flex flex-col gap-1.5 sm:col-span-2">
                                <label for="alasan" class="font-label text-[14px] font-semibold text-on-surface">Alasan Pengusulan <span class="text-error">*</span></label>
                                <textarea id="alasan" name="alasan" rows="4" required placeholder="Jelaskan relevansi buku ini dengan mata kuliah, tugas akhir, atau riset Anda..." class="rounded-lg border border-outline-variant bg-surface-lowest px-3 py-2 font-body text-[14px] leading-[22px] focus:border-primary focus:ring-1 focus:ring-primary">{{ old('alasan') }}</textarea>
                            </div>
                        </div>

                        <p class="font-body text-[12px] leading-[18px] text-on-surface-variant">Dengan mengirim formulir ini, data Anda digunakan untuk keperluan tindak lanjut usulan pengadaan koleksi perpustakaan.</p>

                        <div class="flex flex-wrap items-center gap-3 border-t border-outline-variant pt-5">
                            <button type="submit" :disabled="submitting" class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg bg-secondary px-6 font-label text-[14px] font-semibold text-on-secondary transition hover:opacity-95 disabled:cursor-not-allowed disabled:opacity-70">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true" x-text="submitting ? 'hourglass_top' : 'send'">send</span>
                                <span x-text="submitting ? 'Mengirim...' : 'Kirim Usulan'">Kirim Usulan</span>
                            </button>
                            <a href="{{ route('catalog.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg px-4 font-label text-[14px] font-semibold text-primary hover:bg-surface-low">Lihat Katalog Dulu</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
