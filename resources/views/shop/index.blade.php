<x-public-layout title="Materials Dispatch — F+ Construction">
    @php
        $cartCount = collect(session('cart', []))->sum('quantity');
    @endphp

    <section class="max-w-[1600px] mx-auto px-[5vw] pt-32 pb-20 border-b border-[var(--brand-line)]">
        <div class="flex flex-wrap items-end justify-between gap-6 mb-10">
            <div>
                <div class="fx-table-sub">DIRECT YARD DISPATCH &middot; BRGY. ERMITA, DUMANGAS, ILOILO</div>
                <h1 class="fx-display-title text-[clamp(2.4rem,5vw,4.5rem)] text-zinc-950">
                    Construction <span style="color: var(--brand-primary);">Materials</span> Supply
                </h1>
                <p class="mt-3 max-w-2xl text-sm md:text-base text-zinc-600">
                    ASTM-verified cement, screened river sand, and crushed quarry aggregates ready for direct batch delivery across Panay Island.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('cart.index') }}" class="fx-pill-btn">
                    View Dispatch Cart
                    @if ($cartCount > 0)
                        <span class="ml-1.5 inline-flex items-center justify-center bg-white text-zinc-950 px-1.5 py-0.5 text-[10px] font-mono font-bold">
                            {{ $cartCount }}
                        </span>
                    @endif
                    &rarr;
                </a>
                <a href="{{ route('services.index') }}#quote-form" class="fx-pill-btn secondary">Request Bulk Quote</a>
            </div>
        </div>

        <!-- Category Filter & Search Bar -->
        <div class="mb-10 border-2 border-zinc-900 bg-[#F2F1EC] p-4 md:p-5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('shop.index', array_filter(['search' => $search ?: null])) }}"
                    class="px-3.5 py-1.5 font-mono text-xs font-bold uppercase tracking-wider border-2 border-zinc-900 transition {{ ! $activeCategory ? 'bg-zinc-900 text-white' : 'bg-white text-zinc-900 hover:bg-zinc-900 hover:text-white' }}"
                >
                    All Supplies
                </a>

                @foreach ($categories as $category)
                    <a
                        href="{{ route('shop.index', array_filter(['category' => $category->slug, 'search' => $search ?: null])) }}"
                        class="px-3.5 py-1.5 font-mono text-xs font-bold uppercase tracking-wider border-2 border-zinc-900 transition {{ $activeCategory === $category->slug ? 'bg-[#E60000] text-white border-[#E60000]' : 'bg-white text-zinc-900 hover:bg-zinc-900 hover:text-white' }}"
                    >
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('shop.index') }}" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
                @if ($activeCategory)
                    <input type="hidden" name="category" value="{{ $activeCategory }}" />
                @endif
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search SKU or material..."
                    class="w-full sm:w-64 border-2 border-zinc-900 bg-white px-3 py-1.5 font-mono text-xs text-zinc-900 placeholder:text-zinc-400 focus:outline-none focus:border-[#E60000]"
                />
                <button
                    type="submit"
                    class="px-4 py-1.5 border-2 border-zinc-900 bg-zinc-900 text-white font-mono text-xs font-bold uppercase tracking-wider hover:bg-[#E60000] hover:border-[#E60000] transition"
                >
                    Filter
                </button>
                @if ($activeCategory || $search !== '')
                    <a
                        href="{{ route('shop.index') }}"
                        class="px-3 py-1.5 font-mono text-xs font-bold uppercase underline text-zinc-700 hover:text-[#E60000]"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>

        @if ($products->isEmpty())
            <div class="border-2 border-zinc-900 bg-white p-10 shadow-[6px_6px_0px_#0F0F0F]">
                <p class="font-mono text-xs uppercase tracking-widest text-zinc-500">Catalog Query</p>
                <h2 class="mt-2 text-2xl font-extrabold text-zinc-950">No construction materials matched your filter.</h2>
                <p class="mt-2 text-sm text-zinc-600">Try clearing the category filter or searching for another material name or SKU.</p>
                <div class="mt-6">
                    <a href="{{ route('shop.index') }}" class="fx-pill-btn">Show All Materials &rarr;</a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($products as $product)
                    @php
                        $inStock = $product->stock_qty > 0;
                        $lowStock = $product->stock_qty > 0 && $product->stock_qty <= 25;
                    @endphp

                    <article class="border-2 border-zinc-900 bg-white flex flex-col justify-between shadow-[6px_6px_0px_#0F0F0F]">
                        <div>
                            <div class="relative h-60 w-full overflow-hidden border-b-2 border-zinc-900 bg-[#F2F1EC]">
                                <img
                                    src="{{ $product->image_path ? asset($product->image_path) : asset('assets/materials/portland-cement.png') }}"
                                    alt="{{ $product->name }}"
                                    class="h-full w-full object-cover"
                                />
                                <span class="absolute top-3 right-3 border-2 border-zinc-900 px-2.5 py-1 font-mono text-[10px] font-bold uppercase tracking-wider {{ ! $inStock ? 'bg-[#E60000] text-white' : ($lowStock ? 'bg-amber-300 text-zinc-950' : 'bg-white text-zinc-950') }}">
                                    {{ $product->stockStatus() }}@if ($inStock) ({{ $product->stock_qty }})@endif
                                </span>
                            </div>

                            <div class="p-6">
                                <div class="flex items-center justify-between font-mono text-[11px] uppercase tracking-wider text-zinc-500">
                                    <span>{{ $product->category?->name ?? 'General Supply' }}</span>
                                    <span>{{ $product->sku }}</span>
                                </div>
                                <h2 class="mt-2 text-xl font-extrabold tracking-tight text-zinc-950">
                                    {{ $product->name }}
                                </h2>
                                <p class="mt-2 text-sm text-zinc-600 leading-relaxed">
                                    {{ $product->description }}
                                </p>
                            </div>
                        </div>

                        <div class="px-6 pb-6 pt-4 border-t border-zinc-200 space-y-4">
                            <div class="flex items-baseline justify-between gap-4">
                                <div>
                                    <div class="text-2xl font-black font-mono text-[#E60000]">
                                        &#8369;{{ number_format((float) $product->price, 2) }}
                                    </div>
                                    <div class="text-[11px] font-mono uppercase text-zinc-500">{{ $product->unit }}</div>
                                </div>

                                <a href="{{ route('home') }}#estimator" class="font-mono text-[11px] font-bold uppercase underline text-zinc-600 hover:text-[#E60000]">
                                    BOQ Estimate
                                </a>
                            </div>

                            @if ($inStock)
                                <form action="{{ route('cart.add') }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                    <label for="qty-{{ $product->id }}" class="sr-only">Quantity</label>
                                    <input
                                        id="qty-{{ $product->id }}"
                                        type="number"
                                        name="quantity"
                                        value="1"
                                        min="1"
                                        max="{{ $product->stock_qty }}"
                                        class="w-20 border-2 border-zinc-900 bg-[#FBFBF9] px-2.5 py-2 font-mono text-sm font-bold text-zinc-950 focus:outline-none focus:border-[#E60000]"
                                    />
                                    <button type="submit" class="fx-pill-btn flex-1 justify-center">
                                        Add to Cart &rarr;
                                    </button>
                                </form>
                            @else
                                <button
                                    type="button"
                                    disabled
                                    class="w-full border-2 border-zinc-300 bg-zinc-100 px-4 py-2.5 font-mono text-xs font-bold uppercase tracking-wider text-zinc-400 cursor-not-allowed"
                                >
                                    Out of Stock
                                </button>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-public-layout>
