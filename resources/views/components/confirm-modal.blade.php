<div x-data="{
        open: false,
        action: '',
        title: 'Konfirmasi Hapus Data',
        message: 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
        confirmLabel: 'Ya, Hapus Data',
     }"
     @confirm-delete.window="
        action = $event.detail.action;
        title = $event.detail.title || 'Konfirmasi Hapus Data';
        message = $event.detail.message || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
        confirmLabel = $event.detail.confirmLabel || 'Ya, Hapus Data';
        open = true;
     "
     @keydown.escape.window="open = false">
    <div x-cloak x-show="open" x-transition.opacity.duration.200ms
         class="fixed inset-0 z-50 flex items-center justify-center bg-primary/50 p-4 backdrop-blur-sm"
         role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title" @click.self="open = false">
        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-2"
             class="w-full max-w-md rounded-2xl border border-outline-variant bg-surface-lowest p-6 shadow-xl">
            <div class="flex items-start gap-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-error-container text-error">
                    <span class="material-symbols-outlined" aria-hidden="true">delete_forever</span>
                </div>
                <div class="flex flex-col gap-1">
                    <h3 id="confirm-modal-title" x-text="title" class="font-headline text-[20px] font-bold leading-[28px] text-on-surface">Konfirmasi Hapus Data</h3>
                    <p x-text="message" class="font-body text-[14px] leading-[22px] text-on-surface-variant"></p>
                </div>
            </div>
            <form :action="action" method="POST" class="mt-6 flex items-center justify-end gap-3 border-t border-outline-variant pt-4">
                @csrf
                @method('DELETE')
                <button type="button" @click="open = false" class="inline-flex min-h-[44px] items-center rounded-lg border border-outline-variant bg-surface-lowest px-4 font-label text-[14px] font-semibold text-on-surface hover:bg-surface-low">Batal</button>
                <button type="submit" x-text="confirmLabel" class="inline-flex min-h-[44px] items-center rounded-lg bg-error px-5 font-label text-[14px] font-semibold text-on-error shadow-sm hover:opacity-95">Ya, Hapus Data</button>
            </form>
        </div>
    </div>
</div>
