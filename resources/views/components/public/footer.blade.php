<footer class="fx-bleibt-footer">
    <div class="fx-footer-clock">
        <span>(</span>
        <span id="clockHH">00</span>
        <span>:</span>
        <span class="fx-clock-pill">ILOILO FIELD</span>
        <span>:</span>
        <span id="clockMM">00</span>
        <span>:</span>
        <span id="clockSS" style="color:var(--brand-primary)">00</span>
        <span>)</span>
    </div>

    <div class="fx-footer-grid">
        <div class="fx-footer-col">
            <h4>F+ Construction &middot; Dumangas Operations</h4>
            <p>
                Barangay Ermita, Dumangas, Iloilo 5006, Philippines.<br>
                Direct yard dispatch of ASTM Portland cement, washed river sand, and crushed aggregates across Panay Island.
            </p>
            <p style="font-family:'JetBrains Mono',monospace;font-size:0.8rem;color:var(--brand-ink);">
                TELEPHONE: +63 908 782 7867 &bull; DISPATCH: 0917 555 1234
            </p>
        </div>

        <div class="fx-footer-col">
            <h4>Services &amp; Supply</h4>
            <a href="{{ route('services.index') }}">Residential Architecture &amp; Custom Homes</a>
            <a href="{{ route('services.index') }}">Structural Steel &amp; Commercial Builds</a>
            <a href="{{ route('shop.index') }}">ASTM Portland Cement (Type 1)</a>
            <a href="{{ route('shop.index') }}">Washed River Sand &amp; 3/4" Gravel</a>
            <a href="@auth {{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }} @else {{ route('login') }} @endauth">
                Client &amp; Contractor Portal
            </a>
        </div>

        <div class="fx-footer-col">
            <h4>Standards &amp; Operations</h4>
            <p style="font-size:0.82rem;line-height:1.6;color:var(--brand-ink);">
                <strong>Yard Operations:</strong><br>
                Mon &ndash; Sat: 7:00 AM &ndash; 5:00 PM<br>
                Sun: Scheduled Batch Deliveries<br><br>
                <strong>Engineering Compliance:</strong><br>
                DPWH Standard Specifications &bull; NSCP Zone 4 Verified<br>
                ASTM C150 Type 1 Portland Cement<br>
                ASTM C33 Washed Concrete Aggregates
            </p>
        </div>
    </div>

    <div style="margin-top:36px;padding-top:20px;border-top:1px solid var(--brand-line);display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;font-size:0.75rem;color:var(--brand-muted);">
        <div>&copy; {{ date('Y') }} F+ Construction. All rights reserved. Barangay Ermita, Dumangas, Iloilo, Philippines.</div>
        <div style="display:flex;gap:18px;">
            <a href="{{ route('services.index') }}" style="color:var(--brand-muted);text-decoration:none;">Privacy Policy</a>
            <a href="{{ route('services.index') }}" style="color:var(--brand-muted);text-decoration:none;">Terms of Service</a>
            <a href="{{ route('services.index') }}" style="color:var(--brand-muted);text-decoration:none;">Safety &amp; Compliance</a>
        </div>
    </div>
</footer>
