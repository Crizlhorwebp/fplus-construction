@if (empty($cartItems))
    <div class="woocommerce-info" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
        <div>
            <strong style="color:#fff;">Your material requisition cart is currently empty.</strong>
            <p style="margin:6px 0 0;color:var(--gw-text-muted);font-size:14px;">
                Browse ASTM Type 1 cement, washed river sand, crushed gravel, PNS 49 rebar, or F+ engineering tiers.
            </p>
        </div>
        <a href="{{ route('shop.index') }}" class="gw-btn-amber">
            <span>Browse Material Catalog</span>
            <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
@else
    <form class="woocommerce-cart-form" action="{{ route('cart.index') }}" method="GET">
        <div class="gw-table-responsive">
            <table class="shop_table shop_table_responsive cart woocommerce-cart-table" cellspacing="0">
                <thead>
                    <tr>
                        <th class="product-remove">&nbsp;</th>
                        <th class="product-thumbnail">&nbsp;</th>
                        <th class="product-name">Material / Service</th>
                        <th class="product-price">Unit Price</th>
                        <th class="product-quantity">Quantity</th>
                        <th class="product-subtotal">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cartItems as $item)
                        @php
                            $product = $item['product'];
                            $pId = $product['id'];
                        @endphp
                        <tr class="woocommerce-cart-form__cart-item cart_item">
                            <td class="product-remove">
                                <a
                                    href="{{ route('cart.index', ['remove_item' => $item['key']]) }}"
                                    class="remove"
                                    aria-label="Remove {{ $product['name'] }} from cart"
                                    data-product_id="{{ $pId }}"
                                    data-product_sku="{{ $product['sku'] }}"
                                    data-cart_item_key="{{ $item['key'] }}"
                                >&times;</a>
                            </td>
                            <td class="product-thumbnail" style="width:82px;">
                                <a href="{{ route('products.show', $product['slug']) }}">
                                    <img
                                        src="{{ asset($product['image']) }}"
                                        alt="{{ $product['name'] }}"
                                        style="width:58px;height:58px;object-fit:{{ ! empty($product['is_steel']) ? 'contain' : 'cover' }};border-radius:10px;border:1px solid var(--gw-border);background:#0d0f14;"
                                    />
                                </a>
                            </td>
                            <td class="product-name" data-title="Material">
                                <a href="{{ route('products.show', $product['slug']) }}">{{ $product['name'] }}</a>
                                <div style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-dim);margin-top:4px;">
                                    {{ $product['category_label'] }} · SKU: {{ $product['sku'] }}
                                </div>
                            </td>
                            <td class="product-price" data-title="Unit Price">
                                ₱{{ number_format((float) $item['unit_price'], 2) }}
                            </td>
                            <td class="product-quantity" data-title="Quantity">
                                <div class="quantity">
                                    <input
                                        type="number"
                                        class="input-text qty text"
                                        name="cart[{{ $item['key'] }}][qty]"
                                        value="{{ $item['quantity'] }}"
                                        min="0"
                                        step="1"
                                        aria-label="Quantity for {{ $product['name'] }}"
                                    />
                                </div>
                            </td>
                            <td class="product-subtotal" data-title="Subtotal">
                                ₱{{ number_format((float) $item['line_total'], 2) }}
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="6" class="actions">
                            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
                                <a href="{{ route('shop.index') }}" class="gw-btn-sm gw-btn-sm-ghost">
                                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                                    <span>Continue Adding Materials</span>
                                </a>
                                <button type="submit" class="button" name="update_cart" value="Update Cart">
                                    Update Cart Quantities
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </form>

    <div class="cart-collaterals">
        <div class="cart_totals">
            <h2>Requisition Summary</h2>
            <table cellspacing="0" class="shop_table shop_table_responsive">
                <tbody>
                    <tr class="cart-subtotal">
                        <th>Material Subtotal</th>
                        <td data-title="Subtotal">₱{{ number_format((float) $cartTotal, 2) }}</td>
                    </tr>
                    <tr class="shipping">
                        <th>Dispatch / Yard Staging</th>
                        <td data-title="Dispatch" style="font-family:var(--gw-font-mono);font-size:12.5px;color:var(--gw-text-muted);">
                            Dump Truck / Pickup Confirmed at Checkout
                        </td>
                    </tr>
                    <tr class="order-total">
                        <th>Estimated Total</th>
                        <td data-title="Total" style="font-size:18px;color:var(--gw-amber-bright);">
                            <strong>₱{{ number_format((float) $cartTotal, 2) }}</strong>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="wc-proceed-to-checkout">
                <a href="{{ route('checkout.index') }}" class="checkout-button button alt wc-forward">
                    Proceed to Requisition Checkout &rarr;
                </a>
            </div>
        </div>
    </div>
@endif
