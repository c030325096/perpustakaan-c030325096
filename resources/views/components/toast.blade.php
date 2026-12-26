@php
    $toasts = [];
    $validationErrors = session('errors');
    if (session('status')) {
        $toasts[] = ['type' => 'success', 'title' => 'Berhasil', 'message' => session('status')];
    }
    if (session('success')) {
        $toasts[] = ['type' => 'success', 'title' => 'Berhasil', 'message' => session('success')];
    }
    if (session('error')) {
        $toasts[] = ['type' => 'error', 'title' => 'Terjadi Kesalahan', 'message' => session('error')];
    }
    if ($validationErrors?->any()) {
        $toasts[] = ['type' => 'error', 'title' => 'Periksa Kembali Data Anda', 'message' => $validationErrors->first()];
    }
@endphp
@if ($toasts)
    <div x-data="{ visible: true }" x-init="setTimeout(() => visible = false, 6000)" @keydown.escape.window="visible = false"
         class="pointer-events-none fixed bottom-6 right-6 z-50 flex w-full max-w-sm flex-col gap-3 px-4 sm:px-0"
         role="status" aria-live="polite">
        @foreach ($toasts as $toast)
            <div x-cloak x-show="visible"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-3 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-3 scale-95"
                 class="pointer-events-auto flex items-start gap-3 rounded-2xl border p-4 shadow-xl {{ $toast['type'] === 'error' ? 'border-error/30 bg-error-container text-on-error-container' : 'border-secondary/30 bg-primary text-on-primary' }}">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $toast['type'] === 'error' ? 'bg-error text-on-error' : 'bg-secondary text-on-secondary' }}">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $toast['type'] === 'error' ? 'error' : 'check_circle' }}</span>
                </div>
                <div class="flex flex-1 flex-col gap-0.5">
                    <p class="font-headline text-[14px] font-bold">{{ $toast['title'] }}</p>
                    <p class="font-body text-[13px] leading-[20px] {{ $toast['type'] === 'error' ? '' : 'text-primary-container' }}">{{ $toast['message'] }}</p>
                </div>
                <button type="button" @click="visible = false" aria-label="Tutup notifikasi"
                        class="rounded p-1 {{ $toast['type'] === 'error' ? 'hover:bg-error/10' : 'text-primary-container hover:text-on-primary' }}">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                </button>
            </div>
        @endforeach
    </div>
@endif
