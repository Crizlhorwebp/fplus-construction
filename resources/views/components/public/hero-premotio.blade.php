<section id="premotio-scene" class="fx-premotio-track">
    <div class="fx-premotio-sticky">
        <!-- STAGE 1 OVERLAY -->
        <div id="premotioStage1Text" class="absolute inset-0 z-20 pointer-events-none flex flex-col justify-center items-center px-6 text-center max-w-5xl mx-auto">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/90 border border-zinc-200/90 shadow-sm text-[11px] font-mono uppercase tracking-wider mb-6 text-zinc-700">
                <span class="w-2 h-2 rounded-full bg-[var(--brand-primary)]"></span>
                <span>F+ CONSTRUCTION &middot; DUMANGAS, ILOILO &middot; EST. 2025</span>
            </div>

            <h1 class="fx-display-title text-[clamp(2.5rem,5.6vw,5.5rem)] text-zinc-950 tracking-[-0.035em] leading-[1.0] max-w-4xl mx-auto">
                Engineering <span style="color: var(--brand-primary);">Enduring Spaces</span> in Iloilo &amp; Beyond.
            </h1>

            <p class="mt-6 text-sm md:text-base text-zinc-600 max-w-2xl mx-auto leading-relaxed">
                F+ Construction delivers turnkey residential architecture, structural steel &amp; commercial builds, and direct yard dispatch of Portland cement, washed river sand, and crushed 3/4" gravel from Barangay Ermita, Dumangas, Iloilo.
            </p>

            <!-- Action Buttons -->
            <div class="mt-8 flex flex-wrap justify-center items-center gap-3 pointer-events-auto">
                <a href="#directory" class="px-6 py-3 rounded-full text-xs font-mono font-bold bg-zinc-950 text-white hover:bg-[var(--brand-primary)] shadow-md transition flex items-center gap-2">
                    <span>Explore Capabilities</span>
                    <span>&darr;</span>
                </a>
                <a href="{{ route('shop.index') }}" class="px-6 py-3 rounded-full text-xs font-mono font-semibold border border-zinc-300 bg-white hover:bg-zinc-100 transition flex items-center gap-2">
                    <span>Shop Materials</span>
                    <span>&rarr;</span>
                </a>
                <a href="#estimator" class="px-6 py-3 rounded-full text-xs font-mono font-semibold border border-zinc-300 bg-white hover:bg-zinc-100 transition flex items-center gap-2">
                    <span>Cost Estimator</span>
                    <span>&darr;</span>
                </a>
            </div>

            <!-- 3-Column Performance Metrics -->
            <div class="mt-10 pt-6 border-t border-zinc-200/80 grid grid-cols-3 gap-6 sm:gap-12 max-w-xl mx-auto text-center">
                <div>
                    <div class="text-xl sm:text-2xl font-bold font-mono text-zinc-950">200<span style="color:var(--brand-primary)">+</span></div>
                    <div class="text-[10px] sm:text-[11px] font-mono text-zinc-500 uppercase tracking-wide">Engineers &amp; Crew</div>
                </div>
                <div>
                    <div class="text-xl sm:text-2xl font-bold font-mono text-zinc-950">900<span style="color:var(--brand-primary)">+</span></div>
                    <div class="text-[10px] sm:text-[11px] font-mono text-zinc-500 uppercase tracking-wide">Completed Works</div>
                </div>
                <div>
                    <div class="text-xl sm:text-2xl font-bold font-mono text-zinc-950">100<span style="color:var(--brand-primary)">%</span></div>
                    <div class="text-[10px] sm:text-[11px] font-mono text-zinc-500 uppercase tracking-wide">ASTM Grade Supply</div>
                </div>
            </div>
        </div>

        <!-- 3D WORLD CONTAINER -->
        <div id="premotio3DWorld" class="fx-stage-3d-world"></div>

        <!-- STAGE 3 OVERLAY -->
        <div id="premotioStage3Text" class="absolute inset-0 z-30 pointer-events-none flex items-center justify-end px-6 md:px-16 max-w-[1440px] mx-auto opacity-0 translate-y-8">
            <div class="w-full md:w-[48%] lg:w-[44%] bg-[var(--brand-bg)]/95 md:bg-white/95 backdrop-blur-md p-7 rounded-2xl border border-zinc-200 shadow-2xl pointer-events-auto">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-mono uppercase tracking-wider mb-4 text-white font-bold" style="background-color: var(--brand-primary);">
                    Turnkey Contracting &amp; Supply
                </span>
                <h2 class="fx-display-title text-[clamp(2.2rem,4.4vw,3.8rem)] mb-4 leading-tight">
                    Build With<br />Precision &amp;<br /><span style="color: var(--brand-primary);">Durability.</span>
                </h2>
                <p class="text-xs md:text-sm text-zinc-600 mb-5 leading-relaxed">
                    Turnkey residential architecture, structural steel civil builds, and direct yard dispatch of ASTM-grade Portland cement, washed river sand, and crushed 3/4" gravel from Dumangas, Iloilo.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-zinc-700 mb-6 font-mono">
                    <a href="{{ route('services.index') }}" class="p-2.5 border border-zinc-200 rounded-lg bg-zinc-50 hover:border-black transition block">
                        <strong class="text-black block font-bold text-[11px]">01 // Residential Architecture</strong>
                        From &#8369;9,000 / sq.m &rarr;
                    </a>
                    <a href="{{ route('services.index') }}" class="p-2.5 border border-zinc-200 rounded-lg bg-zinc-50 hover:border-black transition block">
                        <strong class="text-black block font-bold text-[11px]">02 // Structural Steel &amp; Civil</strong>
                        Heavy contracting &rarr;
                    </a>
                    <a href="{{ route('shop.index') }}" class="p-2.5 border border-zinc-200 rounded-lg bg-zinc-50 hover:border-black transition block">
                        <strong class="text-black block font-bold text-[11px]">03 // ASTM Materials Supply</strong>
                        Cement &#8369;250 / Bag &rarr;
                    </a>
                    <a href="#estimator" class="p-2.5 border border-zinc-200 rounded-lg bg-zinc-50 hover:border-black transition block">
                        <strong class="text-black block font-bold text-[11px]">04 // Live BOQ Estimator</strong>
                        Real-time calculation &rarr;
                    </a>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="#directory" class="px-5 py-3 rounded-full text-xs font-mono font-semibold text-white inline-flex items-center gap-2 shadow-lg hover:scale-[1.02] transition" style="background-color: var(--brand-ink);">
                        <span>Explore Capabilities</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ route('shop.index') }}" class="px-5 py-3 rounded-full text-xs font-mono font-semibold border border-zinc-300 bg-white hover:bg-zinc-100 transition">
                        Storefront Shop &rarr;
                    </a>
                    <a href="{{ route('services.index') }}#quote-form" class="px-5 py-3 rounded-full text-xs font-mono font-semibold border border-zinc-300 bg-white hover:bg-zinc-100 transition">
                        Request a Quote &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
