@php
    $firstName = $user ? (explode(' ', trim($user->name))[0] ?: $user->name) : '';
    $lastName = $user ? trim(substr($user->name, strlen($firstName))) : '';
    $totalInventory = count($adminProducts);
    $totalOrdersCount = count($adminOrders);
    $totalInquiriesCount = count($adminInquiries);
    $pendingInquiriesCount = count(array_filter($adminInquiries, fn (array $inq): bool => $inq['status'] === 'Pending Review'));
@endphp

<x-public-layout
    title="{{ $user ? ($adminView ? 'Admin Operations Console' : 'Client Dossier') : 'Client Portal Sign In' }} — F+ CONSTRUCTION"
    description="Access your F+ Construction Client Dossier, track material requisition deliveries, manage inquiries, or operate the Executive Console."
    :hide-dispatch="true"
>
<section class="gw-portal-section">
    <div class="gw-container">
        @if (! $user)
            {{-- ==============================================================
                 UNAUTHENTICATED PORTAL ACCESS (LOGIN / REGISTER / RECOVER)
                 ============================================================== --}}
            <div class="gw-portal-hero">
                <div>
                    <div class="gw-portal-hero-meta">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                        <span>F+ CONSTRUCTION · SECURE PORTAL</span>
                    </div>
                    <h1 class="gw-portal-hero-title">Client Dossier &amp; Operations Portal</h1>
                    <p class="gw-portal-hero-subtitle">
                        <span>Track aggregate dispatches, download printable receipts, and review site build quotations.</span>
                    </p>
                </div>
                <div class="gw-portal-hero-actions">
                    <a href="{{ route('shop.index') }}" class="gw-btn-sm gw-btn-sm-ghost">
                        <i class="fas fa-store" aria-hidden="true"></i>
                        <span>Material Store</span>
                    </a>
                    <a href="{{ route('login') }}" class="gw-btn-sm gw-btn-sm-ghost">
                        <i class="fas fa-key" aria-hidden="true"></i>
                        <span>Standard Auth Login</span>
                    </a>
                </div>
            </div>

            <div class="gw-portal-nav-bar" role="tablist" aria-label="Portal Authentication Tabs">
                <button type="button" class="gw-portal-tab-btn is-active" data-tab="login">
                    <i class="fas fa-sign-in-alt" aria-hidden="true"></i> Sign In
                </button>
                <button type="button" class="gw-portal-tab-btn" data-tab="register">
                    <i class="fas fa-user-plus" aria-hidden="true"></i> Create Client Dossier
                </button>
                <button type="button" class="gw-portal-tab-btn" data-tab="recover">
                    <i class="fas fa-unlock-alt" aria-hidden="true"></i> Reset Password
                </button>
            </div>

            <div class="gw-portal-panel is-active" id="gw-tab-login">
                <div class="gw-portal-card" style="max-width:620px;margin:0 auto;">
                    <div class="gw-portal-card-header">
                        <h2 class="gw-portal-card-title">
                            <i class="fas fa-lock" aria-hidden="true"></i> Sign In to F+ Portal
                        </h2>
                    </div>

                    <form id="gw-portal-login-form" method="POST" action="{{ route('gwapo.ajax') }}">
                        @csrf
                        <div class="gw-form-grid">
                            <div class="gw-form-group is-full">
                                <label class="gw-form-label" for="gw-login-username">Registered Email Address *</label>
                                <input type="email" id="gw-login-username" name="username" class="gw-form-input" placeholder="client@fplus.ph" required />
                            </div>
                            <div class="gw-form-group is-full">
                                <label class="gw-form-label" for="gw-login-password">Password *</label>
                                <div class="gw-password-wrapper">
                                    <input type="password" id="gw-login-password" name="password" class="gw-form-input" placeholder="Enter your password" required />
                                    <button type="button" class="gw-password-toggle" data-target="gw-login-password" aria-label="Toggle password visibility">
                                        <i class="fas fa-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="gw-form-group is-full" style="flex-direction:row;align-items:center;justify-content:space-between;flex-wrap:wrap;">
                                <label style="display:inline-flex;align-items:center;gap:8px;color:var(--gw-text-muted);font-size:13px;cursor:pointer;">
                                    <input type="checkbox" name="remember" value="forever" />
                                    <span>Keep this session active</span>
                                </label>
                                <span style="font-family:var(--gw-font-mono);font-size:11.5px;color:var(--gw-text-dim);">
                                    Admins automatically unlock the Operations Console
                                </span>
                            </div>
                            <div class="gw-form-group is-full">
                                <button type="submit" class="gw-btn-amber" style="width:100%;justify-content:center;">
                                    <span>Authenticate &amp; Enter Portal</span>
                                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="gw-portal-panel" id="gw-tab-register">
                <div class="gw-portal-card" style="max-width:720px;margin:0 auto;">
                    <div class="gw-portal-card-header">
                        <h2 class="gw-portal-card-title">
                            <i class="fas fa-user-plus" aria-hidden="true"></i> Establish New Client Dossier
                        </h2>
                    </div>

                    <form id="gw-portal-register-form" method="POST" action="{{ route('gwapo.ajax') }}">
                        @csrf
                        <div class="gw-form-grid">
                            <div class="gw-form-group">
                                <label class="gw-form-label" for="gw-reg-first">First Name *</label>
                                <input type="text" id="gw-reg-first" name="first_name" class="gw-form-input" placeholder="Juan" required />
                            </div>
                            <div class="gw-form-group">
                                <label class="gw-form-label" for="gw-reg-last">Last Name *</label>
                                <input type="text" id="gw-reg-last" name="last_name" class="gw-form-input" placeholder="Dela Cruz" required />
                            </div>
                            <div class="gw-form-group">
                                <label class="gw-form-label" for="gw-reg-email">Email Address *</label>
                                <input type="email" id="gw-reg-email" name="email" class="gw-form-input" placeholder="name@example.com" required />
                            </div>
                            <div class="gw-form-group">
                                <label class="gw-form-label" for="gw-reg-phone">Mobile Contact *</label>
                                <input type="text" id="gw-reg-phone" name="phone" class="gw-form-input" placeholder="0908 782 7867" required />
                            </div>
                            <div class="gw-form-group">
                                <label class="gw-form-label" for="gw-reg-password">Portal Password (min. 6 characters) *</label>
                                <div class="gw-password-wrapper">
                                    <input type="password" id="gw-reg-password" name="password" class="gw-form-input" minlength="6" placeholder="Create a secure password" required />
                                    <button type="button" class="gw-password-toggle" data-target="gw-reg-password" aria-label="Toggle password visibility">
                                        <i class="fas fa-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="gw-form-group">
                                <label class="gw-form-label" for="gw-reg-confirm-password">Confirm Password *</label>
                                <div class="gw-password-wrapper">
                                    <input type="password" id="gw-reg-confirm-password" name="confirm_password" class="gw-form-input" minlength="6" placeholder="Re-enter password" required />
                                    <button type="button" class="gw-password-toggle" data-target="gw-reg-confirm-password" aria-label="Toggle confirm password visibility">
                                        <i class="fas fa-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="gw-form-group is-full">
                                <button type="submit" class="gw-btn-amber" style="width:100%;justify-content:center;">
                                    <span>Create Client Dossier</span>
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="gw-portal-panel" id="gw-tab-recover">
                <div class="gw-portal-card" style="max-width:620px;margin:0 auto;">
                    <div class="gw-portal-card-header">
                        <h2 class="gw-portal-card-title">
                            <i class="fas fa-key" aria-hidden="true"></i> Password Recovery Dispatch
                        </h2>
                    </div>

                    <form id="gw-portal-reset-form" method="POST" action="{{ route('gwapo.ajax') }}">
                        @csrf
                        <div class="gw-form-grid">
                            <div class="gw-form-group is-full">
                                <label class="gw-form-label" for="gw-reset-email">Account Email Address *</label>
                                <input type="email" id="gw-reset-email" name="user_login" class="gw-form-input" placeholder="registered@example.com" required />
                            </div>
                            <div class="gw-form-group is-full">
                                <button type="submit" class="gw-btn-amber" style="width:100%;justify-content:center;">
                                    <span>Send Recovery Link</span>
                                    <i class="fas fa-paper-plane" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        @elseif ($adminView)
            {{-- ==============================================================
                 ADMIN EXECUTIVE OPERATIONS CONSOLE
                 ============================================================== --}}
            <div class="gw-portal-hero">
                <div>
                    <div class="gw-portal-hero-meta">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                        <span>EXECUTIVE OPERATIONS CONSOLE · {{ strtoupper($user->role?->label() ?? 'Administrator') }}</span>
                    </div>
                    <h1 class="gw-portal-hero-title">F+ Yard &amp; Engineering Command</h1>
                    <p class="gw-portal-hero-subtitle">
                        <span>Signed in as <strong>{{ $user->name }}</strong> ({{ $user->email }})</span>
                    </p>
                </div>
                <div class="gw-portal-hero-actions">
                    <a href="{{ route('portal', ['view' => 'client']) }}" class="gw-btn-sm gw-btn-sm-ghost">
                        <i class="fas fa-user" aria-hidden="true"></i>
                        <span>Client View</span>
                    </a>
                    <a href="{{ route('admin.dashboard') }}" class="gw-btn-sm gw-btn-sm-amber">
                        <i class="fas fa-sliders-h" aria-hidden="true"></i>
                        <span>Laravel Admin</span>
                    </a>
                    <form method="POST" action="{{ route('portal.logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="gw-btn-sm gw-btn-sm-danger">
                            <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="gw-portal-bento">
                <div class="gw-portal-metric">
                    <span class="gw-portal-metric-label">Catalog SKUs</span>
                    <span class="gw-portal-metric-val">{{ $totalInventory }}</span>
                    <span class="gw-portal-metric-sub">Active construction materials</span>
                </div>
                <div class="gw-portal-metric">
                    <span class="gw-portal-metric-label">Material Orders</span>
                    <span class="gw-portal-metric-val">{{ $totalOrdersCount }}</span>
                    <span class="gw-portal-metric-sub">Tracked dump-truck &amp; yard hauls</span>
                </div>
                <div class="gw-portal-metric">
                    <span class="gw-portal-metric-label">Build Inquiries</span>
                    <span class="gw-portal-metric-val">{{ $totalInquiriesCount }}</span>
                    <span class="gw-portal-metric-sub">{{ $pendingInquiriesCount }} pending engineering review</span>
                </div>
            </div>

            <div class="gw-portal-nav-bar" role="tablist" aria-label="Admin Console Tabs">
                <button type="button" class="gw-portal-tab-btn is-active" data-tab="inventory">
                    <i class="fas fa-boxes" aria-hidden="true"></i> Inventory &amp; Pricing
                </button>
                <button type="button" class="gw-portal-tab-btn" data-tab="orders">
                    <i class="fas fa-truck" aria-hidden="true"></i> Material Orders ({{ $totalOrdersCount }})
                </button>
                <button type="button" class="gw-portal-tab-btn" data-tab="inquiries">
                    <i class="fas fa-file-signature" aria-hidden="true"></i> Project Inquiries ({{ $totalInquiriesCount }})
                </button>
            </div>

            {{-- Admin Tab 1: Inventory --}}
            <div class="gw-portal-panel is-active" id="gw-tab-inventory">
                <div class="gw-portal-card">
                    <div class="gw-portal-card-header">
                        <h2 class="gw-portal-card-title">
                            <i class="fas fa-cubes" aria-hidden="true"></i> Live Supply Catalog &amp; Stock Control
                        </h2>
                        <button type="button" id="gw-open-add-product-btn" class="gw-btn-sm gw-btn-sm-amber">
                            <i class="fas fa-plus" aria-hidden="true"></i>
                            <span>Add Material SKU</span>
                        </button>
                    </div>

                    <div class="gw-table-responsive">
                        <table class="gw-table">
                            <thead>
                                <tr>
                                    <th>ID / SKU</th>
                                    <th>Material Name</th>
                                    <th>Regular (₱)</th>
                                    <th>Sale (₱)</th>
                                    <th>In Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($adminProducts as $p)
                                    <tr data-product-id="{{ $p['id'] }}">
                                        <td style="font-family:var(--gw-font-mono);color:var(--gw-amber);">#{{ $p['id'] }}<br /><small style="color:var(--gw-text-dim);">{{ $p['sku'] }}</small></td>
                                        <td>
                                            <strong>{{ $p['name'] }}</strong><br />
                                            <small style="color:var(--gw-text-dim);">{{ $p['category_label'] }}</small>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" name="regular_price" class="gw-form-input gw-product-regular-price" value="{{ $p['regular_price'] }}" style="min-width:110px;padding:8px 10px;" />
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" name="sale_price" class="gw-form-input gw-product-sale-price" value="{{ $p['sale_price'] ?? '' }}" placeholder="—" style="min-width:110px;padding:8px 10px;" />
                                        </td>
                                        <td>
                                            <div style="display:inline-flex;align-items:center;">
                                                <label class="gw-switch" aria-label="Stock status for {{ $p['name'] }}">
                                                    <input type="checkbox" name="stock_status" class="gw-stock-toggle" @checked($p['in_stock']) />
                                                    <span class="gw-slider"></span>
                                                </label>
                                                <span class="gw-stock-label" style="font-family:var(--gw-font-mono);font-size:11px;margin-left:8px;color:{{ $p['in_stock'] ? '#34d399' : '#f87171' }};">{{ $p['in_stock'] ? 'IN STOCK' : 'OUT OF STOCK' }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <button type="button" class="gw-btn-sm gw-btn-sm-amber gw-admin-save-product-btn" data-product-id="{{ $p['id'] }}">
                                                <i class="fas fa-save" aria-hidden="true"></i> Save
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Admin Tab 2: Orders --}}
            <div class="gw-portal-panel" id="gw-tab-orders">
                <div class="gw-portal-card">
                    <div class="gw-portal-card-header">
                        <h2 class="gw-portal-card-title">
                            <i class="fas fa-shipping-fast" aria-hidden="true"></i> Material Requisition &amp; Dispatch Queue
                        </h2>
                    </div>

                    <div class="gw-table-responsive">
                        <table class="gw-table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Client &amp; Drop-Off</th>
                                    <th>Total</th>
                                    <th>Dispatch Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($adminOrders as $order)
                                    <tr data-order-id="{{ $order['id'] }}">
                                        <td style="font-family:var(--gw-font-mono);font-weight:700;color:var(--gw-amber);">
                                            #{{ $order['id'] }}<br />
                                            <small style="color:var(--gw-text-dim);font-weight:400;">{{ $order['date'] }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ $order['customer_name'] }}</strong><br />
                                            <small style="color:var(--gw-text-muted);">{{ $order['customer_email'] }} · {{ $order['shipping_address'] }}</small>
                                        </td>
                                        <td style="font-family:var(--gw-font-mono);font-weight:700;">{{ $order['total_formatted'] }}</td>
                                        <td>
                                            <select name="status" class="gw-form-select gw-order-status-select" style="min-width:190px;padding:8px 34px 8px 12px;">
                                                <option value="pending" @selected($order['status'] === 'pending')>Pending Verification</option>
                                                <option value="processing" @selected($order['status'] === 'processing')>Processing &amp; Batching</option>
                                                <option value="wc-delivery" @selected($order['status'] === 'wc-delivery')>Out for Delivery</option>
                                                <option value="completed" @selected($order['status'] === 'completed')>Completed / Delivered</option>
                                                <option value="cancelled" @selected($order['status'] === 'cancelled')>Cancelled</option>
                                            </select>
                                        </td>
                                        <td>
                                            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                                <button type="button" class="gw-btn-sm gw-btn-sm-amber gw-admin-save-order-btn" data-order-id="{{ $order['id'] }}">
                                                    Update
                                                </button>
                                                <button type="button" class="gw-btn-sm gw-btn-sm-ghost gw-view-receipt-btn" data-receipt='@json(array_merge($order, ['total' => $order['total_formatted']]))'>
                                                    Receipt
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Admin Tab 3: Inquiries --}}
            <div class="gw-portal-panel" id="gw-tab-inquiries">
                <div class="gw-portal-card">
                    <div class="gw-portal-card-header">
                        <h2 class="gw-portal-card-title">
                            <i class="fas fa-drafting-compass" aria-hidden="true"></i> Engineering &amp; Build Quotation Dossiers
                        </h2>
                    </div>

                    @foreach ($adminInquiries as $inq)
                        <div class="gw-inquiry-card gw-inquiry-admin-card" data-inquiry-id="{{ $inq['id'] }}">
                            <div class="gw-inquiry-meta-bar">
                                <div>
                                    <span class="gw-inquiry-division">#{{ $inq['id'] }} · {{ $inq['project_scope'] }}</span>
                                    <div style="margin-top:4px;font-size:14px;">
                                        <strong>{{ $inq['client_name'] }}</strong>
                                        <span style="color:var(--gw-text-muted);"> · {{ $inq['client_email'] }} · {{ $inq['client_phone'] }}</span>
                                    </div>
                                </div>
                                <span style="font-family:var(--gw-font-mono);font-size:12px;color:var(--gw-text-dim);">{{ $inq['date'] }}</span>
                            </div>

                            <div class="gw-inquiry-notes">{{ $inq['project_notes'] }}</div>

                            <div class="gw-form-grid" style="margin-top:14px;">
                                <div class="gw-form-group">
                                    <label class="gw-form-label">Review Status</label>
                                    <select name="status" class="gw-form-select gw-inquiry-status-select">
                                        @foreach (['Pending Review', 'Site Visit Scheduled', 'Quotation Dispatched', 'Contract Signed', 'Completed', 'Archived'] as $opt)
                                            <option value="{{ $opt }}" @selected($inq['status'] === $opt)>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="gw-form-group is-full">
                                    <label class="gw-form-label">Engineer Response / Site Advisory Note</label>
                                    <textarea name="admin_notes" rows="2" class="gw-form-textarea gw-inquiry-admin-notes" placeholder="Enter field visit date or quotation notes visible to the client...">{{ $inq['admin_notes'] }}</textarea>
                                </div>
                                <div class="gw-form-group is-full" style="align-items:flex-end;">
                                    <button type="button" class="gw-btn-sm gw-btn-sm-amber gw-admin-save-inquiry-btn" data-inquiry-id="{{ $inq['id'] }}">
                                        <i class="fas fa-save" aria-hidden="true"></i> Save Review &amp; Notify Client
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        @else
            {{-- ==============================================================
                 CLIENT HUB (ORDERS / INQUIRIES / PROFILE)
                 ============================================================== --}}
            <div class="gw-portal-hero">
                <div>
                    <div class="gw-portal-hero-meta">
                        <i class="fas fa-user-check" aria-hidden="true"></i>
                        <span>VERIFIED CLIENT DOSSIER · {{ strtoupper($user->role?->label() ?? 'Client') }}</span>
                    </div>
                    <h1 class="gw-portal-hero-title">Welcome back, {{ $firstName }}</h1>
                    <p class="gw-portal-hero-subtitle">
                        <span>{{ $user->email }}</span>
                        @if ($user->phone)
                            <span>· {{ $user->phone }}</span>
                        @endif
                    </p>
                </div>
                <div class="gw-portal-hero-actions">
                    @if ($isAdmin)
                        <a href="{{ route('portal') }}" class="gw-btn-sm gw-btn-sm-amber">
                            <i class="fas fa-shield-alt" aria-hidden="true"></i>
                            <span>Back to Admin Console</span>
                        </a>
                    @endif
                    <a href="{{ route('dashboard') }}" class="gw-btn-sm gw-btn-sm-ghost">
                        <i class="fas fa-tachometer-alt" aria-hidden="true"></i>
                        <span>Laravel Dashboard</span>
                    </a>
                    <form method="POST" action="{{ route('portal.logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="gw-btn-sm gw-btn-sm-danger">
                            <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="gw-portal-bento">
                <div class="gw-portal-metric">
                    <span class="gw-portal-metric-label">My Material Orders</span>
                    <span class="gw-portal-metric-val">{{ count($userOrders) }}</span>
                    <span class="gw-portal-metric-sub">Dump-truck &amp; yard pick-up vouchers</span>
                </div>
                <div class="gw-portal-metric">
                    <span class="gw-portal-metric-label">Build Inquiries</span>
                    <span class="gw-portal-metric-val">{{ count($userInquiries) }}</span>
                    <span class="gw-portal-metric-sub">Direct engineering dispatches</span>
                </div>
                <div class="gw-portal-metric">
                    <span class="gw-portal-metric-label">Active Yard Hub</span>
                    <span class="gw-portal-metric-val" style="font-size:1.35rem;">Dumangas, Iloilo</span>
                    <span class="gw-portal-metric-sub">Mon–Sat · 07:30 AM – 06:00 PM</span>
                </div>
            </div>

            <div class="gw-portal-nav-bar" role="tablist" aria-label="Client Dossier Tabs">
                <button type="button" class="gw-portal-tab-btn is-active" data-tab="orders">
                    <i class="fas fa-receipt" aria-hidden="true"></i> Material Orders ({{ count($userOrders) }})
                </button>
                <button type="button" class="gw-portal-tab-btn" data-tab="inquiries">
                    <i class="fas fa-clipboard-list" aria-hidden="true"></i> Project Inquiries ({{ count($userInquiries) }})
                </button>
                <button type="button" class="gw-portal-tab-btn" data-tab="profile">
                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i> Site Delivery Profile
                </button>
            </div>

            {{-- Client Tab 1: Orders --}}
            <div class="gw-portal-panel is-active" id="gw-tab-orders">
                <div class="gw-portal-card">
                    <div class="gw-portal-card-header">
                        <h2 class="gw-portal-card-title">
                            <i class="fas fa-truck" aria-hidden="true"></i> Material Requisition History
                        </h2>
                        <a href="{{ route('shop.index') }}" class="gw-btn-sm gw-btn-sm-amber">
                            <i class="fas fa-plus" aria-hidden="true"></i> New Order
                        </a>
                    </div>

                    @if (empty($userOrders))
                        <div class="woocommerce-info">
                            No material orders have been recorded under <strong>{{ $user->email }}</strong> yet.
                            <a href="{{ route('shop.index') }}" class="button">Browse Materials</a>
                        </div>
                    @else
                        <div class="gw-table-responsive">
                            <table class="gw-table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Date</th>
                                        <th>Drop-Off Site</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Voucher</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($userOrders as $order)
                                        <tr>
                                            <td style="font-family:var(--gw-font-mono);color:var(--gw-amber);font-weight:700;">#{{ $order['id'] }}</td>
                                            <td>{{ $order['date'] }}</td>
                                            <td>{{ $order['shipping_address'] }}</td>
                                            <td style="font-family:var(--gw-font-mono);font-weight:700;">{{ $order['total_formatted'] }}</td>
                                            <td>
                                                <span class="gw-status-badge is-{{ str_replace('wc-', '', $order['status']) }}">
                                                    {{ $order['status_label'] }}
                                                </span>
                                            </td>
                                            <td>
                                                <button type="button" class="gw-btn-sm gw-btn-sm-ghost gw-view-receipt-btn" data-receipt='@json(array_merge($order, ['total' => $order['total_formatted']]))'>
                                                    <i class="fas fa-print" aria-hidden="true"></i> Receipt
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Client Tab 2: Inquiries --}}
            <div class="gw-portal-panel" id="gw-tab-inquiries">
                <div class="gw-portal-card">
                    <div class="gw-portal-card-header">
                        <h2 class="gw-portal-card-title">
                            <i class="fas fa-drafting-compass" aria-hidden="true"></i> Submitted Project Quotations
                        </h2>
                        <a href="{{ route('home') }}#dispatch" class="gw-btn-sm gw-btn-sm-amber">
                            <i class="fas fa-paper-plane" aria-hidden="true"></i> New Dispatch
                        </a>
                    </div>

                    @if (empty($userInquiries))
                        <div class="woocommerce-info">
                            No engineering inquiries found for <strong>{{ $user->email }}</strong>.
                            <a href="{{ route('home') }}#dispatch" class="button">Request Quote</a>
                        </div>
                    @else
                        @foreach ($userInquiries as $inq)
                            <div class="gw-inquiry-card">
                                <div class="gw-inquiry-meta-bar">
                                    <span class="gw-inquiry-division">#{{ $inq['id'] }} · {{ $inq['project_scope'] }}</span>
                                    <span class="gw-status-badge is-processing">{{ $inq['status'] }}</span>
                                </div>
                                <div style="font-family:var(--gw-font-mono);font-size:12px;color:var(--gw-text-dim);margin-bottom:8px;">
                                    Logged {{ $inq['date'] }}
                                </div>
                                <div class="gw-inquiry-notes">{{ $inq['project_notes'] }}</div>
                                @if (! empty($inq['admin_notes']))
                                    <div class="gw-inquiry-admin-reply">
                                        <div class="gw-inquiry-admin-reply-title">
                                            <i class="fas fa-hard-hat" aria-hidden="true"></i> Engineering Advisory
                                        </div>
                                        <div>{{ $inq['admin_notes'] }}</div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Client Tab 3: Profile --}}
            <div class="gw-portal-panel" id="gw-tab-profile">
                <div class="gw-portal-card">
                    <div class="gw-portal-card-header">
                        <h2 class="gw-portal-card-title">
                            <i class="fas fa-map-marked-alt" aria-hidden="true"></i> Site Delivery Coordinates
                        </h2>
                    </div>

                    <form id="gw-portal-profile-form" method="POST" action="{{ route('gwapo.ajax') }}">
                        @csrf
                        <div class="gw-form-grid">
                            <div class="gw-form-group">
                                <label class="gw-form-label" for="prof-first">First Name *</label>
                                <input type="text" id="prof-first" name="first_name" class="gw-form-input" value="{{ $firstName }}" required />
                            </div>
                            <div class="gw-form-group">
                                <label class="gw-form-label" for="prof-last">Last Name *</label>
                                <input type="text" id="prof-last" name="last_name" class="gw-form-input" value="{{ $lastName }}" required />
                            </div>
                            <div class="gw-form-group">
                                <label class="gw-form-label" for="prof-phone">Mobile Contact *</label>
                                <input type="text" id="prof-phone" name="phone" class="gw-form-input" value="{{ $user->phone ?? '' }}" placeholder="0908 782 7867" required />
                            </div>
                            <div class="gw-form-group">
                                <label class="gw-form-label" for="prof-addr">Street / Barangay Site Address *</label>
                                <input type="text" id="prof-addr" name="address_1" class="gw-form-input" value="{{ $user->address ?? 'Brgy. Ermita' }}" required />
                            </div>
                            <div class="gw-form-group">
                                <label class="gw-form-label" for="prof-city">City / Municipality *</label>
                                <input type="text" id="prof-city" name="city" class="gw-form-input" value="Dumangas" required />
                            </div>
                            <div class="gw-form-group">
                                <label class="gw-form-label" for="prof-state">Province *</label>
                                <input type="text" id="prof-state" name="state" class="gw-form-input" value="Iloilo" required />
                            </div>
                            <div class="gw-form-group">
                                <label class="gw-form-label" for="prof-zip">Postal Code *</label>
                                <input type="text" id="prof-zip" name="postcode" class="gw-form-input" value="5006" required />
                            </div>
                            <div class="gw-form-group is-full">
                                <button type="submit" class="gw-btn-amber">
                                    <i class="fas fa-save" aria-hidden="true"></i> Save Delivery Profile
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>

    {{-- Add Material Modal (Admin) --}}
    <div id="gw-add-product-modal" class="gw-modal-backdrop" aria-hidden="true">
        <div class="gw-modal-dialog">
            <button type="button" class="gw-modal-close" aria-label="Close Add Material Modal">&times;</button>
            <h2 class="gw-portal-card-title" style="margin-bottom:20px;">
                <i class="fas fa-plus-circle" aria-hidden="true"></i> Catalog New Supply SKU
            </h2>
            <form id="gw-add-product-form" method="POST" action="{{ route('gwapo.ajax') }}">
                @csrf
                <div class="gw-form-grid">
                    <div class="gw-form-group is-full">
                        <label class="gw-form-label" for="add-prod-title">Material Name *</label>
                        <input type="text" id="add-prod-title" name="title" class="gw-form-input" placeholder="Marine Plywood 3/4&quot; (4x8 ft)" required />
                    </div>
                    <div class="gw-form-group">
                        <label class="gw-form-label" for="add-prod-price">Regular Price (₱) *</label>
                        <input type="number" step="0.01" id="add-prod-price" name="price" class="gw-form-input" placeholder="1450.00" required />
                    </div>
                    <div class="gw-form-group">
                        <label class="gw-form-label" for="add-prod-stock">Stock Status</label>
                        <select id="add-prod-stock" name="stock_status" class="gw-form-select">
                            <option value="instock">In Stock (Available for Dispatch)</option>
                            <option value="outofstock">Out of Stock</option>
                        </select>
                    </div>
                    <div class="gw-form-group is-full">
                        <label class="gw-form-label" for="add-prod-desc">Technical Specification</label>
                        <textarea id="add-prod-desc" name="description" rows="3" class="gw-form-textarea" placeholder="Grade, structural compliance, or coverage details..."></textarea>
                    </div>
                    <div class="gw-form-group is-full">
                        <button type="submit" class="gw-btn-amber" style="width:100%;justify-content:center;">
                            <i class="fas fa-check" aria-hidden="true"></i> Add to F+ Material Store
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Printable Receipt Modal --}}
    <div id="gw-receipt-modal" class="gw-modal-backdrop" aria-hidden="true">
        <div class="gw-modal-dialog">
            <button type="button" class="gw-modal-close" aria-label="Close Receipt Modal">&times;</button>
            <div id="gw-receipt-modal-content"></div>
            <div style="display:flex;justify-content:flex-end;gap:10px;">
                <button type="button" class="gw-btn-sm gw-btn-sm-ghost gw-modal-close" style="position:static;width:auto;height:auto;border-radius:9999px;padding:8px 16px;">Close</button>
                <button type="button" id="gw-print-receipt-btn" class="gw-btn-sm gw-btn-sm-amber">
                    <i class="fas fa-print" aria-hidden="true"></i> Print / Save PDF
                </button>
            </div>
        </div>
    </div>

    <div id="gw-portal-toast" class="gw-portal-toast" role="status" aria-live="polite"></div>
</section>
</x-public-layout>
