<x-public-layout
    title="Material Requisition Cart — F+ CONSTRUCTION"
    description="Review your selected construction materials, cement, aggregates, steel rebar, and engineering services before dispatch."
    body-class="woocommerce-cart"
    :hide-dispatch="true"
>
<section class="gw-cart-section">
    <div class="gw-subpage-hero" style="padding:48px 0 36px;border-bottom:1px solid var(--gw-border);background:radial-gradient(circle at top right, rgba(245, 158, 11, 0.08), transparent 55%);">
        <div class="gw-container" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:20px;">
            <div>
                <div class="gw-section-eyebrow" style="margin-bottom:10px;">
                    <i class="fas fa-shopping-bag" aria-hidden="true"></i> REQUISITION &amp; HAUL STAGING
                </div>
                <h1 class="gw-chapter-title" style="margin:0;">Material Requisition Cart</h1>
                <p class="gw-section-desc" style="margin:10px 0 0;max-width:620px;">
                    Adjust bag counts, aggregate tonnages, or steel bar quantities before scheduling yard pickup or Iloilo site dispatch.
                </p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="{{ route('shop.index') }}" class="gw-btn-ghost">
                    <i class="fas fa-store" aria-hidden="true"></i>
                    <span>Material Store</span>
                </a>
                <a href="{{ route('portal') }}" class="gw-btn-ghost">
                    <i class="fas fa-user-circle" aria-hidden="true"></i>
                    <span>Client Portal</span>
                </a>
            </div>
        </div>
    </div>

    <div class="gw-container" style="padding-top:44px;padding-bottom:84px;">
        @if ($errors->any())
            <div class="woocommerce-error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="woocommerce">
            @include('cart.partials.table', ['cartItems' => $cartItems, 'cartTotal' => $cartTotal])
        </div>
    </div>
</section>
</x-public-layout>
