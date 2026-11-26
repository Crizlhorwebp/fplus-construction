@php
    $shopUrl = route('shop.index');
    $checkoutUrl = route('checkout.index');
    $pId = $product['id'];
    $pOnSale = $product['sale_price'] !== null && $product['sale_price'] < $product['regular_price'];
@endphp

<x-public-layout
    :title="$product['name'] . ' — F+ CONSTRUCTION'"
    :description="$product['short_description']"
    :hide-dispatch="true"
>
<main class="wp-block-group" style="padding-top:48px;padding-bottom:80px;">
    <div class="gw-container">
        <div style="font-family:var(--gw-font-mono);font-size:12px;color:var(--gw-text-muted);margin-bottom:24px;">
            <a href="{{ route('home') }}">Home</a>
            <span> / </span>
            <a href="{{ $shopUrl }}">Material Shop</a>
            <span> / </span>
            <span style="color:var(--gw-amber);">{{ $product['name'] }}</span>
        </div>

        <div class="gw-portal-card" style="padding:32px;">
            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(290px, 1fr));gap:36px;align-items:center;">
                <div style="border-radius:var(--gw-radius-md);overflow:hidden;border:1px solid var(--gw-border-strong);background:#0d0f14;">
                    <img
                        src="{{ asset($product['image']) }}"
                        alt="{{ $product['name'] }}"
                        style="width:100%;max-height:380px;object-fit:{{ ! empty($product['is_steel']) ? 'contain' : 'cover' }};{{ ! empty($product['is_steel']) ? 'padding:20px;' : '' }}"
                    />
                </div>

                <div>
                    <div class="gw-chapter-meta" style="margin-bottom:10px;">
                        <span>{{ $product['category_label'] }}</span>
                        <span>·</span>
                        <span>SKU: {{ $product['sku'] }}</span>
                    </div>

                    <h1 class="gw-chapter-title" style="font-size:clamp(1.7rem, 3vw, 2.5rem);margin-bottom:14px;">
                        {{ $product['name'] }}
                    </h1>

                    <div style="display:flex;align-items:baseline;gap:12px;margin-bottom:18px;">
                        @if ($pOnSale)
                            <span style="font-family:var(--gw-font-mono);font-size:2rem;font-weight:800;color:var(--gw-amber);">
                                ₱{{ number_format((float) $product['sale_price'], 2) }}
                            </span>
                            <span style="font-family:var(--gw-font-mono);font-size:1.1rem;color:var(--gw-text-dim);text-decoration:line-through;">
                                ₱{{ number_format((float) $product['regular_price'], 2) }}
                            </span>
                        @else
                            <span style="font-family:var(--gw-font-mono);font-size:2rem;font-weight:800;color:var(--gw-amber);">
                                ₱{{ number_format((float) $product['regular_price'], 2) }}
                            </span>
                        @endif
                    </div>

                    <p style="color:var(--gw-text-muted);line-height:1.7;margin-bottom:24px;">
                        {{ $product['short_description'] }}
                    </p>

                    @if (! empty($product['tiers']))
                        <div style="border-top:1px solid var(--gw-border);padding-top:18px;margin-bottom:24px;">
                            <div style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-amber);margin-bottom:10px;">SERVICE DIVISIONS &amp; STARTING TIERS</div>
                            <div style="display:flex;flex-direction:column;gap:8px;">
                                @foreach ($product['tiers'] as $tier)
                                    <div style="display:flex;justify-content:space-between;padding:10px 14px;background:rgba(255,255,255,0.03);border:1px solid var(--gw-border);border-radius:8px;font-size:13.5px;">
                                        <span><strong>{{ $tier['name'] }}</strong> <small style="color:var(--gw-text-dim);">({{ $tier['code'] }})</small></span>
                                        <span style="font-family:var(--gw-font-mono);color:var(--gw-amber);">₱{{ number_format((float) $tier['price'], 2) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($product['in_stock'])
                        <form class="cart" method="GET" action="{{ route('products.show', $product['slug']) }}" style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;">
                            <input type="hidden" name="add-to-cart" value="{{ $pId }}" />
                            <input type="number" name="quantity" class="gw-qty-input qty" value="1" min="1" aria-label="Quantity" />
                            <button type="submit" class="gw-btn-amber single_add_to_cart_button" value="{{ $pId }}">
                                <i class="fas fa-plus"></i>
                                <span>Add to Requisition Cart</span>
                            </button>
                            <a href="{{ $checkoutUrl }}?add-to-cart={{ $pId }}" class="gw-btn-ghost">
                                <i class="fas fa-bolt"></i>
                                <span>Buy Now</span>
                            </a>
                        </form>
                    @else
                        <div class="gw-status-badge is-cancelled">Currently Out of Stock</div>
                    @endif
                </div>
            </div>
        </div>

        @if (! empty($relatedProducts))
            <div style="margin-top:48px;">
                <h2 class="gw-chapter-title" style="font-size:1.6rem;margin-bottom:22px;">Related Construction Supplies</h2>
                <div class="gw-product-grid" style="grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));">
                    @foreach ($relatedProducts as $rel)
                        <article class="gw-product-card">
                            <a href="{{ route('products.show', $rel['slug']) }}" class="gw-product-thumb">
                                <img src="{{ asset($rel['image']) }}" alt="{{ $rel['name'] }}" loading="lazy" />
                            </a>
                            <div class="gw-product-content">
                                <div>
                                    <div class="gw-product-cat">{{ $rel['category_label'] }}</div>
                                    <h3 class="gw-product-title">
                                        <a href="{{ route('products.show', $rel['slug']) }}">{{ $rel['name'] }}</a>
                                    </h3>
                                </div>
                                <div class="gw-product-buybar">
                                    <span class="gw-price-current">₱{{ number_format((float) $rel['price'], 2) }}</span>
                                    <a href="{{ route('products.show', $rel['slug']) }}" class="gw-btn-ghost" style="padding:7px 14px;font-size:12px;">Inspect &rarr;</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</main>
</x-public-layout>
