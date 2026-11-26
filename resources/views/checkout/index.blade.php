@php
    $authUser = auth()->user();
    $defaultName = old('customer_name', $authUser?->name ?? '');
    $defaultEmail = old('customer_email', $authUser?->email ?? '');
    $defaultPhone = old('customer_phone', $authUser?->phone ?? '');
    $defaultAddress = old('delivery_address', $authUser?->address ?? '');
    $defaultCity = old('city', 'Dumangas');
    $defaultPayment = old('payment_method', 'Cash on Delivery (Dump Truck Yard Dispatch)');
@endphp

<x-public-layout
    title="Requisition Checkout — F+ CONSTRUCTION"
    description="Confirm site delivery coordinates and dispatch instructions for your F+ Construction material order."
    body-class="woocommerce-checkout"
    :hide-dispatch="true"
>
<section class="gw-checkout-section">
    <div class="gw-subpage-hero" style="padding:48px 0 36px;border-bottom:1px solid var(--gw-border);background:radial-gradient(circle at top right, rgba(245, 158, 11, 0.08), transparent 55%);">
        <div class="gw-container" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:20px;">
            <div>
                <div class="gw-section-eyebrow" style="margin-bottom:10px;">
                    <i class="fas fa-truck-loading" aria-hidden="true"></i> DISPATCH SCHEDULING &amp; CHECKOUT
                </div>
                <h1 class="gw-chapter-title" style="margin:0;">
                    {{ $confirmedOrder ? 'Requisition Order Confirmed' : 'Requisition Checkout' }}
                </h1>
                <p class="gw-section-desc" style="margin:10px 0 0;max-width:620px;">
                    {{ $confirmedOrder
                        ? 'Your order has been logged for F+ Construction yard batching and delivery coordination across Iloilo.'
                        : 'Enter recipient details and project site drop-off coordinates across Dumangas, Iloilo City, or Panay.' }}
                </p>
            </div>
            <a href="{{ route('cart.index') }}" class="gw-btn-ghost">
                <i class="fas fa-arrow-left" aria-hidden="true"></i>
                <span>Back to Cart</span>
            </a>
        </div>
    </div>

    <div class="gw-container" style="padding-top:44px;padding-bottom:84px;">
        <div class="woocommerce">
            @if ($confirmedOrder)
                <div class="woocommerce-message" role="status">
                    <strong>Thank you! Material Requisition #{{ $confirmedOrder['id'] }} has been logged.</strong>
                </div>

                <div class="gw-portal-card" style="padding:32px;">
                    <div class="gw-portal-card-header">
                        <div>
                            <div style="font-family:var(--gw-font-mono);font-size:12px;color:var(--gw-amber);text-transform:uppercase;">
                                OFFICIAL F+ YARD DISPATCH VOUCHER
                            </div>
                            <h2 class="gw-portal-card-title" style="margin-top:6px;">
                                Order #{{ $confirmedOrder['id'] }} — {{ $confirmedOrder['customer_name'] }}
                            </h2>
                        </div>
                        <span class="gw-status-badge is-{{ str_replace('wc-', '', $confirmedOrder['status']) }}">
                            {{ $confirmedOrder['status_label'] }}
                        </span>
                    </div>

                    <div class="gw-portal-bento" style="margin-bottom:24px;">
                        <div class="gw-portal-metric">
                            <span class="gw-portal-metric-label">Order Date</span>
                            <span style="font-weight:700;color:#fff;">{{ $confirmedOrder['date'] }}</span>
                        </div>
                        <div class="gw-portal-metric">
                            <span class="gw-portal-metric-label">Delivery Coordinates</span>
                            <span style="font-weight:600;color:#e2e8f0;">{{ $confirmedOrder['shipping_address'] }}</span>
                        </div>
                        <div class="gw-portal-metric">
                            <span class="gw-portal-metric-label">Payment Terms</span>
                            <span style="font-weight:600;color:#e2e8f0;">{{ $confirmedOrder['payment_method'] }}</span>
                        </div>
                        <div class="gw-portal-metric">
                            <span class="gw-portal-metric-label">Requisition Total</span>
                            <span class="gw-portal-metric-val" style="color:var(--gw-amber-bright);">{{ $confirmedOrder['total_formatted'] }}</span>
                        </div>
                    </div>

                    <div class="gw-table-responsive">
                        <table class="shop_table" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Material / Service</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th style="text-align:right;">Line Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($confirmedOrder['items'] as $line)
                                    <tr>
                                        <td><strong>{{ $line['name'] }}</strong></td>
                                        <td style="font-family:var(--gw-font-mono);">{{ $line['qty'] }}</td>
                                        <td style="font-family:var(--gw-font-mono);">{{ $line['price'] }}</td>
                                        <td style="text-align:right;font-family:var(--gw-font-mono);color:var(--gw-amber-bright);font-weight:700;">
                                            {{ $line['total'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:flex-end;">
                        <a href="{{ route('portal') }}" class="gw-btn-ghost">
                            <i class="fas fa-user-circle" aria-hidden="true"></i>
                            <span>View in Client Portal</span>
                        </a>
                        <a href="{{ route('shop.index') }}" class="gw-btn-amber">
                            <span>Order More Materials</span>
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            @elseif (empty($cartItems))
                <div class="woocommerce-info" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
                    <div>
                        <strong style="color:#fff;">No materials queued for checkout.</strong>
                        <p style="margin:6px 0 0;color:var(--gw-text-muted);font-size:14px;">
                            Add construction materials or engineering services to your requisition cart first.
                        </p>
                    </div>
                    <a href="{{ route('shop.index') }}" class="gw-btn-amber">
                        <span>Go to Material Store</span>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            @else
                @if ($errors->any())
                    <div class="woocommerce-error" role="alert">
                        <strong>Please correct the checkout details below:</strong>
                        <ul style="margin:8px 0 0 18px;padding:0;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="checkout woocommerce-checkout" method="POST" action="{{ route('checkout.store') }}">
                    @csrf
                    <div class="gw-cart-layout">
                        <div>
                            <h3>1. Site Contact &amp; Delivery Coordinates</h3>
                            <div class="gw-form-grid">
                                <div class="gw-form-group">
                                    <label class="gw-form-label" for="customer_name">Recipient / Project Engineer Name *</label>
                                    <input type="text" id="customer_name" name="customer_name" class="input-text" value="{{ $defaultName }}" placeholder="Engr. Juan Dela Cruz" required />
                                </div>
                                <div class="gw-form-group">
                                    <label class="gw-form-label" for="customer_phone">Mobile Contact Number *</label>
                                    <input type="text" id="customer_phone" name="customer_phone" class="input-text" value="{{ $defaultPhone }}" placeholder="0908 782 7867" required />
                                </div>
                                <div class="gw-form-group is-full">
                                    <label class="gw-form-label" for="customer_email">Email for Dispatch Voucher *</label>
                                    <input type="email" id="customer_email" name="customer_email" class="input-text" value="{{ $defaultEmail }}" placeholder="client@fplus.ph" required />
                                </div>
                                <div class="gw-form-group is-full">
                                    <label class="gw-form-label" for="delivery_address">Project Site Street / Barangay / Landmark *</label>
                                    <input type="text" id="delivery_address" name="delivery_address" class="input-text" value="{{ $defaultAddress }}" placeholder="Brgy. Ermita, National Highway" required />
                                </div>
                                <div class="gw-form-group is-full">
                                    <label class="gw-form-label" for="city">Municipality / City (Iloilo &amp; Panay) *</label>
                                    <input type="text" id="city" name="city" class="input-text" value="{{ $defaultCity }}" placeholder="Dumangas / Iloilo City" required />
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3>2. Order Review &amp; Settlement</h3>
                            <table class="shop_table woocommerce-checkout-review-order-table" cellspacing="0" style="margin-bottom:20px;">
                                <thead>
                                    <tr>
                                        <th>Material</th>
                                        <th style="text-align:right;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cartItems as $item)
                                        <tr>
                                            <td>
                                                {{ $item['product']['name'] }}
                                                <strong style="font-family:var(--gw-font-mono);color:var(--gw-amber);">&times; {{ $item['quantity'] }}</strong>
                                            </td>
                                            <td style="text-align:right;font-family:var(--gw-font-mono);font-weight:700;">
                                                ₱{{ number_format((float) $item['line_total'], 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Total Payable</th>
                                        <td style="text-align:right;font-family:var(--gw-font-mono);font-size:18px;font-weight:800;color:var(--gw-amber-bright);">
                                            ₱{{ number_format((float) $cartTotal, 2) }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>

                            <div id="payment" class="woocommerce-checkout-payment">
                                <div class="gw-form-group" style="margin-bottom:18px;">
                                    <label class="gw-form-label" for="payment_method">Preferred Settlement &amp; Dispatch Mode *</label>
                                    <select id="payment_method" name="payment_method" required>
                                        <option value="Cash on Delivery (Dump Truck Yard Dispatch)" @selected($defaultPayment === 'Cash on Delivery (Dump Truck Yard Dispatch)')>
                                            Cash on Delivery (Dump Truck Yard Dispatch)
                                        </option>
                                        <option value="Yard Pickup &amp; Counter Settlement (Dumangas)" @selected($defaultPayment === 'Yard Pickup & Counter Settlement (Dumangas)')>
                                            Yard Pickup &amp; Counter Settlement (Dumangas)
                                        </option>
                                        <option value="Bank Transfer / GCash Corporate Verification" @selected($defaultPayment === 'Bank Transfer / GCash Corporate Verification')>
                                            Bank Transfer / GCash Corporate Verification
                                        </option>
                                    </select>
                                </div>

                                <button type="submit" id="place_order" class="button alt">
                                    Place Material Order &rarr;
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>
</section>
</x-public-layout>
