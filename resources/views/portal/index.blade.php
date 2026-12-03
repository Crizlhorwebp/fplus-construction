@php
    $isLoggedIn = $user !== null;
    $homeUrl = route('home');
    $shopUrl = route('shop.index');
    $cartUrl = route('cart.index');
@endphp

<x-public-layout
    title="Client Portal &amp; Operations Hub — F+ CONSTRUCTION"
    description="F+ Construction Client & Operations Portal. Track material requisitions, inspect aggregate delivery dispatches, and review engineering project bids in Dumangas, Iloilo."
    body-class="gw-account-page"
>
<main class="wp-block-group gw-portal-section">
  <div class="gw-container">

    <!-- HERO HEADER -->
    <div class="gw-portal-hero">
      <div>
        <div class="gw-portal-hero-meta">
          <span class="gw-pulse-dot"></span>
          <span>[ 08 / ARCHITECTURAL ACCESS &amp; OPERATIONS PORTAL ]</span>
          <span>·</span>
          <span>BRGY. ERMITA, DUMANGAS, ILOILO</span>
        </div>
        <h1 class="gw-portal-hero-title">
          @if (! $isLoggedIn)
            Client Authentication &amp; Dispatch Hub.
          @elseif ($adminView)
            Executive Operations Console.
          @else
            Client Requisition &amp; Project Hub.
          @endif
        </h1>
        <div class="gw-portal-hero-subtitle">
          @if (! $isLoggedIn)
            <span>Access project status, requisition hauls, and architectural service quotes.</span>
          @elseif ($adminView)
            <span>Welcome, <strong>{{ $user->name }}</strong> [Root Administrator · Tier 1 Access]</span>
          @else
            <span>Client: <strong>{{ trim($firstName.' '.$lastName) ?: $user->name }}</strong> ({{ $user->email }})</span>
          @endif
        </div>
      </div>

      <div class="gw-portal-hero-actions">
        @if ($isLoggedIn)
          @if ($isAdmin)
            @if ($adminView)
              <a href="{{ route('portal', ['view' => 'client']) }}" class="gw-btn-sm gw-btn-sm-ghost" title="View Portal as Customer">
                <i class="fas fa-eye"></i> Switch to Client View
              </a>
              <a href="{{ route('admin.dashboard') }}" class="gw-btn-sm gw-btn-sm-ghost" title="Open Laravel Admin Dashboard">
                <i class="fas fa-cog"></i> Admin Portal
              </a>
            @else
              <a href="{{ route('portal') }}" class="gw-btn-sm gw-btn-sm-amber">
                <i class="fas fa-shield-alt"></i> Return to Admin Console
              </a>
            @endif
          @endif

          <a href="{{ $cartUrl }}" class="gw-btn-sm gw-btn-sm-ghost">
            <i class="fas fa-shopping-bag"></i> Cart
          </a>
          <form method="POST" action="{{ route('portal.logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="gw-btn-sm gw-btn-sm-danger">
              <i class="fas fa-sign-out-alt"></i> Sign Out
            </button>
          </form>
        @else
          <a href="{{ $shopUrl }}" class="gw-btn-sm gw-btn-sm-ghost">
            <i class="fas fa-store"></i> Full Shop
          </a>
          <a href="{{ $homeUrl }}#construction-services" class="gw-btn-sm gw-btn-sm-amber">
            <i class="fas fa-hard-hat"></i> Services
          </a>
        @endif
      </div>
    </div>


    @if (! $isLoggedIn)
      <!-- ============================================================== -->
      <!-- LOGGED OUT VIEW: LOGIN / REGISTER / RECOVERY                   -->
      <!-- ============================================================== -->
      <div class="gw-portal-nav-bar">
        <button type="button" class="gw-portal-tab-btn is-active" data-tab="login">
          <i class="fas fa-sign-in-alt"></i> [ 01 / SIGN IN ]
        </button>
        <button type="button" class="gw-portal-tab-btn" data-tab="register">
          <i class="fas fa-user-plus"></i> [ 02 / CREATE CLIENT DOSSIER ]
        </button>
        <button type="button" class="gw-portal-tab-btn" data-tab="recover">
          <i class="fas fa-key"></i> [ 03 / RESET ACCESS ]
        </button>
      </div>

      <!-- TAB: SIGN IN -->
      <div class="gw-portal-panel is-active" id="gw-tab-login">
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(320px, 1fr));gap:28px;align-items:start;">

          <!-- Value Props -->
          <div class="gw-portal-card" style="margin-bottom:0;">
            <div class="gw-chapter-meta" style="margin-bottom:12px;color:var(--gw-amber);">
              <span>[ F+ OPERATIONS CREDENTIALS ]</span>
            </div>
            <h2 style="font-family:var(--gw-font-display);font-size:1.65rem;color:var(--gw-text);margin-top:0;">Unified Architectural &amp; Supply Access</h2>
            <p style="color:var(--gw-text-muted);line-height:1.7;font-size:0.9375rem;">
              Sign in to manage your material requisitions, track aggregate delivery hauls throughout Iloilo, inspect architectural blueprint quotations, and access downloadable tax receipts.
            </p>
            <div style="margin-top:24px;display:flex;flex-direction:column;gap:14px;">
              <div style="display:flex;gap:12px;align-items:center;">
                <div style="width:36px;height:36px;border-radius:50%;background:rgba(245,158,11,0.12);display:flex;align-items:center;justify-content:center;color:var(--gw-amber);"><i class="fas fa-truck-loading"></i></div>
                <div style="font-size:0.875rem;color:var(--gw-text);">Real-time dispatch status (Processing, Hauling, Delivered)</div>
              </div>
              <div style="display:flex;gap:12px;align-items:center;">
                <div style="width:36px;height:36px;border-radius:50%;background:rgba(16,185,129,0.12);display:flex;align-items:center;justify-content:center;color:#10b981;"><i class="fas fa-drafting-compass"></i></div>
                <div style="font-size:0.875rem;color:var(--gw-text);">Engineering division quotes with lead engineer reviews</div>
              </div>
              <div style="display:flex;gap:12px;align-items:center;">
                <div style="width:36px;height:36px;border-radius:50%;background:rgba(56,189,248,0.12);display:flex;align-items:center;justify-content:center;color:#38bdf8;"><i class="fas fa-shield-alt"></i></div>
                <div style="font-size:0.875rem;color:var(--gw-text);">Role-based access: Administrators receive direct operations control</div>
              </div>
            </div>
          </div>

          <!-- Login Form Card -->
          <div class="gw-portal-card" style="margin-bottom:0;">
            <div class="gw-portal-card-header">
              <h3 class="gw-portal-card-title"><i class="fas fa-lock"></i> Client &amp; Admin Sign In</h3>
              <span style="font-family:var(--gw-font-mono);font-size:0.75rem;color:var(--gw-text-dim);">SSL ENCRYPTED</span>
            </div>

            <div id="gw-login-error" style="display:none;background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.4);border-radius:8px;padding:12px;color:#fca5a5;font-size:0.875rem;margin-bottom:18px;"></div>

            <form id="gw-portal-login-form">
              <div style="display:flex;flex-direction:column;gap:18px;">
                <div class="gw-form-group">
                  <label class="gw-form-label" for="login-username">Username or Email Address</label>
                  <input type="text" name="username" id="login-username" class="gw-form-input" placeholder="e.g. client@domain.com or admin" required autocomplete="username" />
                </div>

                <div class="gw-form-group">
                  <label class="gw-form-label" for="login-password">
                    <span>Password</span>
                  </label>
                  <div class="gw-password-wrapper">
                    <input type="password" name="password" id="login-password" class="gw-form-input" placeholder="••••••••••••" required autocomplete="current-password" />
                    <button type="button" class="gw-password-toggle" data-target="login-password" aria-label="Toggle password visibility"><i class="fas fa-eye"></i></button>
                  </div>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.8125rem;">
                  <label style="display:inline-flex;align-items:center;gap:8px;color:var(--gw-text-muted);cursor:pointer;">
                    <input type="checkbox" name="remember" value="forever" checked style="accent-color:var(--gw-amber);" />
                    <span>Persist session (Remember Me)</span>
                  </label>
                  <a href="#" class="gw-portal-tab-btn" data-tab="recover" style="padding:0;color:var(--gw-amber);text-decoration:none;">Lost password?</a>
                </div>

                <button type="submit" class="gw-btn-amber" style="width:100%;justify-content:center;padding:14px;font-size:0.9375rem;margin-top:6px;">
                  <span>Authenticate &amp; Enter Portal</span>
                  <i class="fas fa-arrow-right"></i>
                </button>
              </div>
            </form>
          </div>

        </div>
      </div>

      <!-- TAB: CREATE ACCOUNT -->
      <div class="gw-portal-panel" id="gw-tab-register">
        <div class="gw-portal-card" style="max-width:720px;margin:0 auto;">
          <div class="gw-portal-card-header">
            <h3 class="gw-portal-card-title"><i class="fas fa-user-plus"></i> Establish New Client Dossier</h3>
            <span style="font-family:var(--gw-font-mono);font-size:0.75rem;color:var(--gw-emerald);">IMMEDIATE ACTIVATION</span>
          </div>

          <div id="gw-register-error" style="display:none;background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.4);border-radius:8px;padding:12px;color:#fca5a5;font-size:0.875rem;margin-bottom:18px;"></div>

          <form id="gw-portal-register-form">
            <div class="gw-form-grid">
              <div class="gw-form-group">
                <label class="gw-form-label" for="reg-first-name">First Name</label>
                <input type="text" name="first_name" id="reg-first-name" class="gw-form-input" placeholder="e.g. Maria" required />
              </div>
              <div class="gw-form-group">
                <label class="gw-form-label" for="reg-last-name">Last Name / Company</label>
                <input type="text" name="last_name" id="reg-last-name" class="gw-form-input" placeholder="e.g. Santos" required />
              </div>
              <div class="gw-form-group">
                <label class="gw-form-label" for="reg-email">Email Address (Login Identity)</label>
                <input type="email" name="email" id="reg-email" class="gw-form-input" placeholder="client@company.com" required autocomplete="email" />
              </div>
              <div class="gw-form-group">
                <label class="gw-form-label" for="reg-phone">Philippine Phone / Mobile</label>
                <input type="tel" name="phone" id="reg-phone" class="gw-form-input" placeholder="0908 782 7867" required />
              </div>
              <div class="gw-form-group">
                <label class="gw-form-label" for="reg-password">Create Secure Password</label>
                <div class="gw-password-wrapper">
                  <input type="password" name="password" id="reg-password" class="gw-form-input" placeholder="Minimum 6 characters" required minlength="6" />
                  <button type="button" class="gw-password-toggle" data-target="reg-password" aria-label="Toggle password visibility"><i class="fas fa-eye"></i></button>
                </div>
              </div>
              <div class="gw-form-group">
                <label class="gw-form-label" for="reg-confirm-password">Confirm Password</label>
                <div class="gw-password-wrapper">
                  <input type="password" name="confirm_password" id="reg-confirm-password" class="gw-form-input" placeholder="Repeat password" required minlength="6" />
                  <button type="button" class="gw-password-toggle" data-target="reg-confirm-password" aria-label="Toggle password visibility"><i class="fas fa-eye"></i></button>
                </div>
              </div>
              <div class="gw-form-group is-full" style="margin-top:10px;">
                <button type="submit" class="gw-btn-amber" style="width:100%;justify-content:center;padding:14px;font-size:0.9375rem;">
                  <span>Register Client Account &amp; Access Dashboard</span>
                  <i class="fas fa-check-circle"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- TAB: RESET ACCESS -->
      <div class="gw-portal-panel" id="gw-tab-recover">
        <div class="gw-portal-card" style="max-width:560px;margin:0 auto;">
          <div class="gw-portal-card-header">
            <h3 class="gw-portal-card-title"><i class="fas fa-key"></i> Reset Portal Password</h3>
          </div>
          <p style="color:var(--gw-text-muted);font-size:0.875rem;margin-top:0;line-height:1.6;">
            Enter your registered username or email address. We will dispatch a secure credential reset link directly to your inbox.
          </p>

          <div id="gw-reset-info" style="display:none;background:rgba(16,185,129,0.12);border:1px solid rgba(16,185,129,0.4);border-radius:8px;padding:12px;font-size:0.875rem;margin-bottom:18px;"></div>

          <form id="gw-portal-reset-form">
            <div style="display:flex;flex-direction:column;gap:18px;">
              <div class="gw-form-group">
                <label class="gw-form-label" for="reset-user-login">Registered Email or Username</label>
                <input type="text" name="user_login" id="reset-user-login" class="gw-form-input" placeholder="e.g. client@gmail.com" required />
              </div>
              <button type="submit" class="gw-btn-amber" style="width:100%;justify-content:center;padding:14px;">
                <span>Dispatch Recovery Link</span>
                <i class="fas fa-paper-plane"></i>
              </button>
            </div>
          </form>
        </div>
      </div>


    @elseif ($adminView)
      <!-- ============================================================== -->
      <!-- LOGGED IN VIEW: ADMINISTRATOR CONSOLE                          -->
      <!-- ============================================================== -->
      <div class="gw-portal-bento">
        <div class="gw-portal-metric">
          <span class="gw-portal-metric-label">[ 01 / CATALOG INVENTORY ]</span>
          <span class="gw-portal-metric-val" id="gw-metric-products">{{ count($adminProducts) }}</span>
          <span class="gw-portal-metric-sub">Aggregates &amp; Materials Active</span>
        </div>
        <div class="gw-portal-metric">
          <span class="gw-portal-metric-label">[ 02 / REQUISITION ORDERS ]</span>
          <span class="gw-portal-metric-val" id="gw-metric-orders">{{ count($adminOrders) }}</span>
          <span class="gw-portal-metric-sub">Haul Dispatches on Record</span>
        </div>
        <div class="gw-portal-metric">
          <span class="gw-portal-metric-label">[ 03 / SERVICE INQUIRIES ]</span>
          <span class="gw-portal-metric-val" id="gw-metric-inquiries">{{ count($adminInquiries) }}</span>
          <span class="gw-portal-metric-sub">Engineering Bids &amp; Scopes</span>
        </div>
      </div>

      <!-- Admin Navigation Tabs -->
      <div class="gw-portal-nav-bar">
        <button type="button" class="gw-portal-tab-btn is-active" data-tab="admin-inventory">
          <i class="fas fa-boxes"></i> [ 01 / MATERIAL &amp; INVENTORY CONTROL ]
        </button>
        <button type="button" class="gw-portal-tab-btn" data-tab="admin-orders">
          <i class="fas fa-truck-moving"></i> [ 02 / ORDER FULFILLMENT &amp; DISPATCH ]
        </button>
        <button type="button" class="gw-portal-tab-btn" data-tab="admin-quotes">
          <i class="fas fa-hard-hat"></i> [ 03 / SERVICE QUOTE MANAGEMENT ]
        </button>
      </div>

      <!-- TAB: MATERIAL & INVENTORY CONTROL -->
      <div class="gw-portal-panel is-active" id="gw-tab-admin-inventory">
        <div class="gw-portal-card">
          <div class="gw-portal-card-header">
            <div>
              <h3 class="gw-portal-card-title"><i class="fas fa-cubes"></i> Construction Materials Catalog</h3>
              <p style="color:var(--gw-text-muted);font-size:0.8125rem;margin:4px 0 0 0;">Update regular prices, sales pricing, and live inventory availability in real-time.</p>
            </div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
              <button type="button" class="gw-btn-sm gw-btn-sm-ghost gw-admin-undo-btn" data-undo-type="product" data-undo-tab="admin-inventory" @disabled(($undoCounts['product'] ?? 0) === 0)>
                <i class="fas fa-undo"></i> <span class="gw-undo-label">{{ ($undoCounts['product'] ?? 0) > 0 ? 'Undo ('.($undoCounts['product']).')' : 'Undo' }}</span>
              </button>
              <button type="button" class="gw-btn-sm gw-btn-sm-amber" id="gw-open-add-product-btn">
                <i class="fas fa-plus"></i> Add New Material
              </button>
            </div>
          </div>

          <div class="gw-table-responsive">
            <table class="gw-table">
              <thead>
                <tr>
                  <th>Product Spec &amp; ID</th>
                  <th>Regular Price (₱)</th>
                  <th>Sale Price (₱)</th>
                  <th>Stock Availability</th>
                  <th style="text-align:right;">Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($adminProducts as $prod)
                  @php
                    $pId = $prod['id'];
                    $pInStock = $prod['in_stock'];
                  @endphp
                  <tr data-product-id="{{ $pId }}">
                    <td>
                      <div style="font-weight:700;color:var(--gw-text);">{{ $prod['name'] }}</div>
                      <div style="font-family:var(--gw-font-mono);font-size:0.75rem;color:var(--gw-text-dim);">ID: #{{ $pId }} · SKU: {{ $prod['sku'] ?: 'N/A' }}</div>
                    </td>
                    <td style="max-width:140px;">
                      <input type="number" step="any" class="gw-form-input gw-product-regular-price" value="{{ $prod['regular_price'] }}" style="padding:6px 10px;font-family:var(--gw-font-mono);" />
                    </td>
                    <td style="max-width:140px;">
                      <input type="number" step="any" class="gw-form-input gw-product-sale-price" value="{{ $prod['sale_price'] ?? '' }}" placeholder="None" style="padding:6px 10px;font-family:var(--gw-font-mono);" />
                    </td>
                    <td>
                      <div style="display:flex;align-items:center;gap:12px;">
                        <label class="gw-switch" title="Toggle Stock Status">
                          <input type="checkbox" class="gw-stock-toggle" @checked($pInStock) />
                          <span class="gw-slider"></span>
                        </label>
                        <span class="gw-stock-label" style="font-family:var(--gw-font-mono);font-size:0.75rem;font-weight:700;color:{{ $pInStock ? '#34d399' : '#f87171' }};">
                          {{ $pInStock ? 'IN STOCK' : 'OUT OF STOCK' }}
                        </span>
                      </div>
                    </td>
                    <td style="text-align:right;white-space:nowrap;">
                      <div style="display:inline-flex;align-items:center;gap:8px;justify-content:flex-end;">
                        <button type="button" class="gw-btn-sm gw-btn-sm-amber gw-admin-save-product-btn" data-product-id="{{ $pId }}" title="Save changes">
                          <i class="fas fa-save"></i> Save
                        </button>
                        <button type="button" class="gw-btn-sm gw-btn-sm-danger gw-admin-delete-product-btn" data-product-id="{{ $pId }}" data-product-name="{{ $prod['name'] }}" title="Delete material">
                          <i class="fas fa-trash"></i> Delete
                        </button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" style="text-align:center;padding:32px;color:var(--gw-text-muted);">
                      No material products cataloged yet in WooCommerce.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- TAB: ORDER FULFILLMENT & DISPATCH -->
      <div class="gw-portal-panel" id="gw-tab-admin-orders">
        <div class="gw-portal-card">
          <div class="gw-portal-card-header">
            <div>
              <h3 class="gw-portal-card-title"><i class="fas fa-shipping-fast"></i> Material Requisition Hauls</h3>
              <p style="color:var(--gw-text-muted);font-size:0.8125rem;margin:4px 0 0 0;">Verify payments, coordinate truck dispatch, and update client haul statuses.</p>
            </div>
            <button type="button" class="gw-btn-sm gw-btn-sm-ghost gw-admin-undo-btn" data-undo-type="order" data-undo-tab="admin-orders" @disabled(($undoCounts['order'] ?? 0) === 0)>
              <i class="fas fa-undo"></i> <span class="gw-undo-label">{{ ($undoCounts['order'] ?? 0) > 0 ? 'Undo ('.($undoCounts['order']).')' : 'Undo' }}</span>
            </button>
          </div>

          <div class="gw-table-responsive">
            <table class="gw-table">
              <thead>
                <tr>
                  <th>Order # &amp; Date</th>
                  <th>Client &amp; Destination</th>
                  <th>Materials Breakdown</th>
                  <th>Total &amp; Payment</th>
                  <th>Fulfillment Status</th>
                  <th style="text-align:right;">Update</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($adminOrders as $ord)
                  @php $oStatus = $ord['status']; @endphp
                  <tr class="gw-order-admin-card" data-order-id="{{ $ord['id'] }}">
                    <td>
                      <div style="font-family:var(--gw-font-mono);font-weight:700;color:var(--gw-amber);">#{{ $ord['id'] }}</div>
                      <div style="font-size:0.75rem;color:var(--gw-text-dim);">{{ $ord['date'] }}</div>
                    </td>
                    <td>
                      <div style="font-weight:600;">{{ $ord['customer_name'] ?: 'Direct Customer' }}</div>
                      <div style="font-size:0.75rem;color:var(--gw-text-muted);"><i class="fas fa-phone-alt"></i> {{ $ord['customer_phone'] ?: 'No phone provided' }}</div>
                      <div style="font-size:0.75rem;color:var(--gw-text-dim);"><i class="fas fa-map-marker-alt"></i> {{ $ord['shipping_city'] ?: 'Dumangas / Iloilo' }}</div>
                    </td>
                    <td style="max-width:240px;font-size:0.8125rem;color:var(--gw-text-muted);">
                      {{ $ord['items_summary'] }}
                    </td>
                    <td>
                      <div style="font-weight:700;color:var(--gw-text);">{{ $ord['total_formatted'] }}</div>
                      <div style="font-size:0.75rem;color:var(--gw-text-dim);">{{ $ord['payment_method'] ?: 'COD / Cash' }}</div>
                    </td>
                    <td style="min-width:180px;">
                      <select class="gw-form-select gw-order-status-select" style="padding:6px 12px;font-size:0.8125rem;">
                        <option value="pending" @selected($oStatus === 'pending')>Pending Verification</option>
                        <option value="processing" @selected($oStatus === 'processing')>Processing &amp; Batching</option>
                        <option value="wc-delivery" @selected(in_array($oStatus, ['delivery', 'wc-delivery', 'on-hold'], true))>Out for Delivery</option>
                        <option value="completed" @selected($oStatus === 'completed')>Completed / Delivered</option>
                        <option value="cancelled" @selected($oStatus === 'cancelled')>Cancelled</option>
                      </select>
                    </td>
                    <td style="text-align:right;white-space:nowrap;">
                      <div style="display:inline-flex;align-items:center;gap:8px;justify-content:flex-end;">
                        <button type="button" class="gw-btn-sm gw-btn-sm-amber gw-admin-save-order-btn" data-order-id="{{ $ord['id'] }}" title="Save Status">
                          <i class="fas fa-check"></i> Save
                        </button>
                        <button type="button" class="gw-btn-sm gw-btn-sm-danger gw-admin-delete-order-btn" data-order-id="{{ $ord['id'] }}" title="Delete order">
                          <i class="fas fa-trash"></i> Delete
                        </button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" style="text-align:center;padding:32px;color:var(--gw-text-muted);">
                      No material orders placed yet.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- TAB: SERVICE QUOTE MANAGEMENT -->
      <div class="gw-portal-panel" id="gw-tab-admin-quotes">
        <div class="gw-portal-card">
          <div class="gw-portal-card-header">
            <div>
              <h3 class="gw-portal-card-title"><i class="fas fa-hard-hat"></i> Construction Service Inquiries</h3>
              <p style="color:var(--gw-text-muted);font-size:0.8125rem;margin:4px 0 0 0;">Inspect architectural quote requests across the 5 divisions and transmit engineer responses.</p>
            </div>
            <button type="button" class="gw-btn-sm gw-btn-sm-ghost gw-admin-undo-btn" data-undo-type="inquiry" data-undo-tab="admin-quotes" @disabled(($undoCounts['inquiry'] ?? 0) === 0)>
              <i class="fas fa-undo"></i> <span class="gw-undo-label">{{ ($undoCounts['inquiry'] ?? 0) > 0 ? 'Undo ('.($undoCounts['inquiry']).')' : 'Undo' }}</span>
            </button>
          </div>

          @if (! empty($adminInquiries))
            <div style="display:flex;flex-direction:column;gap:18px;">
              @foreach ($adminInquiries as $inq)
                <div class="gw-inquiry-card gw-inquiry-admin-card" data-inquiry-id="{{ $inq['id'] }}">
                  <div class="gw-inquiry-meta-bar">
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                      <span class="gw-inquiry-division"><i class="fas fa-layer-group"></i> {{ $inq['project_scope'] }}</span>
                      <span style="color:var(--gw-text-dim);">·</span>
                      <span style="font-family:var(--gw-font-mono);font-size:0.75rem;color:var(--gw-text-dim);">REF: #INQ-{{ $inq['id'] }} ({{ $inq['date'] }})</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
                      <select class="gw-form-select gw-inquiry-status-select" style="padding:6px 12px;font-size:0.8125rem;min-width:175px;">
                        <option value="Pending Review" @selected($inq['status'] === 'Pending Review')>Pending Review</option>
                        <option value="In Estimation" @selected($inq['status'] === 'In Estimation')>In Estimation</option>
                        <option value="Approved / Scheduled" @selected($inq['status'] === 'Approved / Scheduled')>Approved / Scheduled</option>
                        <option value="Completed" @selected($inq['status'] === 'Completed')>Completed</option>
                      </select>
                      <button type="button" class="gw-btn-sm gw-btn-sm-amber gw-admin-save-inquiry-btn" data-inquiry-id="{{ $inq['id'] }}">
                        <i class="fas fa-save"></i> Save Feedback
                      </button>
                      <button type="button" class="gw-btn-sm gw-btn-sm-danger gw-admin-delete-inquiry-btn" data-inquiry-id="{{ $inq['id'] }}" title="Delete inquiry">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </div>
                  </div>

                  <div style="display:flex;gap:16px;flex-wrap:wrap;font-size:0.875rem;color:var(--gw-text);margin-bottom:8px;">
                    <div><strong>Client:</strong> {{ $inq['client_name'] }}</div>
                    <div><strong>Phone:</strong> <a href="tel:{{ $inq['client_phone'] }}" style="color:var(--gw-amber);text-decoration:none;">{{ $inq['client_phone'] }}</a></div>
                    <div><strong>Email:</strong> <a href="mailto:{{ $inq['client_email'] }}" style="color:var(--gw-amber);text-decoration:none;">{{ $inq['client_email'] }}</a></div>
                  </div>

                  <div class="gw-inquiry-notes">
                    <strong>Project Scope / BOQ Location:</strong><br />
                    {!! nl2br(e($inq['project_notes'])) !!}
                  </div>

                  <div class="gw-form-group" style="margin-top:12px;">
                    <label class="gw-form-label">
                      <span><i class="fas fa-comment-dots" style="color:var(--gw-amber);"></i> Engineer Response &amp; Quotation Notes (Visible to Client)</span>
                    </label>
                    <textarea class="gw-form-textarea gw-inquiry-admin-notes" rows="2" placeholder="e.g. Estimated BOQ: ₱450,000. Site ocular inspection scheduled for Thursday 9:00 AM with Project Engineer.">{{ $inq['admin_notes'] }}</textarea>
                  </div>
                </div>
              @endforeach
            </div>
          @else
            <div style="text-align:center;padding:48px;color:var(--gw-text-muted);">
              No construction service quote requests submitted yet.
            </div>
          @endif
        </div>
      </div>


    @else
      <!-- ============================================================== -->
      <!-- LOGGED IN VIEW: CLIENT PORTAL (CUSTOMER)                       -->
      <!-- ============================================================== -->
      <div class="gw-portal-bento">
        <div class="gw-portal-metric">
          <span class="gw-portal-metric-label">[ 01 / MATERIAL REQUISITIONS ]</span>
          <span class="gw-portal-metric-val">{{ count($userOrders) }}</span>
          <span class="gw-portal-metric-sub">Orders Placed with F+ Supply</span>
        </div>
        <div class="gw-portal-metric">
          <span class="gw-portal-metric-label">[ 02 / SERVICE INQUIRIES ]</span>
          <span class="gw-portal-metric-val">{{ count($userInquiries) }}</span>
          <span class="gw-portal-metric-sub">Active Engineering Division Quotes</span>
        </div>
        <div class="gw-portal-metric">
          <span class="gw-portal-metric-label">[ 03 / DEFAULT DELIVERY HUB ]</span>
          <span class="gw-portal-metric-val" style="font-size:1.35rem;font-weight:700;">{{ $billingCity }}</span>
          <span class="gw-portal-metric-sub">Province of Iloilo</span>
        </div>
      </div>

      <!-- Client Navigation Tabs -->
      <div class="gw-portal-nav-bar">
        <button type="button" class="gw-portal-tab-btn is-active" data-tab="client-orders">
          <i class="fas fa-truck-loading"></i> [ 01 / MATERIAL SHOP &amp; DISPATCH TRACKING ]
        </button>
        <button type="button" class="gw-portal-tab-btn" data-tab="client-inquiries">
          <i class="fas fa-drafting-compass"></i> [ 02 / CONSTRUCTION SERVICE INQUIRIES ]
        </button>
        <button type="button" class="gw-portal-tab-btn" data-tab="client-profile">
          <i class="fas fa-map-marked-alt"></i> [ 03 / SAVED DELIVERY COORDINATES ]
        </button>
      </div>

      <!-- TAB: MATERIAL SHOP & ORDERS -->
      <div class="gw-portal-panel is-active" id="gw-tab-client-orders">
        <div class="gw-portal-card">
          <div class="gw-portal-card-header">
            <div>
              <h3 class="gw-portal-card-title"><i class="fas fa-receipt"></i> Material Requisitions &amp; Delivery Hauls</h3>
              <p style="color:var(--gw-text-muted);font-size:0.8125rem;margin:4px 0 0 0;">Inspect ASTM Portland cement, washed river sand, and crushed gravel orders.</p>
            </div>
            <div style="display:flex;gap:10px;">
              <a href="{{ $shopUrl }}" class="gw-btn-sm gw-btn-sm-amber">
                <i class="fas fa-cart-plus"></i> Requisition More Materials
              </a>
            </div>
          </div>

          @if (! empty($userOrders))
            <div class="gw-table-responsive">
              <table class="gw-table">
                <thead>
                  <tr>
                    <th>Requisition #</th>
                    <th>Date</th>
                    <th>Materials / Aggregates</th>
                    <th>Total (₱)</th>
                    <th>Delivery Status</th>
                    <th style="text-align:right;">Official Receipt</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($userOrders as $ord)
                    @php
                      $badgeClass = $ord['badge_class'];
                      $receiptPayload = [
                          'id' => $ord['id'],
                          'date' => $ord['date'],
                          'status' => $ord['status_label'],
                          'total' => $ord['total_formatted'],
                          'customer_name' => $ord['customer_name'] ?: $user->name,
                          'customer_email' => $ord['customer_email'] ?: $user->email,
                          'customer_phone' => $ord['customer_phone'] ?: $billingPhone,
                          'shipping_address' => $ord['shipping_address'] ?: 'Dumangas / Iloilo Jobsite',
                          'payment_method' => $ord['payment_method'] ?: 'Direct Contractor Terms',
                          'items' => $ord['items'],
                      ];
                    @endphp
                    <tr>
                      <td>
                        <span style="font-family:var(--gw-font-mono);font-weight:700;color:var(--gw-amber);">#{{ $ord['id'] }}</span>
                      </td>
                      <td style="font-size:0.8125rem;color:var(--gw-text-dim);">{{ $ord['date'] }}</td>
                      <td style="font-size:0.8125rem;max-width:280px;">{{ $ord['items_summary'] }}</td>
                      <td style="font-weight:700;">{{ $ord['total_formatted'] }}</td>
                      <td>
                        <span class="gw-status-badge {{ $badgeClass }}">
                          <i class="{{ $badgeClass === 'is-delivery' ? 'fas fa-truck' : ($badgeClass === 'is-completed' ? 'fas fa-check' : 'fas fa-clock') }}"></i>
                          {{ $ord['status_label'] }}
                        </span>
                      </td>
                      <td style="text-align:right;">
                        <button type="button" class="gw-btn-sm gw-btn-sm-ghost gw-view-receipt-btn" data-receipt='@json($receiptPayload)'>
                          <i class="fas fa-file-invoice"></i> Printable Receipt
                        </button>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <div style="text-align:center;padding:48px 24px;background:#0d0f14;border-radius:var(--gw-radius-md);">
              <i class="fas fa-cubes" style="font-size:2.5rem;color:var(--gw-amber);margin-bottom:14px;opacity:0.8;"></i>
              <h4 style="font-family:var(--gw-font-display);font-size:1.25rem;color:var(--gw-text);margin:0 0 8px 0;">No Material Requisitions Placed Yet</h4>
              <p style="color:var(--gw-text-muted);font-size:0.875rem;max-width:440px;margin:0 auto 20px auto;">
                Order ASTM-grade Portland cement, washed river sand, or 3/4 crushed gravel for prompt Dumangas &amp; Iloilo delivery.
              </p>
              <a href="{{ $shopUrl }}" class="gw-btn-amber" style="display:inline-flex;">
                <span>Open Material Catalog</span>
                <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          @endif
        </div>
      </div>

      <!-- TAB: CONSTRUCTION SERVICE INQUIRIES -->
      <div class="gw-portal-panel" id="gw-tab-client-inquiries">
        <div class="gw-portal-card">
          <div class="gw-portal-card-header">
            <div>
              <h3 class="gw-portal-card-title"><i class="fas fa-hard-hat"></i> Specialized Construction Service Quotes</h3>
              <p style="color:var(--gw-text-muted);font-size:0.8125rem;margin:4px 0 0 0;">
                Tracking scopes across Residential Construction, Commercial Building, Renovation &amp; Remodeling, Architectural &amp; Civil Works, and Project Management.
              </p>
            </div>
            <a href="{{ $homeUrl }}#dispatch" class="gw-btn-sm gw-btn-sm-amber">
              <i class="fas fa-paper-plane"></i> Request New Quote
            </a>
          </div>

          @if (! empty($userInquiries))
            <div style="display:flex;flex-direction:column;gap:18px;">
              @foreach ($userInquiries as $inq)
                @php
                  $statusClass = match ($inq['status']) {
                      'In Estimation' => 'is-processing',
                      'Approved / Scheduled', 'Completed' => 'is-completed',
                      default => 'is-pending',
                  };
                @endphp
                <div class="gw-inquiry-card">
                  <div class="gw-inquiry-meta-bar">
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                      <span class="gw-inquiry-division"><i class="fas fa-hard-hat"></i> {{ $inq['project_scope'] }}</span>
                      <span style="color:var(--gw-text-dim);">·</span>
                      <span style="font-family:var(--gw-font-mono);font-size:0.75rem;color:var(--gw-text-dim);">DOSSIER: #INQ-{{ $inq['id'] }} ({{ $inq['date'] }})</span>
                    </div>
                    <div>
                      <span class="gw-status-badge {{ $statusClass }}">
                        {{ $inq['status'] }}
                      </span>
                    </div>
                  </div>

                  <div class="gw-inquiry-notes">
                    <div style="font-size:0.75rem;font-family:var(--gw-font-mono);color:var(--gw-text-dim);margin-bottom:4px;text-transform:uppercase;">Transmitted Project Scope:</div>
                    {!! nl2br(e($inq['project_notes'])) !!}
                  </div>

                  @if (! empty($inq['admin_notes']))
                    <div class="gw-inquiry-admin-reply">
                      <div class="gw-inquiry-admin-reply-title">
                        <i class="fas fa-comment-dots"></i> Lead Engineer Review &amp; Quotation:
                      </div>
                      <div style="color:var(--gw-text);font-size:0.875rem;line-height:1.6;">
                        {!! nl2br(e($inq['admin_notes'])) !!}
                      </div>
                    </div>
                  @else
                    <div style="font-size:0.8125rem;color:var(--gw-text-dim);margin-top:10px;display:flex;align-items:center;gap:8px;">
                      <i class="fas fa-clock" style="color:var(--gw-amber);"></i> Under technical review by F+ Construction engineering staff.
                    </div>
                  @endif
                </div>
              @endforeach
            </div>
          @else
            <div style="text-align:center;padding:48px 24px;background:#0d0f14;border-radius:var(--gw-radius-md);">
              <i class="fas fa-hard-hat" style="font-size:2.5rem;color:var(--gw-amber);margin-bottom:14px;opacity:0.8;"></i>
              <h4 style="font-family:var(--gw-font-display);font-size:1.25rem;color:var(--gw-text);margin:0 0 8px 0;">No Service Quotes Submitted</h4>
              <p style="color:var(--gw-text-muted);font-size:0.875rem;max-width:440px;margin:0 auto 20px auto;">
                Submit a project scope for Residential, Commercial, Renovation, Architectural/Civil works, or Project Management.
              </p>
              <a href="{{ $homeUrl }}#dispatch" class="gw-btn-amber" style="display:inline-flex;">
                <span>Request Project Scope</span>
                <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          @endif
        </div>
      </div>

      <!-- TAB: SAVED DELIVERY COORDINATES & PROFILE -->
      <div class="gw-portal-panel" id="gw-tab-client-profile">
        <div class="gw-portal-card" style="max-width:760px;margin:0 auto;">
          <div class="gw-portal-card-header">
            <div>
              <h3 class="gw-portal-card-title"><i class="fas fa-map-marked-alt"></i> Delivery Coordinates &amp; Client Profile</h3>
              <p style="color:var(--gw-text-muted);font-size:0.8125rem;margin:4px 0 0 0;">These coordinates are automatically pre-filled on every aggregate and material checkout.</p>
            </div>
          </div>

          <form id="gw-portal-profile-form">
            <div class="gw-form-grid">
              <div class="gw-form-group">
                <label class="gw-form-label" for="prof-first-name">First Name</label>
                <input type="text" name="first_name" id="prof-first-name" class="gw-form-input" value="{{ $firstName }}" required />
              </div>
              <div class="gw-form-group">
                <label class="gw-form-label" for="prof-last-name">Last Name</label>
                <input type="text" name="last_name" id="prof-last-name" class="gw-form-input" value="{{ $lastName }}" required />
              </div>
              <div class="gw-form-group">
                <label class="gw-form-label" for="prof-phone">Direct Phone / Haul Contact</label>
                <input type="tel" name="phone" id="prof-phone" class="gw-form-input" value="{{ $billingPhone }}" placeholder="0908 782 7867" required />
              </div>
              <div class="gw-form-group">
                <label class="gw-form-label" for="prof-address-1">Delivery Street Address / Jobsite Lot</label>
                <input type="text" name="address_1" id="prof-address-1" class="gw-form-input" value="{{ $billingAddress1 }}" placeholder="e.g. Lot 4 Block 2, Coastal Highway" required />
              </div>
              <div class="gw-form-group">
                <label class="gw-form-label" for="prof-city">Barangay / Municipality / City</label>
                <input type="text" name="city" id="prof-city" class="gw-form-input" value="{{ $billingCity }}" required />
              </div>
              <div class="gw-form-group">
                <label class="gw-form-label" for="prof-state">Province</label>
                <input type="text" name="state" id="prof-state" class="gw-form-input" value="{{ $billingState }}" required />
              </div>
              <div class="gw-form-group">
                <label class="gw-form-label" for="prof-postcode">Postal Code</label>
                <input type="text" name="postcode" id="prof-postcode" class="gw-form-input" value="{{ $billingPostcode }}" required />
              </div>
              <div class="gw-form-group is-full" style="margin-top:14px;">
                <button type="submit" class="gw-btn-amber" style="justify-content:center;padding:14px;">
                  <span>Save Delivery Coordinates &amp; Contact Info</span>
                  <i class="fas fa-save"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    @endif

  </div>
