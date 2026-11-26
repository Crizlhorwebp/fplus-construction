<x-public-layout title="Dispatch Cart — F+ Construction">
    <section class="max-w-[1600px] mx-auto px-[5vw] pt-32 pb-24 border-b border-[var(--brand-line)]">
        <div class="flex flex-wrap items-end justify-between gap-6 mb-10">
            <div>
                <div class="fx-table-sub">MATERIAL REQUISITION &amp; YARD DISPATCH</div>
                <h1 class="fx-display-title text-[clamp(2.4rem,5vw,4.2rem)] text-zinc-950">
                    Dispatch <span style="color: var(--brand-primary);">Cart</span>
                </h1>
            </div>

            @if ($items !== [])
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('shop.index') }}" class="fx-pill-btn secondary">&larr; Add More Materials</a>
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="px-4 py-2.5 border-2 border-zinc-900 bg-white font-mono text-xs font-bold uppercase tracking-wider text-zinc-900 hover:bg-[#E60000] hover:text-white hover:border-[#E60000] transition"
                        >
                            Clear Cart
                        </button>
                    </form>
                </div>
            @endif
        </div>

        @if ($items === [])
            <div class="border-2 border-zinc-900 bg-white p-8 md:p-12 shadow-[8px_8px_0px_#0F0F0F]">
                <div class="max-w-xl">
                    <span class="inline-block bg-[#F2F1EC] border border-zinc-900 px-3 py-1 font-mono text-[11px] font-bold uppercase tracking-wider">
                        0 Items Queued for Dispatch
                    </span>
                    <h2 class="mt-4 text-2xl font-extrabold text-zinc-950">
                        Your material dispatch cart is currently empty.
                    </h2>
                    <p class="mt-2 text-sm text-zinc-600 leading-relaxed">
                        Browse our ASTM-compliant Portland cement, washed river sand, and crushed 3/4" gravel catalog to queue materials for delivery across Iloilo and Panay Island.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('shop.index') }}" class="fx-pill-btn">
                            Browse Materials Catalog &rarr;
                        </a>
                        <a href="{{ route('services.index') }}#quote-form" class="fx-pill-btn secondary">
                            Request Engineering Quote
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Queued Line Items -->
                <div class="lg:col-span-8 space-y-4">
                    @foreach ($items as $entry)
                        @php($product = $entry['product'])
                        <div class="border-2 border-zinc-900 bg-white p-5 md:p-6 shadow-[6px_6px_0px_#0F0F0F] flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                            <div class="flex items-start gap-4">
                                <div class="w-24 h-24 shrink-0 border-2 border-zinc-900 bg-[#F2F1EC] overflow-hidden">
                                    <img
                                        src="{{ $product->image_path ? asset($product->image_path) : asset('assets/materials/portland-cement.png') }}"
                                        alt="{{ $product->name }}"
                                        class="w-full h-full object-cover"
                                    />
                                </div>
                                <div>
                                    <div class="font-mono text-[11px] uppercase tracking-wider text-zinc-500">
                                        {{ $product->category?->name ?? 'Supply' }} &middot; {{ $product->sku }}
                                    </div>
                                    <h2 class="mt-1 text-lg font-extrabold text-zinc-950">{{ $product->name }}</h2>
                                    <div class="mt-1 font-mono text-xs text-zinc-600">
                                        &#8369;{{ number_format($entry['unit_price'], 2) }} <span class="text-zinc-400">({{ $product->unit }})</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap sm:flex-nowrap items-center justify-between sm:justify-end gap-4">
                                <form action="{{ route('cart.update', $product) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="cart-qty-{{ $product->id }}" class="sr-only">Quantity</label>
                                    <input
                                        id="cart-qty-{{ $product->id }}"
                                        type="number"
                                        name="quantity"
                                        value="{{ $entry['quantity'] }}"
                                        min="1"
                                        max="{{ $product->stock_qty }}"
                                        class="w-20 border-2 border-zinc-900 bg-[#FBFBF9] px-2.5 py-1.5 font-mono text-sm font-bold text-zinc-950 focus:outline-none focus:border-[#E60000]"
                                    />
                                    <button
                                        type="submit"
                                        class="px-3 py-1.5 border-2 border-zinc-900 bg-[#F2F1EC] font-mono text-xs font-bold uppercase hover:bg-zinc-900 hover:text-white transition"
                                    >
                                        Update
                                    </button>
                                </form>

                                <div class="text-right min-w-[110px]">
                                    <div class="font-mono text-base font-black text-[#E60000]">
                                        &#8369;{{ number_format($entry['line_total'], 2) }}
                                    </div>
                                    <form action="{{ route('cart.remove', $product) }}" method="POST" class="mt-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-mono text-[11px] uppercase underline text-zinc-500 hover:text-[#E60000]">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Dispatch Order Summary -->
                <aside class="lg:col-span-4 border-2 border-zinc-900 bg-white p-6 md:p-8 shadow-[8px_8px_0px_#0F0F0F]">
                    <div class="font-mono text-[11px] uppercase tracking-widest text-zinc-500">Requisition Summary</div>
                    <h2 class="mt-1 text-2xl font-extrabold text-zinc-950">Dispatch Totals</h2>

                    <dl class="mt-6 space-y-3 border-t border-b border-zinc-200 py-5 font-mono text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-zinc-600">Queued Units</dt>
                            <dd class="font-bold text-zinc-950">{{ $itemCount }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-zinc-600">Materials Subtotal</dt>
                            <dd class="font-bold text-zinc-950">&#8369;{{ number_format($subtotal, 2) }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-zinc-600">Panay Yard Dispatch Fee</dt>
                            <dd class="font-bold text-zinc-950">&#8369;{{ number_format($deliveryFee, 2) }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5 flex items-baseline justify-between">
                        <span class="font-mono text-xs font-bold uppercase tracking-wider text-zinc-600">Total Amount</span>
                        <span class="font-mono text-2xl font-black text-[#E60000]">
                            &#8369;{{ number_format($totalAmount, 2) }}
                        </span>
                    </div>

                    <div class="mt-6 space-y-3">
                        <a href="{{ route('checkout.index') }}" class="fx-pill-btn w-full justify-center">
                            Proceed to Checkout &rarr;
                        </a>
                        <p class="font-mono text-[11px] text-zinc-500 leading-relaxed">
                            Direct delivery across Iloilo, Capiz, Aklan, Antique, and Guimaras. Supports COD, GCash, and Bank Transfer.
                        </p>
                    </div>
                </aside>
            </div>
        @endif
    </section>
</x-public-layout>
