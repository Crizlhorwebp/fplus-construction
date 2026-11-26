<x-public-layout title="Dispatch Cart — F+ Construction">
    <section class="max-w-[1600px] mx-auto px-[5vw] pt-32 pb-24 border-b border-[var(--brand-line)]">
        <div class="mb-10">
            <div class="fx-table-sub">MATERIAL REQUISITION &amp; YARD DISPATCH</div>
            <h1 class="fx-display-title text-[clamp(2.4rem,5vw,4.2rem)] text-zinc-950">
                Dispatch <span style="color: var(--brand-primary);">Cart</span>
            </h1>
        </div>

        {{-- Member 3 Integration Hook: bind session/database cart items and checkout route --}}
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
    </section>
</x-public-layout>
