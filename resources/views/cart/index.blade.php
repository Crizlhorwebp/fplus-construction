@php
    $shopUrl = route('shop.index');
    $checkoutUrl = route('checkout.index');
    $cartCount = count($cartItems);
@endphp

<x-public-layout
    title="Material Requisition &amp; Cart — F+ CONSTRUCTION"
    description="Manage your construction materials and aggregates requisition cart before scheduling Iloilo dump truck dispatch."
    body-class="gw-cart-page woocommerce-cart"
>
<main class="wp-block-group gw-cart-section" style="padding-top:48px;padding-bottom:80px">
    <div class="gw-container">
        <div class="gw-chapter-bar" style="margin-bottom:32px;">
            <div>
                <div class="gw-chapter-meta">
                    <span>[ 07 / REQUISITION &amp; DISPATCH CART ]</span>
                    <span>·</span>
                    <span>ILOILO MATERIALS &amp; AGGREGATES</span>
                </div>
                <h1 class="gw-chapter-title" style="margin-top:6px;">Your Requisition Cart.</h1>
            </div>
            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <a href="{{ $shopUrl }}" class="gw-btn-ghost" style="padding:10px 18px;font-size:13px;">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                    <span>Continue Shopping</span>
                </a>
                @if ($cartCount > 0)
                    <a href="{{ $checkoutUrl }}" class="gw-btn-amber" style="padding:10px 22px;font-size:13px;" title="Proceed to Checkout and schedule truck dispatch">
                        <span>Proceed to Checkout</span>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>

        @if ($errors->any())
            <div class="woocommerce-error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="woocommerce">
            @include('cart.partials.table', ['cartItems' => $cartItems, 'cartTotal' => $cartTotal])
        </div>
    </div>
</main>
</x-public-layout>
