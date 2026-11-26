<div {{ $attributes->merge(['class' => 'inline-flex aspect-square items-center justify-center overflow-hidden border-2 border-zinc-900 bg-white']) }}>
    <img
        src="{{ asset('uploads/2026/08/f.png') }}"
        alt="F+ Construction Logo"
        class="h-full w-full object-contain"
        onerror="this.onerror=null; this.src='{{ asset('assets/logo.png') }}';"
    />
</div>
