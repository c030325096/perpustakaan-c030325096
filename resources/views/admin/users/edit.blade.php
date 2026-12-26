<x-admin-layout title="Ubah Pengguna">
    <div class="mx-auto max-w-2xl">
        <div class="mb-5">
            <a href="{{ route('admin.users.index') }}" class="inline-flex min-h-[40px] items-center gap-1 font-label text-[14px] font-semibold text-primary hover:underline">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span><span>Kembali ke daftar pengguna</span>
            </a>
        </div>

        <section class="rounded-xl border border-outline-variant bg-surface-lowest p-6 shadow-sm sm:p-8">
            <h2 class="font-headline text-[20px] font-bold text-on-surface">Ubah Akun</h2>
            <p class="mt-1 font-body text-[14px] text-on-surface-variant">Perbarui data atau peran pengguna. Kosongkan kata sandi jika tidak ingin mengubahnya.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-error/20 bg-error-container px-4 py-3 text-on-error-container" role="alert">
                    <ul class="list-disc pl-5 font-body text-[14px]">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-6 flex flex-col gap-5">
                @csrf
                @method('PUT')
                <div class="flex flex-col gap-1.5">
                    <label for="name" class="font-label text-[14px] font-semibold text-on-surface">Nama</label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px] focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="email" class="font-label text-[14px] font-semibold text-on-surface">Email</label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px] focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="role" class="font-label text-[14px] font-semibold text-on-surface">Peran</label>
                    <select id="role" name="role" required class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px] focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                        <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor</option>
                    </select>
                </div>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="password" class="font-label text-[14px] font-semibold text-on-surface">Kata Sandi Baru <span class="font-normal text-on-surface-variant">(opsional)</span></label>
                        <input id="password" name="password" type="password" autocomplete="new-password" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px] focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="password_confirmation" class="font-label text-[14px] font-semibold text-on-surface">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="min-h-[44px] rounded-lg border border-outline-variant px-3 font-body text-[14px] focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-3 border-t border-outline-variant pt-5">
                    <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-primary px-6 font-label text-[14px] font-semibold text-on-primary hover:opacity-95">Simpan Perubahan</button>
                    <a href="{{ route('admin.users.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg px-4 font-label text-[14px] font-semibold text-primary hover:bg-surface-low">Batal</a>
                </div>
            </form>
        </section>
    </div>
</x-admin-layout>
