@php
    $authUser = auth()->user();
    $cartUrl = route('cart.index');
    $defaultFirstName = old('billing_first_name', $authUser?->first_name ?? ($authUser ? (explode(' ', trim($authUser->name))[0] ?? '') : ''));
    $defaultLastName = old('billing_last_name', $authUser?->last_name ?? ($authUser ? trim(substr($authUser->name, strlen(explode(' ', trim($authUser->name))[0] ?? ''))) : ''));
    $defaultCompany = old('billing_company', $authUser?->company_name ?? '');
    $defaultAddress1 = old('billing_address_1', $authUser?->billing_address_1 ?? ($authUser?->address ?? ''));
    $defaultAddress2 = old('billing_address_2', '');
    $defaultCity = old('billing_city', $authUser?->billing_city ?? '');
    $defaultState = old('billing_state', $authUser?->billing_state ?? 'Iloilo');
    $defaultPostcode = old('billing_postcode', $authUser?->billing_postcode ?? '5006');
    $defaultPhone = old('billing_phone', $authUser?->phone ?? '');
    $defaultEmail = old('billing_email', $authUser?->email ?? '');
@endphp

<x-public-layout
    title="Project Dispatch &amp; Checkout — F+ CONSTRUCTION"
    description="Enter your delivery coordinates in Iloilo and contact details. Fulfill via same-day dump truck dispatch and verified commercial invoices."
    body-class="gw-checkout-page woocommerce-checkout"
