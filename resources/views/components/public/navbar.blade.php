<div x-data="{ mobileOpen: false }" class="relative z-50">
    <!-- Top Swiss Navigation Bar -->
    <header class="fx-navbar">
        <a href="{{ request()->routeIs('home') ? '#premotio-scene' : route('home') }}" class="fx-brand">
            <div class="fx-logo-box">
                <img
                    src="{{ asset('assets/logo.jpg') }}"
                    alt="F+ Construction Hard-Hat Logo"
                    onerror="this.onerror=null; this.src='{{ asset('assets/logo.png') }}';"
                />
            </div>
            <span>F<span style="color:var(--brand-primary)">+</span> CONSTRUCTION</span>
        </a>

        <nav class="fx-nav-links" aria-label="Primary Navigation">
            <a href="{{ route('home') }}#orbital">Portfolio</a>
            <a href="{{ route('home') }}#directory">Capabilities</a>
            <a href="{{ route('home') }}#estimator">Cost Estimator</a>
            <a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.*') ? 'active' : '' }}">Materials Dispatch</a>
            <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'active' : '' }}">Turnkey Services</a>
        </nav>

        <div class="flex items-center gap-2.5">
            @php($navCartCount = collect(session('cart', []))->sum('quantity'))
            <a href="{{ route('cart.index') }}" class="fx-pill-btn secondary hidden sm:inline-flex">
                Cart @if ($navCartCount > 0)<span class="ml-1 font-mono font-black text-[#E60000]">({{ $navCartCount }})</span>@endif
            </a>

            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="fx-pill-btn">
                    {{ auth()->user()->isAdmin() ? 'Admin Portal' : 'Dashboard' }} &rarr;
                </a>
            @else
                <a href="{{ route('login') }}" class="fx-pill-btn">
                    Portal &rarr;
                </a>
            @endauth

            <!-- Mobile Drawer Toggle -->
            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                aria-label="Toggle navigation menu"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 border-2 border-zinc-900 bg-white text-zinc-900 hover:bg-zinc-900 hover:text-white transition"
            >
                <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="mobileOpen" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div
        x-show="mobileOpen"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        @click.outside="mobileOpen = false"
        style="display: none;"
        class="lg:hidden fixed top-[72px] inset-x-0 z-40 bg-[#FBFBF9] border-b-2 border-zinc-900 shadow-xl px-6 py-5"
    >
        <nav class="flex flex-col space-y-3 font-mono text-xs uppercase tracking-wider">
            <a @click="mobileOpen = false" href="{{ route('home') }}#orbital" class="py-1.5 text-zinc-700 hover:text-[#E60000]">Portfolio</a>
            <a @click="mobileOpen = false" href="{{ route('home') }}#directory" class="py-1.5 text-zinc-700 hover:text-[#E60000]">Capabilities</a>
            <a @click="mobileOpen = false" href="{{ route('home') }}#estimator" class="py-1.5 text-zinc-700 hover:text-[#E60000]">Cost Estimator</a>
            <a @click="mobileOpen = false" href="{{ route('shop.index') }}" class="py-1.5 text-zinc-700 hover:text-[#E60000]">Materials Dispatch</a>
            <a @click="mobileOpen = false" href="{{ route('services.index') }}" class="py-1.5 text-zinc-700 hover:text-[#E60000]">Turnkey Services</a>
            <a @click="mobileOpen = false" href="{{ route('cart.index') }}" class="py-1.5 text-zinc-700 hover:text-[#E60000]">Dispatch Cart</a>

            <div class="pt-3 border-t border-zinc-200 flex flex-wrap gap-2">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="fx-pill-btn">
                        {{ auth()->user()->isAdmin() ? 'Admin Portal' : 'Dashboard' }} &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}" class="fx-pill-btn">Sign In &rarr;</a>
                    <a href="{{ route('register') }}" class="fx-pill-btn secondary">Register</a>
                @endauth
            </div>
        </nav>
    </div>
</div>
