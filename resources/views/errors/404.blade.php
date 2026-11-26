<x-public-layout
    title="404 Page Not Found — F+ CONSTRUCTION"
    description="The requested F+ Construction blueprint, material page, or resource could not be located."
    :hide-dispatch="true"
>
<section class="gw-section" style="padding:100px 0 110px;">
    <div class="gw-container" style="max-width:760px;">
        <div class="gw-portal-card" style="padding:48px 36px;text-align:center;">
            <div style="font-family:var(--gw-font-mono);font-size:13px;letter-spacing:0.14em;color:var(--gw-amber);margin-bottom:14px;">
                ERROR 404 // COORDINATE NOT FOUND
            </div>
            <h1 class="gw-chapter-title" style="font-size:clamp(2.2rem, 5vw, 3.4rem);margin-bottom:16px;">
                Blueprint Missing or Relocated
            </h1>
            <p style="color:var(--gw-text-muted);font-size:16px;line-height:1.7;max-width:540px;margin:0 auto 30px;">
                The construction specification, material item, or portal endpoint you requested is not at this route. Return to the main command hub or browse active materials below.
            </p>

            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                <a href="{{ route('home') }}" class="gw-btn-amber">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                    <span>Return to F+ Home</span>
                </a>
                <a href="{{ route('shop.index') }}" class="gw-btn-ghost">
                    <i class="fas fa-cubes" aria-hidden="true"></i>
                    <span>Browse Material Store</span>
                </a>
                <a href="{{ route('services.index') }}" class="gw-btn-ghost">
                    <i class="fas fa-hard-hat" aria-hidden="true"></i>
                    <span>Construction Services</span>
                </a>
            </div>
        </div>
    </div>
</section>
</x-public-layout>
