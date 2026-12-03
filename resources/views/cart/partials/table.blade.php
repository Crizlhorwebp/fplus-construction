@if (empty($cartItems))
    <div class="wc-empty-cart-message">
        <p class="cart-empty woocommerce-info">Your cart is currently empty.</p>
    </div>
    <p class="return-to-shop">
        <a class="button wc-backward" href="{{ route('shop.index') }}">Return to shop</a>
    </p>
@else
    <form class="woocommerce-cart-form" action="{{ route('cart.index') }}" method="GET">
        <table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents" cellspacing="0">
            <thead>
                <tr>
                    <th scope="col" class="product-remove"><span class="screen-reader-text">Remove item</span></th>
                    <th scope="col" class="product-thumbnail"><span class="screen-reader-text">Thumbnail image</span></th>
                    <th scope="col" class="product-name">Product</th>
                    <th scope="col" class="product-price">Price</th>
                    <th scope="col" class="product-quantity">Quantity</th>
                    <th scope="col" class="product-subtotal">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cartItems as $item)
                    @php
                        $product = $item['product'];
                        $pId = $item['product_id'] ?? $product['id'];
                        $displayName = $item['display_name'] ?? $product['name'];
                        $displayImage = $item['display_image'] ?? $product['image'];
                        $displaySku = $item['display_sku'] ?? ($product['sku'] ?? '');
                        $productUrl = route('products.show', $product['slug']);
                    @endphp
                    <tr class="woocommerce-cart-form__cart-item cart_item">
                        <td class="product-remove">
                            <a
                                role="button"
                                href="{{ route('cart.index', ['remove_item' => $item['key']]) }}"
                                class="remove"
                                aria-label="Remove {{ $displayName }} from cart"
                                data-product_id="{{ $pId }}"
                                data-product_sku="{{ $displaySku }}"
                            >&times;</a>
                        </td>

                        <td class="product-thumbnail">
                            <a href="{{ $productUrl }}">
                                <img
                                    src="{{ asset($displayImage) }}"
                                    alt="{{ $displayName }}"
                                    style="width:64px;height:64px;object-fit:{{ ! empty($product['is_steel']) ? 'contain' : 'cover' }};border-radius:10px;border:1px solid var(--gw-border);background:#0d0f14;"
                                />
                            </a>
                        </td>

                        <td role="rowheader" class="product-name" data-title="Product">
                            <a href="{{ $productUrl }}">{{ $displayName }}</a>
                        </td>

                        <td class="product-price" data-title="Price">
                            <span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">₱</span>{{ number_format((float) $item['unit_price'], 2) }}</bdi></span>
                        </td>

                        <td class="product-quantity" data-title="Quantity">
                            <div class="quantity">
                                <label class="screen-reader-text" for="quantity_{{ $item['key'] }}">{{ $displayName }} quantity</label>
                                <input
                                    type="number"
                                    id="quantity_{{ $item['key'] }}"
                                    class="input-text qty text"
                                    name="cart[{{ $item['key'] }}][qty]"
                                    value="{{ $item['quantity'] }}"
                                    aria-label="Product quantity"
                                    min="0"
                                    step="1"
                                    inputmode="numeric"
                                />
                            </div>
                        </td>

                        <td class="product-subtotal" data-title="Subtotal">
                            <span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">₱</span>{{ number_format((float) $item['line_total'], 2) }}</bdi></span>
                        </td>
                    </tr>
                @endforeach

                <tr>
                    <td colspan="6" class="actions" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                        <a href="{{ route('cart.index', ['clear_cart' => 1]) }}" class="button" style="background:transparent;border:1px solid var(--gw-border);color:var(--gw-text-muted);">
                            Clear Cart
                        </a>
                        <button type="submit" class="button" name="update_cart" value="Update cart">Update cart</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </form>

    <div class="cart-collaterals">
        <div class="cart_totals">
            <h2>Cart totals</h2>

            <table cellspacing="0" class="shop_table shop_table_responsive">
                <tr class="cart-subtotal">
                    <th>Subtotal</th>
                    <td data-title="Subtotal">
                        <span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">₱</span>{{ number_format((float) $cartTotal, 2) }}</bdi></span>
                    </td>
                </tr>
                <tr class="woocommerce-shipping-totals shipping">
                    <th>Shipping</th>
                    <td data-title="Shipping">Free shipping</td>
                </tr>
                <tr class="order-total">
                    <th>Total</th>
                    <td data-title="Total">
                        <strong><span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">₱</span>{{ number_format((float) $cartTotal, 2) }}</bdi></span></strong>
                    </td>
                </tr>
            </table>

            <div class="wc-proceed-to-checkout">
                <a href="{{ route('checkout.index') }}" class="checkout-button button alt wc-forward">Proceed to checkout</a>
            </div>
        </div>
    </div>
@endif
