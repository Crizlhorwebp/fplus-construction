@php
    $shopUrl = route('shop.index');
    $cartUrl = route('cart.index');
    $checkoutUrl = route('checkout.index');
    $cartCount = \App\Support\FplusCatalog::cartCount();
@endphp

<x-public-layout
    title="Construction Supply & Engineering Catalog — F+ CONSTRUCTION"
    description="Order ASTM-grade Portland Cement, Washed River Sand, Crushed Gravel 3/4, and book residential or commercial construction services online from F+ Construction Iloilo."
    body-class="gw-shop-page archive post-type-archive post-type-archive-product woocommerce-shop woocommerce"
>
<main class="wp-block-group gw-shop-archive-section" style="padding-top:0;padding-bottom:80px">
    <!-- HERO CHAPTER BAR -->
    <div class="gw-subpage-hero gw-grid-bg" style="padding:48px 0 32px;">
        <div class="gw-container">
            <div class="gw-chapter-bar" style="margin-bottom:0;">
                <div>
                    <div class="gw-chapter-meta">
                        <span class="gw-pulse-dot" aria-hidden="true"></span>
                        <span>[ 02 / MATERIAL CATALOG &amp; AGGREGATES STOREFRONT ]</span>
                        <span>·</span>
                        <span>DIRECT ILOILO YARD DISPATCH · ASTM COMPLIANT</span>
                    </div>
                    <h1 class="gw-chapter-title" style="margin-top:6px;">Construction Supply &amp; Aggregates Catalog.</h1>
                </div>
                <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                    <a href="{{ $cartUrl }}" class="gw-cart-pill" style="padding:10px 18px;font-size:13px;" title="View Material Requisition Cart">
                        <i class="fas fa-shopping-bag" aria-hidden="true"></i>
                        <span>Requisition Cart</span>
                        <span class="gw-cart-count" id="gw-shop-cart-badge">{{ $cartCount }}</span>
                    </a>
                    <a href="{{ $checkoutUrl }}" class="gw-btn-amber" style="padding:10px 20px;font-size:13px;" title="Proceed directly to checkout">
                        <span>Proceed to Checkout</span>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="gw-container" style="margin-top:28px;">
        <!-- Filter Bar -->
        <div class="gw-filter-bar" style="gap:14px;flex-wrap:wrap;">
            <div class="gw-filter-pills" role="tablist" aria-label="Filter Construction Supplies">
                <button type="button" class="gw-filter-btn is-active" data-filter="all">All Materials ({{ count($products) }})</button>
                <button type="button" class="gw-filter-btn" data-filter="cement">Portland Cement</button>
                <button type="button" class="gw-filter-btn" data-filter="sand">Washed River Sand</button>
                <button type="button" class="gw-filter-btn" data-filter="gravel">Crushed Gravel</button>
                <button type="button" class="gw-filter-btn" data-filter="steel">Steel Rebar</button>
            </div>

            <form action="{{ $shopUrl }}" method="GET" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Search SKU or material..."
                    class="input-text"
                    style="min-width:200px;padding:7px 12px;font-size:13px;"
                />
                <button type="submit" class="gw-btn-amber" style="padding:7px 14px;font-size:12px;">Search</button>
                @if (! empty($search))
                    <a href="{{ $shopUrl }}" class="gw-btn-ghost" style="padding:7px 12px;font-size:12px;">Reset</a>
                @endif
            </form>
        </div>

        <!-- Product Grid -->
        <div class="gw-product-grid" id="gw-shop-products-grid">
            @forelse ($products as $prod)
                @php
                    $pId = $prod['id'];
                    $pName = $prod['name'];
                    $pLink = route('products.show', $prod['slug']);
                    $pInStock = $prod['in_stock'];
                    $pSale = $prod['sale_price'];
                    $pReg = $prod['regular_price'];
                    $pOnSale = $pSale !== null && $pSale < $pReg;
                    $imgUrl = asset($prod['image']);
                    $isSteel = ! empty($prod['is_steel']);
                    $imgStyle = $isSteel
                        ? 'aspect-ratio:4/3;object-fit:contain;padding:14px;background:#0d0f14;'
                        : 'aspect-ratio:4/3;object-fit:cover;';
                    $desc = $prod['short_description']
                        ?: \Illuminate\Support\Str::words(strip_tags((string) ($prod['description'] ?? '')), 18, '...')
                        ?: 'PNS and ASTM certified construction materials for residential, commercial, and infrastructure engineering in Iloilo.';
                @endphp

                <article class="gw-product-card" data-category="{{ $prod['category'] }}">
                    <a href="{{ $pLink }}" class="gw-product-thumb" aria-label="{{ $pName }}">
                        @php($stockQty = $prod['stock_qty'] ?? null)
                        @if (! $pInStock || ($stockQty !== null && $stockQty <= 0))
                            <span class="gw-stock-pill" style="border-color:rgba(239,68,68,0.4);background:rgba(239,68,68,0.15);color:#f87171;">OUT OF STOCK</span>
                        @elseif ($stockQty !== null && $stockQty <= 25)
                            <span class="gw-stock-pill" style="border-color:rgba(245,158,11,0.5);background:rgba(245,158,11,0.18);color:#fbbf24;">LOW STOCK ({{ $stockQty }})</span>
                        @else
                            <span class="gw-stock-pill"><span class="gw-pulse-dot"></span> IN STOCK @if ($stockQty !== null)({{ $stockQty }})@endif</span>
                        @endif

                        @if ($pOnSale)
                            <span class="gw-sale-pill">SALE</span>
                        @endif

                        <img src="{{ $imgUrl }}" alt="{{ $pName }}" loading="lazy" style="{{ $imgStyle }}" />
                    </a>

                    <div class="gw-product-content">
                        <div>
                            <div class="gw-product-cat">{{ $prod['category_label'] }} · ID #{{ $pId }}</div>
                            <h3 class="gw-product-title">
                                <a href="{{ $pLink }}">{{ $pName }}</a>
                            </h3>
                            <p class="gw-product-desc">{{ $desc }}</p>
                        </div>

                        <div class="gw-product-buybar">
                            <div class="gw-price-box">
                                @if ($pOnSale)
                                    <span class="gw-price-current">₱{{ number_format((float) $pSale, 2) }}</span>
                                    <span class="gw-price-old">₱{{ number_format((float) $pReg, 2) }}</span>
                                @else
                                    <span class="gw-price-current">₱{{ number_format((float) $pReg, 2) }}</span>
                                @endif
                            </div>

                            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                                @if (($prod['product_type'] ?? 'simple') === 'simple' && $pInStock)
                                    <a href="{{ $shopUrl }}?add-to-cart={{ $pId }}"
                                       class="gw-add-cart-btn button product_type_simple add_to_cart_button ajax_add_to_cart"
                                       data-product-id="{{ $pId }}"
                                       data-product_id="{{ $pId }}"
                                       data-product-name="{{ $pName }}"
                                       data-quantity="1"
                                       title="Add {{ $pName }} to Requisition Cart">
                                        <i class="fas fa-plus" aria-hidden="true"></i>
                                        <span>Add to Cart</span>
                                    </a>

                                    <a href="{{ $checkoutUrl }}?add-to-cart={{ $pId }}"
                                       class="gw-buy-now-btn"
                                       data-product-id="{{ $pId }}"
                                       title="Purchase {{ $pName }} immediately &amp; proceed to checkout">
                                        <i class="fas fa-bolt" aria-hidden="true"></i>
                                        <span>Buy Now</span>
                                    </a>
                                @elseif (! $pInStock)
                                    <button type="button" class="gw-btn-sm gw-btn-sm-ghost" disabled style="opacity:0.6;cursor:not-allowed;">
                                        <i class="fas fa-ban"></i> Out of Stock
                                    </button>
                                @else
                                    <a href="{{ $pLink }}" class="gw-btn-amber" style="padding:9px 16px;font-size:12.5px;font-weight:700;">
                                        <span>View Options</span>
                                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div style="grid-column:1/-1;text-align:center;padding:60px 24px;background:#151821;border-radius:16px;">
                    <i class="fas fa-cubes" style="font-size:2.5rem;color:var(--gw-amber);margin-bottom:12px;"></i>
                    <h3 style="color:#fff;font-family:var(--gw-font-display);">No Construction Supplies Found</h3>
                    <p style="color:var(--gw-text-muted);">Supplies are currently being restocked at our Dumangas Yard.</p>
                </div>
            @endforelse
        </div>

        <!-- Bottom Checkout Bar Prompt -->
        <div class="gw-portal-card" style="margin-top:40px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:20px;">
            <div>
                <div class="gw-chapter-meta" style="color:var(--gw-amber);margin-bottom:6px;">
                    <span>[ READY FOR DUMP TRUCK &amp; PALLET DISPATCH ]</span>
                </div>
                <h3 style="margin:0;font-family:var(--gw-font-display);font-size:1.4rem;color:#fff;">Finished selecting materials?</h3>
                <p style="margin:4px 0 0 0;color:var(--gw-text-muted);font-size:0.875rem;">Proceed directly to checkout to enter your Iloilo jobsite coordinates and select Cash on Delivery.</p>
            </div>
            <div style="display:flex;gap:12px;align-items:center;">
                <a href="{{ $cartUrl }}" class="gw-btn-ghost" style="padding:12px 20px;">
                    <i class="fas fa-shopping-bag"></i> Review Cart
                </a>
                <a href="{{ $checkoutUrl }}" class="gw-btn-amber" style="padding:12px 24px;">
                    <span>Proceed to Checkout</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</main>
</x-public-layout>
