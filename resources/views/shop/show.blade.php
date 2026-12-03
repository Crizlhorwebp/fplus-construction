@php
    $isVariable = ! empty($product['variations']);
    $variations = $product['variations'] ?? [];
    $firstVar = $isVariable ? $variations[0] : null;
    $displayImage = $isVariable && $firstVar ? $firstVar['image'] : $product['image'];
    $pOnSale = $product['sale_price'] !== null && $product['sale_price'] < $product['regular_price'];

    $minPrice = $isVariable ? min(array_column($variations, 'price')) : $product['price'];
    $maxPrice = $isVariable ? max(array_column($variations, 'price')) : $product['price'];

    $metaDesc = $product['short_description']
        ?: \Illuminate\Support\Str::words(strip_tags((string) ($product['description'] ?? '')), 28, '...');
@endphp

<x-public-layout
    :title="$product['name'] . ' — F+ CONSTRUCTION'"
    :description="$metaDesc"
    body-class="single single-product woocommerce woocommerce-page"
>
<main class="wp-block-group" style="padding-top:40px;padding-bottom:80px">
    <div class="gw-container">
        <nav class="woocommerce-breadcrumb" style="font-family:var(--gw-font-mono);font-size:12.5px;color:var(--gw-text-muted);margin-bottom:20px;">
            <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp;
            <a href="{{ route('shop.index') }}">{{ $product['category_label'] }}</a> &nbsp;/&nbsp;
            <span style="color:var(--gw-amber);">{{ $product['name'] }}</span>
        </nav>

        @if (session('cart_notice'))
            <div class="woocommerce-message" role="alert">
                {{ session('cart_notice') }}
                <a href="{{ route('cart.index') }}" class="button wc-forward">View cart</a>
            </div>
        @endif

        <div id="product-{{ $product['id'] }}" class="product type-product">
            <div class="wp-block-columns alignwide" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:40px;margin-top:24px;margin-bottom:48px;align-items:start;">
                <div class="wp-block-column">
                    <div class="woocommerce-product-gallery" style="background:var(--gw-bg-card);border-radius:var(--gw-radius-lg);padding:12px;">
                        <img
                            id="gw-single-product-img"
                            src="{{ asset($displayImage) }}"
                            alt="{{ $product['name'] }}"
                            style="max-height:460px;object-fit:{{ ! empty($product['is_steel']) ? 'contain' : 'cover' }};"
                        />
                    </div>
                </div>

                <div class="wp-block-column summary entry-summary">
                    <h1 class="wp-block-post-title product_title entry-title" style="font-family:var(--gw-font-display);font-size:clamp(1.75rem, 3vw, 2.5rem);color:#fff;margin-top:0;margin-bottom:12px;">
                        {{ $product['name'] }}
                    </h1>

                    <p class="price" style="font-size:1.65rem;margin:0 0 18px;">
                        @if ($isVariable)
                            <span class="woocommerce-Price-amount amount">₱{{ number_format((float) $minPrice, 2) }}</span>
                            &ndash;
                            <span class="woocommerce-Price-amount amount">₱{{ number_format((float) $maxPrice, 2) }}</span>
                        @elseif ($pOnSale)
                            <ins style="text-decoration:none;color:var(--gw-amber-bright);">
                                <span class="woocommerce-Price-amount amount">₱{{ number_format((float) $product['sale_price'], 2) }}</span>
                            </ins>
                            <del style="color:var(--gw-text-dim);font-size:1.1rem;margin-left:10px;">
                                <span class="woocommerce-Price-amount amount">₱{{ number_format((float) $product['regular_price'], 2) }}</span>
                            </del>
                        @else
                            <span class="woocommerce-Price-amount amount">₱{{ number_format((float) $product['regular_price'], 2) }}</span>
                        @endif
                    </p>

                    @if (! empty($product['short_description']))
                        <div class="woocommerce-product-details__short-description" style="color:var(--gw-text-muted);line-height:1.7;margin-bottom:20px;">
                            <p>{{ $product['short_description'] }}</p>
                        </div>
                    @endif

                    @if ($isVariable && $firstVar)
                        <form class="variations_form cart" action="{{ route('products.show', $product['slug']) }}" method="GET" style="margin:20px 0;">
                            <input type="hidden" name="add-to-cart" value="{{ $product['id'] }}" />
                            <input type="hidden" name="variation_id" id="gw-variation-id" value="{{ $firstVar['id'] }}" />

                            <table class="variations" cellspacing="0" style="width:100%;margin-bottom:16px;">
                                <tbody>
                                    <tr>
                                        <th class="label" style="text-align:left;padding-right:16px;font-family:var(--gw-font-mono);font-size:12px;color:var(--gw-text-muted);vertical-align:middle;">
                                            <label for="services">{{ $firstVar['attribute_name'] }}</label>
                                        </th>
                                        <td class="value">
                                            <select id="services" name="attribute_services" style="width:100%;">
                                                @foreach ($variations as $var)
                                                    <option
                                                        value="{{ $var['attribute_value'] }}"
                                                        data-var-id="{{ $var['id'] }}"
                                                        data-price="₱{{ number_format((float) $var['price'], 2) }}"
                                                        data-regular="₱{{ number_format((float) $var['regular_price'], 2) }}"
                                                        data-sku="{{ $var['sku'] ?: 'N/A' }}"
                                                        data-image="{{ asset($var['image']) }}"
                                                        data-desc="{{ $var['description'] }}"
                                                    >
                                                        {{ $var['attribute_value'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="single_variation_wrap">
                                <div class="woocommerce-variation single_variation" style="background:var(--gw-bg-card);border:1px solid var(--gw-border-strong);border-radius:var(--gw-radius-md);padding:16px;margin-bottom:16px;">
                                    <div style="display:flex;justify-content:space-between;align-items:baseline;flex-wrap:wrap;gap:10px;margin-bottom:8px;">
                                        <span id="gw-var-price" style="font-family:var(--gw-font-mono);font-size:1.35rem;font-weight:800;color:var(--gw-amber-bright);">
                                            ₱{{ number_format((float) $firstVar['price'], 2) }}
                                        </span>
                                        <span id="gw-var-regular" style="font-family:var(--gw-font-mono);font-size:0.85rem;color:var(--gw-text-dim);text-decoration:line-through;">
                                            ₱{{ number_format((float) $firstVar['regular_price'], 2) }}
                                        </span>
                                    </div>
                                    <div id="gw-var-desc" style="color:var(--gw-text-muted);font-size:14px;line-height:1.65;white-space:pre-line;">{{ $firstVar['description'] }}</div>
                                </div>

                                <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
                                    <a href="{{ route('services.index') }}#services-inquiry" class="gw-btn-amber" style="padding:12px 22px;font-size:14px;">
                                        <i class="fas fa-file-signature" aria-hidden="true"></i>
                                        <span>Request Service Proposal &amp; BOQ &rarr;</span>
                                    </a>
                                    <span style="font-family:var(--gw-font-mono);font-size:11.5px;color:var(--gw-text-muted);">
                                        Services require site inspection, permits &amp; milestone contract (not cart checkout).
                                    </span>
                                </div>
                            </div>
                        </form>
                    @elseif ($product['in_stock'])
                        <form class="cart" action="{{ route('products.show', $product['slug']) }}" method="GET" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin:20px 0;">
                            <input type="hidden" name="add-to-cart" value="{{ $product['id'] }}" />
                            <div class="quantity">
                                <label class="screen-reader-text" for="qty-simple">Quantity</label>
                                <input type="number" id="qty-simple" class="input-text qty text" name="quantity" value="1" min="1" step="1" />
                            </div>
                            <button type="submit" name="add-to-cart" value="{{ $product['id'] }}" class="single_add_to_cart_button button alt">Add to cart</button>
                        </form>
                    @else
                        <p class="stock out-of-stock" style="color:#f87171;font-weight:700;">Out of stock</p>
                    @endif

                    <div class="wp-block-woocommerce-product-meta product_meta" style="margin-top:24px;padding-top:16px;border-top:1px solid var(--gw-border);font-family:var(--gw-font-mono);font-size:12.5px;color:var(--gw-text-muted);display:flex;gap:18px;flex-wrap:wrap;">
                        <span class="sku_wrapper">SKU: <span class="sku" id="gw-prod-sku">{{ ($isVariable && $firstVar) ? ($firstVar['sku'] ?: 'N/A') : ($product['sku'] ?: 'N/A') }}</span></span>
                        <span class="posted_in">Category: <a href="{{ route('shop.index') }}" style="color:var(--gw-amber);">{{ $product['category_label'] }}</a></span>
                    </div>
                </div>
            </div>

            @if (! empty($product['description']))
                <div class="woocommerce-tabs wc-tabs-wrapper" style="background:var(--gw-bg-card);border:1px solid var(--gw-border-strong);border-radius:var(--gw-radius-lg);padding:28px;margin-bottom:48px;">
                    <h2 style="font-family:var(--gw-font-display);font-size:1.35rem;color:#fff;margin-top:0;border-bottom:1px solid var(--gw-border);padding-bottom:12px;">Description</h2>
                    <div style="color:#cbd5e1;line-height:1.75;font-size:15px;">
                        @if (str_contains((string) $product['description'], '<p') || str_contains((string) $product['description'], '<ul'))
                            {!! $product['description'] !!}
                        @else
                            <p>{{ $product['description'] }}</p>
                        @endif
                    </div>
                </div>
            @endif

            @if (! empty($relatedProducts))
                <div class="wp-block-woocommerce-related-products alignwide">
                    <h2 class="wp-block-heading" style="font-family:var(--gw-font-display);color:#fff;margin-bottom:24px;">Related Construction Supplies &amp; Services</h2>
                    <ul class="products" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));list-style:none;padding:0;margin:0;">
                        @foreach ($relatedProducts as $rel)
                            <li class="product" style="display:flex;flex-direction:column;justify-content:space-between;gap:12px;">
                                <a href="{{ route('products.show', $rel['slug']) }}" style="text-decoration:none;">
                                    <img
                                        src="{{ asset($rel['image']) }}"
                                        alt="{{ $rel['name'] }}"
                                        style="width:100%;aspect-ratio:4/3;object-fit:{{ ! empty($rel['is_steel']) ? 'contain' : 'cover' }};border-radius:12px;margin-bottom:12px;background:#0d0f14;"
                                    />
                                    <h3 class="woocommerce-loop-product__title" style="margin:0 0 6px;font-size:16px;">{{ $rel['name'] }}</h3>
                                </a>
                                <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;">
                                    <span class="price" style="font-family:var(--gw-font-mono);color:var(--gw-amber-bright);font-weight:700;">
                                        ₱{{ number_format((float) $rel['price'], 2) }}
                                    </span>
                                    <a href="{{ route('products.show', $rel['slug']) }}" class="button" style="padding:8px 14px !important;font-size:12px !important;">
                                        View
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</main>

@if ($isVariable)
<script>
document.addEventListener('DOMContentLoaded', function () {
    var select = document.getElementById('services');
    var varIdInput = document.getElementById('gw-variation-id');
    var varPriceEl = document.getElementById('gw-var-price');
    var varRegEl = document.getElementById('gw-var-regular');
    var varDescEl = document.getElementById('gw-var-desc');
    var prodSkuEl = document.getElementById('gw-prod-sku');
    var prodImgEl = document.getElementById('gw-single-product-img');

    if (!select) return;
    select.addEventListener('change', function () {
        var opt = select.options[select.selectedIndex];
        if (!opt) return;
        if (varIdInput) varIdInput.value = opt.getAttribute('data-var-id') || '';
        if (varPriceEl) varPriceEl.textContent = opt.getAttribute('data-price') || '';
        if (varRegEl) varRegEl.textContent = opt.getAttribute('data-regular') || '';
        if (varDescEl) varDescEl.textContent = opt.getAttribute('data-desc') || '';
        if (prodSkuEl) prodSkuEl.textContent = opt.getAttribute('data-sku') || 'N/A';
        if (prodImgEl && opt.getAttribute('data-image')) {
            prodImgEl.src = opt.getAttribute('data-image');
        }
    });
});
</script>
@endif
</x-public-layout>