</main>

<!-- MODAL: PRINTABLE REQUISITION RECEIPT -->
<div class="gw-modal-backdrop" id="gw-receipt-modal" aria-hidden="true" role="dialog">
  <div class="gw-modal-dialog">
    <button type="button" class="gw-modal-close" aria-label="Close modal"><i class="fas fa-times"></i></button>
    <div id="gw-receipt-modal-content"></div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:20px;border-top:1px solid var(--gw-border);padding-top:16px;">
      <span style="font-family:var(--gw-font-mono);font-size:0.75rem;color:var(--gw-text-dim);">F+ ARCHITECTURAL OFFICIAL RECORD</span>
      <div style="display:flex;gap:10px;">
        <button type="button" class="gw-btn-sm gw-btn-sm-ghost gw-modal-close">Close</button>
        <button type="button" class="gw-btn-sm gw-btn-sm-amber" id="gw-print-receipt-btn"><i class="fas fa-print"></i> Print / PDF Receipt</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: ADMIN ADD NEW MATERIAL PRODUCT -->
@if ($isAdmin)
<div class="gw-modal-backdrop" id="gw-add-product-modal" aria-hidden="true" role="dialog">
  <div class="gw-modal-dialog">
    <button type="button" class="gw-modal-close" aria-label="Close modal"><i class="fas fa-times"></i></button>
    <div class="gw-portal-card-header" style="border-bottom:none;padding-bottom:0;margin-bottom:16px;">
      <h3 class="gw-portal-card-title"><i class="fas fa-cube"></i> Add Construction Material</h3>
    </div>
    <form id="gw-add-product-form">
      <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="gw-form-group">
          <label class="gw-form-label" for="add-prod-title">Material Name &amp; Spec</label>
          <input type="text" name="title" id="add-prod-title" class="gw-form-input" placeholder="e.g. Deformed Steel Bar 16mm x 6m Grade 40" required />
        </div>
        <div class="gw-form-grid">
          <div class="gw-form-group">
            <label class="gw-form-label" for="add-prod-price">Regular Price (₱)</label>
            <input type="number" step="any" name="price" id="add-prod-price" class="gw-form-input" placeholder="480.00" required />
          </div>
          <div class="gw-form-group">
            <label class="gw-form-label" for="add-prod-stock">Initial Stock Status</label>
            <select name="stock_status" id="add-prod-stock" class="gw-form-select">
              <option value="instock">In Stock</option>
              <option value="outofstock">Out of Stock</option>
            </select>
          </div>
        </div>
        <div class="gw-form-group">
          <label class="gw-form-label" for="add-prod-desc">Technical Specification &amp; Application</label>
          <textarea name="description" id="add-prod-desc" class="gw-form-textarea" rows="3" placeholder="PNS 49 compliant steel reinforcement for structural columns, beams, and foundations."></textarea>
        </div>
        <button type="submit" class="gw-btn-amber" style="justify-content:center;padding:14px;margin-top:8px;">
          <span>Publish Material to Storefront</span>
          <i class="fas fa-check"></i>
        </button>
      </div>
    </form>
  </div>
</div>
@endif
</x-public-layout>
