<x-auth-layout title="Masuk Dashboard">
    <section class="bg-surface min-h-screen flex flex-col">
        <div class="mx-auto grid max-w-[1280px] grid-cols-1 lg:grid-cols-12">
            <div class="hidden lg:col-span-5 lg:flex lg:flex-col lg:justify-between bg-primary text-on-primary p-10 xl:p-14 min-h-[640px]">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-surface-lowest/10 ring-1 ring-primary-container/30">
                        <span class="material-symbols-outlined" aria-hidden="true">menu_book</span>
                    </div>
                    <div>
                        <p class="font-headline text-[18px] font-bold">Pustaka Kampus</p>
                        <p class="font-label text-[12px] font-semibold text-primary-container">Universitas Nusantara</p>
                    </div>
                </div>
                <div class="flex flex-col gap-5">
                    <span class="inline-flex w-fit items-center gap-2 rounded-full border border-primary-container/30 bg-surface-lowest/10 px-3 py-1 font-label text-[12px] font-semibold text-primary-container">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">admin_panel_settings</span>
                        Portal Pengelola Perpustakaan
                    </span>
                    <h1 class="font-display text-[40px] font-extrabold leading-[48px] tracking-[-0.5px]">Kelola koleksi dan layanan dengan mudah.</h1>
                    <p class="max-w-sm font-body text-[16px] leading-[26px] text-primary-container">Masuk ke dashboard admin untuk memperbarui katalog, berita, pengumuman, dan layanan perpustakaan kampus.</p>
                </div>
                <p class="font-body text-[12px] text-primary-container/80">&copy; {{ date('Y') }} Pustaka Kampus Universitas Nusantara</p>
            </div>

            <div class="col-span-1 lg:col-span-7 flex items-center justify-center px-4 py-10 sm:px-6 lg:px-10">
                <div class="w-full max-w-[440px]">
                    <div class="mb-8 flex items-center gap-3 lg:hidden">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary text-on-primary">
                            <span class="material-symbols-outlined" aria-hidden="true">menu_book</span>
                        </div>
                        <div>
                            <p class="font-headline text-[16px] font-bold text-primary">Pustaka Kampus</p>
                            <p class="font-label text-[12px] font-semibold text-on-surface-variant">Dashboard Admin</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h2 class="font-headline text-[28px] font-bold leading-[36px] text-on-surface lg:text-[32px]">Masuk Dashboard</h2>
                        <p class="font-body text-[14px] leading-[22px] text-on-surface-variant">Masukkan email institusi dan kata sandi staf Anda untuk melanjutkan.</p>
                    </div>

                    @if ($errors->any())
                        <div class="mt-6 flex items-start gap-3 rounded-xl border border-error/20 bg-error-container px-4 py-3 text-on-error-container" role="alert">
                            <span class="material-symbols-outlined mt-0.5 shrink-0" aria-hidden="true">error</span>
                            <p class="font-body text-[14px] leading-[22px]">{{ $errors->first() }}</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="mt-6 flex flex-col gap-5 rounded-xl border border-outline-variant bg-surface-lowest p-6 shadow-sm sm:p-8" x-data="{ show: false, submitting: false }" @submit="submitting = true">
                        @csrf
                        <div class="flex flex-col gap-1.5">
                            <label for="email" class="font-label text-[14px] font-semibold text-on-surface">Email</label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">mail</span>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" autofocus
                                       placeholder="nama@kampus.ac.id"
                                       class="min-h-[44px] w-full rounded-lg border border-outline-variant bg-surface-lowest py-2.5 pl-10 pr-3 font-body text-[14px] text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20 @error('email') border-error @enderror">
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="password" class="font-label text-[14px] font-semibold text-on-surface">Kata Sandi</label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">lock</span>
                                <input id="password" name="password" :type="show ? 'text' : 'password'" required autocomplete="current-password"
                                       placeholder="Masukkan kata sandi"
                                       class="min-h-[44px] w-full rounded-lg border border-outline-variant bg-surface-lowest py-2.5 pl-10 pr-11 font-body text-[14px] text-on-surface placeholder:text-on-surface-variant/70 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                                <button type="button" @click="show = !show" :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                        class="absolute right-1 top-1/2 inline-flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-lg text-on-surface-variant hover:bg-surface-low hover:text-on-surface">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true" x-text="show ? 'visibility_off' : 'visibility'">visibility</span>
                                </button>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <label class="inline-flex items-center gap-2 font-body text-[14px] text-on-surface">
                                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-secondary">
                                <span>Ingat saya</span>
                            </label>
                            <span class="font-label text-[13px] text-on-surface-variant">Lupa kata sandi? Hubungi admin.</span>
                        </div>

                        <button type="submit" :disabled="submitting"
                                class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-lg bg-primary px-5 font-label text-[14px] font-semibold text-on-primary shadow-sm transition hover:opacity-95 disabled:cursor-not-allowed disabled:opacity-75">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true" x-show="submitting" x-cloak>progress_activity</span>
                            <span x-text="submitting ? 'Memproses...' : 'Masuk'">Masuk</span>
                        </button>
                    </form>

                    <p class="mt-6 text-center font-body text-[13px] text-on-surface-variant">
                        <a href="{{ route('home') }}" class="font-semibold text-secondary hover:underline">&larr; Kembali ke beranda</a>
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-auth-layout>
