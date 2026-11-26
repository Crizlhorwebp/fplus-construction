@php
    $homeUrl = route('home');
    $shopUrl = route('shop.index');
    $checkoutUrl = route('checkout.index');
    $cementUrl = route('products.show', 'portland-cement-type-1-40kg-bag');
    $sandUrl = route('products.show', 'washed-river-sand-per-ton-yard');
    $gravelUrl = route('products.show', 'crushed-gravel-3-4-per-ton-yard');
    $steelUrl = route('products.show', 'deformed-steel-bar-16mm-x-6m-grade-40');

    $imgCement = asset('uploads/2026/08/785200385_1581042726990281_5256494918180385780_n.jpg');
    $imgSand = asset('uploads/2026/08/789561707_2990555297952245_4550339633702886744_n.jpg');
    $imgGravel = asset('uploads/2026/08/gravel.webp');
    $imgSteel = asset('uploads/2026/08/deformed-steelbar-16mm-x-6m-grade-40.png');
@endphp

<!-- DEDICATED MATERIAL SHOP & SUPPLY STOREFRONT SECTION -->
<section id="supply-catalog" class="gw-section gw-section-alt" aria-label="Construction Supply and Material Yard Storefront">
  <div id="shop-services" style="position:relative;top:-90px;visibility:hidden;"></div>
  <div id="shop" style="position:relative;top:-90px;visibility:hidden;"></div>
  <div class="gw-container">
    <div class="gw-chapter-bar">
      <div>
        <div class="gw-chapter-meta">
          <span>[ 02 / MATERIAL SHOP &amp; AGGREGATES ]</span>
          <span>·</span>
          <span>DIRECT ILOILO YARD DISPATCH · LIVE STOREFRONT</span>
        </div>
        <h2 class="gw-chapter-title">Construction Supply &amp; Aggregates.</h2>
      </div>
      <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
        <p class="gw-chapter-desc">
          ASTM-certified hydraulic cement, washed river sand, crushed gravel, and structural rebar available for retail ordering and wholesale dump truck hauling.
        </p>
        <a href="{{ $shopUrl }}" class="gw-btn-ghost">
          <i class="fas fa-store" aria-hidden="true"></i>
          <span>Open Full Storefront</span>
        </a>
      </div>
    </div>

    <!-- Shop Material Filter Bar -->
    <div class="gw-filter-bar">
      <div class="gw-filter-pills" role="tablist" aria-label="Filter Construction Supplies">
        <button type="button" class="gw-filter-btn is-active" data-filter="all">All Supplies (4)</button>
        <button type="button" class="gw-filter-btn" data-filter="cement">Portland Cement</button>
        <button type="button" class="gw-filter-btn" data-filter="sand">Washed River Sand</button>
        <button type="button" class="gw-filter-btn" data-filter="gravel">Crushed Gravel 3/4&quot;</button>
        <button type="button" class="gw-filter-btn" data-filter="steel">Steel Rebar</button>
      </div>
      <div style="font-family:var(--gw-font-mono);font-size:12px;color:var(--gw-text-muted);">
        <i class="fas fa-truck-fast" style="color:var(--gw-amber);margin-right:6px;"></i>
        Same-Day Dump Truck &amp; Pallet Dispatch Across Iloilo
      </div>
    </div>

    <!-- Shop Product Grid (4 Column Layout) -->
    <div class="gw-product-grid" id="gw-supply-grid">
      <!-- Product ID 56: Portland Cement -->
      <article class="gw-product-card" data-category="cement">
        <a href="{{ $cementUrl }}" class="gw-product-thumb">
          <span class="gw-stock-pill"><span class="gw-pulse-dot"></span> IN STOCK</span>
          <img src="{{ $imgCement }}" alt="Portland Cement Type 1 40kg Bag" loading="lazy" />
        </a>
        <div class="gw-product-content">
          <div>
            <div class="gw-product-cat">CEMENT &amp; BINDERS · ID #56</div>
            <h3 class="gw-product-title">
              <a href="{{ $cementUrl }}">Portland Cement (Type 1) – 40kg Bag</a>
            </h3>
            <p class="gw-product-desc">
              ASTM C150 compliant high-strength Type 1 hydraulic cement for structural slabs, columns, beams, plastering, and masonry works.
            </p>
          </div>
          <div class="gw-product-buybar">
            <div class="gw-price-box">
              <span class="gw-price-current">₱250.00</span>
              <span class="gw-price-old" style="visibility:hidden;">₱250.00</span>
            </div>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
              <a href="{{ $homeUrl }}?add-to-cart=56" class="gw-add-cart-btn button product_type_simple add_to_cart_button ajax_add_to_cart" data-product-id="56" data-product_id="56" data-quantity="1" data-product-name="Portland Cement (40kg Bag)" title="Add 1 Bag to Requisition Cart">
                <i class="fas fa-plus" aria-hidden="true"></i>
                <span>Add to Cart</span>
              </a>
              <a href="{{ $checkoutUrl }}?add-to-cart=56" class="gw-buy-now-btn" data-product-id="56" title="Purchase Portland Cement directly &amp; proceed to checkout">
                <i class="fas fa-bolt" aria-hidden="true"></i>
                <span>Buy Now</span>
              </a>
            </div>
          </div>
        </div>
      </article>

      <!-- Product ID 61: Washed River Sand -->
      <article class="gw-product-card" data-category="sand">
        <a href="{{ $sandUrl }}" class="gw-product-thumb">
          <span class="gw-stock-pill"><span class="gw-pulse-dot"></span> IN STOCK</span>
          <span class="gw-sale-pill">SAVE ₱100</span>
          <img src="{{ $imgSand }}" alt="Washed River Sand Per Ton or Cubic Yard" loading="lazy" />
        </a>
        <div class="gw-product-content">
          <div>
            <div class="gw-product-cat">FINE AGGREGATES · ID #61</div>
            <h3 class="gw-product-title">
              <a href="{{ $sandUrl }}">Washed River Sand (Per Ton / Yard)</a>
            </h3>
            <p class="gw-product-desc">
              Double-screened, low-silt washed river sand ideal for high-strength concrete batching, mortar joints, and smooth architectural plastering.
            </p>
          </div>
          <div class="gw-product-buybar">
            <div class="gw-price-box">
              <span class="gw-price-current">₱1,100.00</span>
              <span class="gw-price-old">₱1,200.00</span>
            </div>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
              <a href="{{ $homeUrl }}?add-to-cart=61" class="gw-add-cart-btn button product_type_simple add_to_cart_button ajax_add_to_cart" data-product-id="61" data-product_id="61" data-quantity="1" data-product-name="Washed River Sand (Per Ton)" title="Add 1 Ton to Requisition Cart">
                <i class="fas fa-plus" aria-hidden="true"></i>
                <span>Add to Cart</span>
              </a>
              <a href="{{ $checkoutUrl }}?add-to-cart=61" class="gw-buy-now-btn" data-product-id="61" title="Purchase River Sand directly &amp; proceed to checkout">
                <i class="fas fa-bolt" aria-hidden="true"></i>
                <span>Buy Now</span>
              </a>
            </div>
          </div>
        </div>
      </article>

      <!-- Product ID 65: Crushed Gravel 3/4" -->
      <article class="gw-product-card" data-category="gravel">
        <a href="{{ $gravelUrl }}" class="gw-product-thumb">
          <span class="gw-stock-pill"><span class="gw-pulse-dot"></span> IN STOCK</span>
          <span class="gw-sale-pill">SAVE ₱80</span>
          <img src="{{ $imgGravel }}" alt="Crushed Gravel 3/4 Inch Coarse Aggregate" loading="lazy" />
        </a>
        <div class="gw-product-content">
          <div>
            <div class="gw-product-cat">COARSE AGGREGATES · ID #65</div>
            <h3 class="gw-product-title">
              <a href="{{ $gravelUrl }}">Crushed Gravel 3/4&quot; (Per Ton / Yard)</a>
            </h3>
            <p class="gw-product-desc">
              Angular quarry-crushed 3/4&quot; structural aggregate engineered for maximum mechanical interlock in heavy foundations, footings, and roadways.
            </p>
          </div>
          <div class="gw-product-buybar">
            <div class="gw-price-box">
              <span class="gw-price-current">₱1,320.00</span>
              <span class="gw-price-old">₱1,400.00</span>
            </div>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
              <a href="{{ $homeUrl }}?add-to-cart=65" class="gw-add-cart-btn button product_type_simple add_to_cart_button ajax_add_to_cart" data-product-id="65" data-product_id="65" data-quantity="1" data-product-name="Crushed Gravel 3/4 (Per Ton)" title="Add 1 Ton to Requisition Cart">
                <i class="fas fa-plus" aria-hidden="true"></i>
                <span>Add to Cart</span>
              </a>
              <a href="{{ $checkoutUrl }}?add-to-cart=65" class="gw-buy-now-btn" data-product-id="65" title="Purchase Crushed Gravel directly &amp; proceed to checkout">
                <i class="fas fa-bolt" aria-hidden="true"></i>
                <span>Buy Now</span>
              </a>
            </div>
          </div>
        </div>
      </article>

      <!-- Product ID 112: Deformed Steel Bar 16mm x 6m Grade 40 -->
      <article class="gw-product-card" data-category="steel">
        <a href="{{ $steelUrl }}" class="gw-product-thumb" aria-label="Deformed Steelbar 16mm x 6m Grade 40">
          <span class="gw-stock-pill"><span class="gw-pulse-dot"></span> IN STOCK</span>
          <img src="{{ $imgSteel }}" alt="Deformed Steelbar 16mm x 6m Grade 40" loading="lazy" style="aspect-ratio:4/3;object-fit:contain;padding:14px;background:#0d0f14;" />
        </a>
        <div class="gw-product-content">
          <div>
            <div class="gw-product-cat">STRUCTURAL STEEL · ID #112</div>
            <h3 class="gw-product-title">
              <a href="{{ $steelUrl }}">Deformed Steel Bar 16mm x 6m (Grade 40)</a>
            </h3>
            <p class="gw-product-desc">
              PNS 49 certified high-tensile hot-rolled ribbed rebar engineered for reinforced concrete columns, tie beams, and seismic foundations.
            </p>
          </div>
          <div class="gw-product-buybar">
            <div class="gw-price-box">
              <span class="gw-price-current">₱485.00</span>
              <span class="gw-price-old" style="visibility:hidden;">₱485.00</span>
            </div>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
              <a href="{{ $homeUrl }}?add-to-cart=112" class="gw-add-cart-btn button product_type_simple add_to_cart_button ajax_add_to_cart" data-product-id="112" data-product_id="112" data-quantity="1" data-product-name="Deformed Steel Bar 16mm" title="Add 1 Bar to Requisition Cart">
                <i class="fas fa-plus" aria-hidden="true"></i>
                <span>Add to Cart</span>
              </a>
              <a href="{{ $checkoutUrl }}?add-to-cart=112" class="gw-buy-now-btn" data-product-id="112" title="Purchase Steel Bar directly &amp; proceed to checkout">
                <i class="fas fa-bolt" aria-hidden="true"></i>
                <span>Buy Now</span>
              </a>
            </div>
          </div>
        </div>
      </article>
    </div>

    <!-- Material Shop Logistics Features -->
    <div class="gw-yard-banner" style="margin-top:36px;">
      <div class="gw-yard-feature">
        <i class="fas fa-truck-moving" style="color:var(--gw-amber);font-size:20px;"></i>
        <div>
          <strong style="color:#ffffff;display:block;font-size:14px;margin-bottom:3px;">Same-Day Dump Truck Hauling</strong>
          <span style="color:var(--gw-text-muted);font-size:13px;">Direct site delivery to Dumangas, Barotac Nuevo, Pototan, and Iloilo City.</span>
        </div>
      </div>
      <div class="gw-yard-feature">
        <i class="fas fa-certificate" style="color:var(--gw-amber);font-size:20px;"></i>
        <div>
          <strong style="color:#ffffff;display:block;font-size:14px;margin-bottom:3px;">ASTM &amp; DPWH Sieve Certified</strong>
          <span style="color:var(--gw-text-muted);font-size:13px;">Clean, silt-tested aggregates delivering maximum concrete compressive strength.</span>
        </div>
      </div>
      <div class="gw-yard-feature">
        <i class="fas fa-boxes-stacked" style="color:var(--gw-amber);font-size:20px;"></i>
        <div>
          <strong style="color:#ffffff;display:block;font-size:14px;margin-bottom:3px;">Wholesale Contractor Volume</strong>
          <span style="color:var(--gw-text-muted);font-size:13px;">Substantial discounts for commercial contractors, developers, and bulk buyers.</span>
        </div>
      </div>
    </div>
  </div>
</section>
