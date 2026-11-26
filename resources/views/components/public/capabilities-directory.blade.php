<section id="directory" class="fx-bleibt-table-sec">
    <div class="fx-table-header">
        <div>
            <div class="fx-table-sub">CORE CAPABILITIES &middot; ARCHITECTURE, CIVIL WORKS &amp; DISPATCH</div>
            <h3>Capabilities &amp; Material Supply</h3>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="{{ route('services.index') }}" class="fx-pill-btn secondary">All Construction Services &rarr;</a>
            <a href="{{ route('shop.index') }}" class="fx-pill-btn">Open Materials Shop &rarr;</a>
        </div>
    </div>

    <div id="hoverTable">
        <a href="{{ route('services.index') }}" class="fx-row" data-title="Residential Architecture" data-sub="SKU: RSDTL-CONST // FROM &#8369;9,000/SQ.M" data-img="{{ asset('assets/1.jpg') }}">
            <span class="yr">'26</span>
            <span class="name">01. Residential Architecture &amp; Custom Homes</span>
            <span class="cat">Turnkey Division</span>
            <span class="spec">From &#8369;9,000 / sq.m</span>
            <span class="arrow">&nearr;</span>
        </a>
        <a href="{{ route('services.index') }}" class="fx-row" data-title="Commercial Building & Steel" data-sub="SKU: COM-CONST // STRUCTURAL STEEL" data-img="{{ asset('assets/2.jpg') }}">
            <span class="yr">'26</span>
            <span class="name">02. Commercial Complexes &amp; Steel Warehouses</span>
            <span class="cat">Heavy Contracting</span>
            <span class="spec">From &#8369;150,000 Tier</span>
            <span class="arrow">&nearr;</span>
        </a>
        <a href="{{ route('services.index') }}" class="fx-row" data-title="Renovation & Remodeling" data-sub="SKU: REVO&REMOD // RETROFITTING" data-img="{{ asset('assets/3.jpg') }}">
            <span class="yr">'26</span>
            <span class="name">03. Structural Retrofitting &amp; Interior Modernization</span>
            <span class="cat">Reconstruction</span>
            <span class="spec">From &#8369;450,000 Pkg</span>
            <span class="arrow">&nearr;</span>
        </a>
        <a href="{{ route('services.index') }}" class="fx-row" data-title="Architectural & Civil Works" data-sub="SKU: ARCHI&CIVIL // BLUEPRINTS & GRADING" data-img="{{ asset('assets/4.jpg') }}">
            <span class="yr">'26</span>
            <span class="name">04. Blueprints, Structural Analysis &amp; Site Grading</span>
            <span class="cat">Civil Engineering</span>
            <span class="spec">From &#8369;40,000 Tier</span>
            <span class="arrow">&nearr;</span>
        </a>
        <a href="{{ route('services.index') }}" class="fx-row" data-title="Turnkey Project Management" data-sub="DIVISION 05 // SITE SUPERVISION & BOQ QA" data-img="{{ asset('assets/5.jpg') }}">
            <span class="yr">'25</span>
            <span class="name">05. End-to-End Site Supervision &amp; Quantity Surveying</span>
            <span class="cat">Project Management</span>
            <span class="spec">From &#8369;40,000 Tier</span>
            <span class="arrow">&nearr;</span>
        </a>
        <a href="{{ route('shop.index') }}" class="fx-row" data-title="Portland Cement (Type 1)" data-sub="ASTM C150 // 40KG BAG IN STOCK" data-img="{{ asset('assets/6.jpg') }}">
            <span class="yr">ID #56</span>
            <span class="name">06. Portland Cement (Type 1) &mdash; 40kg Bag</span>
            <span class="cat">Hydraulic Binders</span>
            <span class="spec">&#8369;250.00 / Bag</span>
            <span class="arrow">&nearr;</span>
        </a>
        <a href="{{ route('shop.index') }}" class="fx-row" data-title="Washed River Sand" data-sub="FINE AGGREGATE // PER TON OR CUBIC YARD" data-img="{{ asset('assets/7.jpg') }}">
            <span class="yr">ID #61</span>
            <span class="name">07. Screened Washed River Sand (Per Ton / Yard)</span>
            <span class="cat">Fine Aggregates</span>
            <span class="spec">&#8369;1,100.00 / Ton</span>
            <span class="arrow">&nearr;</span>
        </a>
        <a href="{{ route('shop.index') }}" class="fx-row" data-title="Crushed Gravel 3/4&quot;" data-sub="COARSE AGGREGATE // QUARRY CRUSHED" data-img="{{ asset('assets/8.jpg') }}">
            <span class="yr">ID #65</span>
            <span class="name">08. High-Density Crushed Gravel 3/4" (Per Ton / Yard)</span>
            <span class="cat">Coarse Aggregates</span>
            <span class="spec">&#8369;1,320.00 / Ton</span>
            <span class="arrow">&nearr;</span>
        </a>
        <a href="@auth {{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }} @else {{ route('login') }} @endauth" class="fx-row" data-title="Client & Contractor Portal" data-sub="MODULE 09 // LIVE ILOILO FIELD TELEMETRY" data-img="{{ asset('assets/9.jpg') }}">
            <span class="yr">LIVE</span>
            <span class="name">09. Client Requisition &amp; Operations Portal</span>
            <span class="cat">System Dashboard</span>
            <span class="spec">Authenticated</span>
            <span class="arrow">&nearr;</span>
        </a>
    </div>

    <!-- Fixed Floating Hover-Preview Card -->
    <div class="fx-hover-preview" id="hoverPreview">
        <div class="fx-preview-thumb">
            <img id="previewImg" src="{{ asset('assets/1.jpg') }}" alt="Preview Thumbnail" />
        </div>
        <div class="fx-preview-body">
            <div class="fx-preview-title" id="previewTitle">Division Preview</div>
            <div class="fx-preview-sub" id="previewSub">SPECIFICATION DETAILS</div>
        </div>
    </div>
</section>
