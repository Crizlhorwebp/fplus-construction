@php
    $homeUrl = route('home');
    $shopUrl = route('shop.index');
    $servicesUrl = route('services.index');
    $cartUrl = route('cart.index');
    $accountUrl = route('portal');
    $logoUrl = asset('uploads/2026/08/f.png');
    $cartCount = \App\Support\FplusCatalog::cartCount();

    $currentUser = auth()->user();
    $isLoggedIn = $currentUser !== null;
    $isAdmin = $isLoggedIn && $currentUser->isAdmin();

    if ($isLoggedIn) {
        if ($isAdmin) {
            $portalLabel = 'Admin Console';
            $portalIcon = 'fas fa-shield-alt';
        } else {
            $firstName = explode(' ', trim($currentUser->name))[0] ?: $currentUser->name;
            $portalLabel = $firstName;
            $portalIcon = 'fas fa-user-check';
        }
    } else {
        $portalLabel = 'Client Portal';
        $portalIcon = 'fas fa-user-circle';
    }
@endphp

<header>
<div class="gw-header-wrap" id="gw-site-header">
  <div class="gw-container gw-header-inner">
    <a href="{{ $homeUrl }}" class="gw-brand" aria-label="F+ Construction Homepage">
      <img src="{{ $logoUrl }}" alt="F+ Construction Official Emblem Logo" class="gw-brand-logo" width="44" height="44" />
      <div class="gw-brand-text">
        <span class="gw-brand-name">F<span>+</span> CONSTRUCTION</span>
        <span class="gw-brand-tag">DESIGN · BUILD · SUPPLY</span>
      </div>
    </a>

    <nav class="gw-nav-dock" aria-label="Primary Navigation">
      <a href="{{ $homeUrl }}" class="gw-nav-link gf-nav-secondary">Home</a>
      <a href="{{ $homeUrl }}#construction-services" class="gw-nav-link gf-nav-secondary">Construction Services</a>
      <a href="{{ $homeUrl }}#supply-catalog" class="gw-nav-link gf-nav-secondary">Material Shop</a>
      <a href="{{ $homeUrl }}#estimator" class="gw-nav-link gf-nav-estimator">Estimator</a>
      <a href="{{ $homeUrl }}#portfolio" class="gw-nav-link gf-nav-projects">Projects</a>
      <a href="{{ $shopUrl }}" class="gw-nav-link gf-nav-materials">Materials</a>
      <a href="{{ $servicesUrl }}" class="gw-nav-link">Services</a>
    </nav>

    <div class="gw-header-actions">
      <a href="{{ $cartUrl }}" class="gw-cart-pill" title="View Material Requisition Cart">
        <i class="fas fa-shopping-bag" aria-hidden="true"></i>
        <span>Cart</span>
        <span class="gw-cart-count" id="gw-cart-badge">{{ $cartCount }}</span>
      </a>

      <a href="{{ $accountUrl }}" class="gw-account-pill {{ $isLoggedIn ? 'is-logged-in' : '' }} {{ $isAdmin ? 'is-admin' : '' }}" title="{{ $isLoggedIn ? 'Enter Operations & Client Portal' : 'Login / Register to Client Hub' }}">
        <i class="{{ $portalIcon }}" aria-hidden="true"></i>
        <span>{{ $portalLabel }}</span>
      </a>

      <a href="{{ $homeUrl }}#dispatch" class="gw-btn-amber gw-header-cta-desktop">
        <span>Start a Project</span>
        <i class="fas fa-arrow-right" aria-hidden="true"></i>
      </a>

      <button type="button" class="gw-mobile-toggle" id="gw-mobile-menu-btn" aria-label="Toggle Mobile Navigation" aria-expanded="false" aria-controls="gw-mobile-drawer">
        <i class="fas fa-bars" aria-hidden="true"></i>
      </button>
    </div>
  </div>

  <div class="gw-mobile-drawer" id="gw-mobile-drawer" aria-label="Mobile Navigation">
    <div class="gw-mobile-nav-list">
      <a href="{{ $homeUrl }}"><span>Home</span><i class="fas fa-chevron-right"></i></a>
      <a href="{{ $homeUrl }}#construction-services"><span>Construction Services</span><i class="fas fa-chevron-right"></i></a>
      <a href="{{ $homeUrl }}#supply-catalog"><span>Materials &amp; Supply</span><i class="fas fa-chevron-right"></i></a>
      <a href="{{ $homeUrl }}#estimator"><span>Project Estimator</span><i class="fas fa-chevron-right"></i></a>
      <a href="{{ $homeUrl }}#portfolio"><span>Project Tracker</span><i class="fas fa-chevron-right"></i></a>
      <a href="{{ $shopUrl }}"><span>Material Store</span><i class="fas fa-store"></i></a>
      <a href="{{ $servicesUrl }}"><span>All Services</span><i class="fas fa-chevron-right"></i></a>
      <a href="{{ $cartUrl }}"><span>Cart ({{ $cartCount }})</span><i class="fas fa-shopping-bag"></i></a>
      <a href="{{ $accountUrl }}" style="background: rgba(245, 158, 11, 0.08); border-color: rgba(245, 158, 11, 0.3);">
        <span>{{ $isLoggedIn ? ($isAdmin ? 'Admin Console' : 'My Account') : 'Client Portal' }}</span>
        <i class="{{ $portalIcon }}" style="color: var(--gw-amber);"></i>
      </a>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:14px;">
      <a href="tel:+639087827867" class="gw-btn-ghost" data-copy="0908 782 7867" style="flex:1;text-align:center;">
        <i class="fas fa-phone-alt"></i> 0908 782 7867
      </a>
      <a href="{{ $homeUrl }}#dispatch" class="gw-btn-amber" style="flex:1;text-align:center;">
        Request Quote
      </a>
    </div>
  </div>
</div>
</header>