>
<main class="wp-block-group gw-checkout-section" style="padding-top:48px;padding-bottom:80px">
    <div class="gw-container">
        <div class="gw-chapter-bar" style="margin-bottom:32px;">
            <div>
                <div class="gw-chapter-meta">
                    <span>[ ORDER DISPATCH &amp; CHECKOUT ]</span>
                    <span>·</span>
                    <span>VERIFIED ILOILO SUPPLY FULFILLMENT</span>
                </div>
                <h1 class="gw-chapter-title" style="margin-top:6px;">Finalize Material Order.</h1>
            </div>
            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <p class="gw-chapter-desc">
                    Enter your delivery coordinates in Iloilo and contact details. We fulfill via same-day dump truck dispatch and verified commercial invoices.
                </p>
                <a href="{{ $cartUrl }}" class="gw-btn-ghost" style="padding:10px 18px;font-size:13px;">
                    <i class="fas fa-shopping-bag" aria-hidden="true"></i>
                    <span>Review Cart</span>
                </a>
            </div>
        </div>

        <div class="woocommerce">
            @if ($confirmedOrder)
                <div class="woocommerce-order">
                    <p class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received woocommerce-message">
                        Thank you. Your order has been received.
                    </p>

                    <ul class="woocommerce-order-overview woocommerce-thankyou-order-details order_details">
                        <li class="woocommerce-order-overview__order order">
                            Order number:
                            <strong>{{ $confirmedOrder['id'] }}</strong>
                        </li>
                        <li class="woocommerce-order-overview__date date">
                            Date:
                            <strong>{{ $confirmedOrder['date'] }}</strong>
                        </li>
                        <li class="woocommerce-order-overview__email email">
                            Email:
                            <strong>{{ $confirmedOrder['customer_email'] }}</strong>
                        </li>
                        <li class="woocommerce-order-overview__total total">
                            Total:
                            <strong>{{ $confirmedOrder['total_formatted'] }}</strong>
                        </li>
                        <li class="woocommerce-order-overview__payment-method method">
                            Payment method:
                            <strong>{{ $confirmedOrder['payment_method'] }}</strong>
                        </li>
                    </ul>

                    <section class="woocommerce-order-details">
                        <h2 class="woocommerce-order-details__title" style="font-family:var(--gw-font-display);color:#fff;margin-bottom:16px;">Order details</h2>

                        <table class="woocommerce-table woocommerce-table--order-details shop_table order_details" cellspacing="0">
                            <thead>
                                <tr>
                                    <th class="woocommerce-table__product-name product-name">Product</th>
                                    <th class="woocommerce-table__product-table product-total">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($confirmedOrder['items'] as $item)
                                    <tr class="woocommerce-table__line-item order_item">
                                        <td class="woocommerce-table__product-name product-name">
                                            {{ $item['name'] }}
                                            <strong class="product-quantity">&times;&nbsp;{{ $item['qty'] }}</strong>
                                        </td>
                                        <td class="woocommerce-table__product-total product-total">
                                            {{ $item['total'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th scope="row">Subtotal:</th>
                                    <td>{{ $confirmedOrder['total_formatted'] }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Shipping:</th>
                                    <td>Free shipping</td>
                                </tr>
                                <tr>
                                    <th scope="row">Payment method:</th>
                                    <td>{{ $confirmedOrder['payment_method'] }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Total:</th>
                                    <td><strong>{{ $confirmedOrder['total_formatted'] }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </section>

                    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:20px;">
                        <a href="{{ route('portal') }}" class="gw-btn-ghost">
                            <i class="fas fa-user-circle" aria-hidden="true"></i>
                            <span>View in Client Portal</span>
                        </a>
                        <a href="{{ route('shop.index') }}" class="gw-btn-amber">
                            <span>Continue Shopping</span>
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            @elseif (empty($cartItems))
                <p class="cart-empty woocommerce-info">Your cart is currently empty.</p>
                <p class="return-to-shop">
                    <a class="button wc-backward" href="{{ route('shop.index') }}">Return to shop</a>
                </p>
            @else
                @if ($errors->any())
                    <ul class="woocommerce-error" role="alert">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <form name="checkout" method="POST" enctype="multipart/form-data" class="checkout woocommerce-checkout" action="{{ route('checkout.store') }}" aria-label="Checkout">
                    @csrf
                    <div class="col2-set" id="customer_details">
                        <div class="col-1">
                            <div class="woocommerce-billing-fields">
                                <h3>Billing details</h3>

                                <div class="woocommerce-billing-fields__field-wrapper">
                                    <p class="form-row form-row-first validate-required">
                                        <label for="billing_first_name">First name <abbr class="required" title="required">*</abbr></label>
                                        <input type="text" class="input-text" name="billing_first_name" id="billing_first_name" value="{{ $defaultFirstName }}" required />
                                    </p>

                                    <p class="form-row form-row-last validate-required">
                                        <label for="billing_last_name">Last name <abbr class="required" title="required">*</abbr></label>
                                        <input type="text" class="input-text" name="billing_last_name" id="billing_last_name" value="{{ $defaultLastName }}" required />
                                    </p>

                                    <p class="form-row form-row-wide">
                                        <label for="billing_company">Company name (optional)</label>
                                        <input type="text" class="input-text" name="billing_company" id="billing_company" value="{{ $defaultCompany }}" />
                                    </p>

                                    <p class="form-row form-row-wide address-field validate-required">
                                        <label for="billing_country">Country / Region <abbr class="required" title="required">*</abbr></label>
                                        <select name="billing_country" id="billing_country" required>
                                            <option value="PH" @selected(old('billing_country', 'PH') === 'PH')>Philippines</option>
                                        </select>
                                    </p>

                                    <p class="form-row address-field validate-required form-row-wide">
                                        <label for="billing_address_1">Street address <abbr class="required" title="required">*</abbr></label>
                                        <input type="text" class="input-text" name="billing_address_1" id="billing_address_1" placeholder="House number and street name" value="{{ $defaultAddress1 }}" required />
                                    </p>

                                    <p class="form-row address-field form-row-wide">
                                        <label for="billing_address_2">Apartment, suite, unit, etc. (optional)</label>
                                        <input type="text" class="input-text" name="billing_address_2" id="billing_address_2" placeholder="Apartment, suite, unit, etc. (optional)" value="{{ $defaultAddress2 }}" />
                                    </p>

                                    <p class="form-row address-field validate-required form-row-wide">
                                        <label for="billing_city">Town / City <abbr class="required" title="required">*</abbr></label>
                                        <input type="text" class="input-text" name="billing_city" id="billing_city" value="{{ $defaultCity }}" required />
                                    </p>

                                    <p class="form-row address-field validate-required form-row-first">
                                        <label for="billing_state">Panay Island Province <abbr class="required" title="required">*</abbr></label>
                                        <select name="billing_state" id="billing_state" required>
                                            @foreach (['Iloilo', 'Capiz', 'Aklan', 'Antique', 'Guimaras'] as $province)
                                                <option value="{{ $province }}" @selected($defaultState === $province)>{{ $province }}</option>
                                            @endforeach
                                        </select>
                                    </p>

                                    <p class="form-row address-field validate-required form-row-last">
                                        <label for="billing_postcode">Postcode / ZIP <abbr class="required" title="required">*</abbr></label>
                                        <input type="text" class="input-text" name="billing_postcode" id="billing_postcode" value="{{ $defaultPostcode }}" required />
                                    </p>

                                    <p class="form-row form-row-wide validate-required validate-phone" style="clear:both;">
                                        <label for="billing_phone">Phone <abbr class="required" title="required">*</abbr></label>
                                        <input type="tel" class="input-text" name="billing_phone" id="billing_phone" value="{{ $defaultPhone }}" required />
                                    </p>

                                    <p class="form-row form-row-wide validate-required validate-email">
                                        <label for="billing_email">Email address <abbr class="required" title="required">*</abbr></label>
                                        <input type="email" class="input-text" name="billing_email" id="billing_email" value="{{ $defaultEmail }}" required />
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-2">
                            <div class="woocommerce-additional-fields">
                                <h3>Additional information</h3>
                                <div class="woocommerce-additional-fields__field-wrapper">
                                    <p class="form-row notes" id="order_comments_field">
                                        <label for="order_comments">Order notes (optional)</label>
                                        <textarea name="order_comments" class="input-text" id="order_comments" placeholder="Notes about your order, e.g. special notes for delivery." rows="4">{{ old('order_comments') }}</textarea>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h3 id="order_review_heading">Your order</h3>

                    <div id="order_review" class="woocommerce-checkout-review-order">
                        <table class="shop_table woocommerce-checkout-review-order-table" cellspacing="0">
                            <thead>
                                <tr>
                                    <th class="product-name">Product</th>
                                    <th class="product-total">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cartItems as $item)
                                    <tr class="cart_item">
                                        <td class="product-name">
                                            {{ $item['display_name'] ?? $item['product']['name'] }}&nbsp;
                                            <strong class="product-quantity">&times;&nbsp;{{ $item['quantity'] }}</strong>
                                        </td>
                                        <td class="product-total">
                                            <span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">₱</span>{{ number_format((float) $item['line_total'], 2) }}</bdi></span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="cart-subtotal">
                                    <th>Subtotal</th>
                                    <td><span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">₱</span>{{ number_format((float) $cartTotal, 2) }}</bdi></span></td>
                                </tr>
                                <tr class="woocommerce-shipping-totals shipping">
                                    <th>Shipping</th>
                                    <td>Free shipping</td>
                                </tr>
                                <tr class="order-total">
                                    <th>Total</th>
                                    <td><strong><span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">₱</span>{{ number_format((float) $cartTotal, 2) }}</bdi></span></strong></td>
                                </tr>
                            </tfoot>
                        </table>

                        <div id="payment" class="woocommerce-checkout-payment">
                            @php($selectedMethod = old('payment_method', 'cod'))
                            <ul class="wc_payment_methods payment_methods methods" aria-label="Payment methods" style="list-style:none;padding-left:0;margin-top:0;">
                                <li class="wc_payment_method payment_method_cod" style="margin-bottom:12px;">
                                    <input id="payment_method_cod" type="radio" class="input-radio" name="payment_method" value="cod" @checked($selectedMethod === 'cod') style="width:auto;margin-right:8px;" />
                                    <label for="payment_method_cod" style="display:inline-block;font-weight:700;">Cash on delivery</label>
                                    <div id="panel_cod" class="payment_box payment_method_cod" style="padding:14px 16px;margin-top:10px;">
                                        <p style="margin:0;">Pay with cash upon delivery.</p>
                                    </div>
                                </li>

                                <li class="wc_payment_method payment_method_gcash" style="margin-bottom:12px;">
                                    <input id="payment_method_gcash" type="radio" class="input-radio" name="payment_method" value="gcash" @checked($selectedMethod === 'gcash') style="width:auto;margin-right:8px;" />
                                    <label for="payment_method_gcash" style="display:inline-block;font-weight:700;">GCash QR Payment</label>
                                    <div id="panel_gcash" class="payment_box" style="padding:14px 16px;margin-top:10px;display:none;">
                                        <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
                                            <img src="{{ asset('assets/payments/gcash-qr.jpg') }}" alt="GCash Payment QR Code" style="width:112px;height:112px;object-fit:contain;background:#fff;padding:6px;border-radius:8px;border:1px solid var(--gw-border);" />
                                            <div>
                                                <p style="margin:0 0 6px 0;font-weight:700;">Scan GCash QR to Pay &#8369;{{ number_format((float) $cartTotal, 2) }}</p>
                                                <p style="margin:0;font-size:13px;">Upload your GCash transaction screenshot below for yard verification.</p>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <li class="wc_payment_method payment_method_bank" style="margin-bottom:12px;">
                                    <input id="payment_method_bank" type="radio" class="input-radio" name="payment_method" value="bank_transfer" @checked($selectedMethod === 'bank_transfer') style="width:auto;margin-right:8px;" />
                                    <label for="payment_method_bank" style="display:inline-block;font-weight:700;">Bank Transfer (BDO Unibank)</label>
                                    <div id="panel_bank_transfer" class="payment_box" style="padding:14px 16px;margin-top:10px;display:none;">
                                        <p style="margin:0 0 4px 0;"><strong>Bank:</strong> BDO Unibank — Iloilo Branch</p>
                                        <p style="margin:0 0 4px 0;"><strong>Account Name:</strong> F+ Construction &amp; Supply</p>
                                        <p style="margin:0;"><strong>Account Number:</strong> 0012-3456-7890</p>
                                    </div>
                                </li>
                            </ul>

                            <div id="payment_proof_wrap" style="margin-top:14px;display:none;">
                                <label for="payment_proof" style="display:block;font-weight:700;margin-bottom:6px;">
                                    Upload Payment Receipt / Screenshot <abbr class="required" title="required">*</abbr>
                                </label>
                                <input type="file" id="payment_proof" name="payment_proof" accept="image/png,image/jpeg,image/webp" class="input-text" />
                            </div>

                            <div class="form-row place-order" style="margin-top:20px;">
                                <button type="submit" class="button alt" name="woocommerce_checkout_place_order" id="place_order" value="Place order">
                                    Place order
                                </button>
                            </div>
                        </div>
                        <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const radios = document.querySelectorAll('input[name="payment_method"]');
                            const panels = {
                                cod: document.getElementById('panel_cod'),
                                gcash: document.getElementById('panel_gcash'),
                                bank_transfer: document.getElementById('panel_bank_transfer'),
                            };
                            const proofWrap = document.getElementById('payment_proof_wrap');
                            function syncPaymentPanels() {
                                const selected = document.querySelector('input[name="payment_method"]:checked')?.value || 'cod';
                                Object.entries(panels).forEach(([k, el]) => {
                                    if (el) el.style.display = k === selected ? 'block' : 'none';
                                });
                                if (proofWrap) {
                                    proofWrap.style.display = (selected === 'gcash' || selected === 'bank_transfer') ? 'block' : 'none';
                                }
                            }
                            radios.forEach((r) => r.addEventListener('change', syncPaymentPanels));
                            syncPaymentPanels();
                        });
                        </script>
                    </div>
                </form>
            @endif
        </div>
    </div>
</main>
</x-public-layout>
