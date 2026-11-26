@php
    $message = session('success') ?? session('status') ?? session('error');
    $isError = session()->has('error');
@endphp

@if ($message)
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 5000)"
        x-transition
        role="alert"
        class="fixed bottom-6 right-6 z-50 max-w-md border-2 border-zinc-900 px-5 py-4 shadow-[6px_6px_0px_#0F0F0F] {{ $isError ? 'bg-[#E60000] text-white' : 'bg-white text-zinc-900' }}"
    >
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="font-mono text-[10px] uppercase tracking-widest {{ $isError ? 'text-white/80' : 'text-zinc-500' }}">
                    {{ $isError ? 'System Alert' : 'Notification' }}
                </p>
                <p class="mt-1 text-sm font-semibold">{{ $message }}</p>
            </div>

            <button
                type="button"
                @click="show = false"
                aria-label="Close notification"
                class="font-mono text-xs font-bold opacity-75 hover:opacity-100"
            >
                [&times;]
            </button>
        </div>
    </div>
@endif
