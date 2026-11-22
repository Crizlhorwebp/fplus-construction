<x-public-layout title="Materials Dispatch — F+ Construction">
    <section class="max-w-[1600px] mx-auto px-[5vw] pt-32 pb-20 border-b border-[var(--brand-line)]">
        <div class="flex flex-wrap items-end justify-between gap-6 mb-12">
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
                <a href="{{ route('cart.index') }}" class="fx-pill-btn">View Dispatch Cart &rarr;</a>
                <a href="{{ route('services.index') }}#quote-form" class="fx-pill-btn secondary">Request Bulk Quote</a>
            </div>
        </div>

        {{-- Member 3 Integration Hook: replace static catalog array with Product::where('is_active', true)->get() --}}
        <div class="mb-10 border-2 border-zinc-900 bg-[#F2F1EC] p-5 flex flex-wrap items-center justify-between gap-4">
            <div class="text-xs font-mono text-zinc-700">
                <span class="inline-block bg-zinc-900 text-white px-2 py-0.5 font-bold mr-2">CATALOG PREVIEW</span>
                Frontend UI shell ready for <strong>Member 3</strong> (<code class="text-[#E60000]">ProductController</code> &amp; <code class="text-[#E60000]">CartController</code>) database binding.
            </div>
            <a href="{{ route('home') }}#estimator" class="font-mono text-xs font-bold uppercase underline hover:text-[#E60000]">
                Estimate Project Quantities &rarr;
            </a>
        </div>

        @php
            $materials = [
                [
                    'sku' => 'ASTM-C150-01',
                    'category' => 'Hydraulic Binders',
                    'name' => 'Portland Cement (Type 1) — 40kg Bag',
                    'unit' => 'Per 40kg Bag',
                    'price' => '₱250.00',
                    'desc' => 'ASTM C150 compliant high-strength general construction cement for structural slabs, beams, columns, and masonry.',
                    'image' => asset('assets/6.jpg'),
                ],
                [
                    'sku' => 'ASTM-C33-SAND',
                    'category' => 'Fine Aggregates',
                    'name' => 'Washed River Sand',
                    'unit' => 'Per Ton / Cubic Yard',
                    'price' => '₱1,100.00',
                    'desc' => 'Screened, silt-free fine aggregate washed for consistent concrete strength and smooth plastering finishes.',
                    'image' => asset('assets/7.jpg'),
                ],
                [
                    'sku' => 'ASTM-C33-GRVL',
                    'category' => 'Coarse Aggregates',
                    'name' => 'Crushed Gravel 3/4"',
                    'unit' => 'Per Ton / Cubic Yard',
                    'price' => '₱1,320.00',
                    'desc' => 'High-density quarry-crushed coarse aggregate graded for footings, structural slabs, columns, and roadworks.',
                    'image' => asset('assets/8.jpg'),
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ($materials as $item)
                <article class="border-2 border-zinc-900 bg-white flex flex-col justify-between shadow-[6px_6px_0px_#0F0F0F]">
                    <div>
                        <div class="h-56 w-full overflow-hidden border-b-2 border-zinc-900 bg-zinc-900">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover" />
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between font-mono text-[11px] uppercase tracking-wider text-zinc-500">
                                <span>{{ $item['category'] }}</span>
                                <span>{{ $item['sku'] }}</span>
                            </div>
                            <h2 class="mt-2 text-xl font-extrabold tracking-tight text-zinc-950">
                                {{ $item['name'] }}
                            </h2>
                            <p class="mt-2 text-sm text-zinc-600 leading-relaxed">
                                {{ $item['desc'] }}
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-4 border-t border-zinc-200 flex items-center justify-between gap-4">
                        <div>
                            <div class="text-xl font-black font-mono text-[#E60000]">{{ $item['price'] }}</div>
                            <div class="text-[11px] font-mono uppercase text-zinc-500">{{ $item['unit'] }}</div>
                        </div>

                        <a href="{{ route('cart.index') }}" class="fx-pill-btn">
                            Order Supply &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-public-layout>
