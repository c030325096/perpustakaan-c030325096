<x-admin-layout title="Manajemen Pengguna">
    <div class="flex flex-col gap-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="font-body text-[14px] text-on-surface-variant">Kelola akun admin dan editor yang dapat mengakses dashboard.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex min-h-[44px] items-center gap-2 rounded-lg bg-primary px-5 font-label text-[14px] font-semibold text-on-primary shadow-sm hover:opacity-95">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person_add</span>
                <span>Tambah Pengguna</span>
            </a>
        </div>

        <section class="overflow-hidden rounded-xl border border-outline-variant bg-surface-lowest shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left">
                    <thead class="bg-surface-low">
                        <tr>
                            <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Nama</th>
                            <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Email</th>
                            <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Peran</th>
                            <th class="px-5 py-3 font-label text-[12px] font-semibold uppercase tracking-[0.04em] text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($users as $user)
                            <tr>
                                <td class="px-5 py-3">
                                    <div class="font-body text-[14px] font-medium text-on-surface">{{ $user->name }}</div>
                                    @if ($user->is(auth()->user()))
                                        <div class="font-label text-[11px] text-on-surface-variant">Akun Anda</div>
                                    @endif
                                </td>
                                <td class="px-5 py-3 font-body text-[14px] text-on-surface-variant">{{ $user->email }}</td>
                                <td class="px-5 py-3">
                                    <span @class(['inline-flex rounded-full px-2.5 py-1 font-label text-[11px] font-semibold', 'bg-primary-container text-on-primary-container' => $user->role === 'admin', 'bg-secondary-container text-on-secondary-container' => $user->role === 'editor'])>
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex min-h-[36px] items-center rounded-lg border border-outline-variant px-3 font-label text-[12px] font-semibold text-primary hover:bg-surface-low">Ubah</a>
                                        @if (! $user->is(auth()->user()))
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex min-h-[36px] items-center rounded-lg border border-error/30 px-3 font-label text-[12px] font-semibold text-error hover:bg-error-container/40">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages())
                <div class="border-t border-outline-variant px-5 py-4">{{ $users->links() }}</div>
            @endif
        </section>
    </div>
</x-admin-layout>
