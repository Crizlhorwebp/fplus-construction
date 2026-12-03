<x-public-layout
    title="Request a Quote &amp; Cost Estimator — F+ CONSTRUCTION"
    description="Calculate an instant rough construction cost estimate (sq.m × finish tier) and submit a quote or consultation inquiry to F+ Construction."
    body-class="gw-services-page"
>
<div class="gw-services-page-wrap">
    <header class="gw-subpage-hero gw-grid-bg" aria-label="Service Inquiry &amp; Cost Estimator">
        <div class="gw-container">
            <div class="gw-eyebrow-pill" style="margin-bottom:14px;">
                <i class="fas fa-calculator" aria-hidden="true"></i>
                <span>F+ CONSTRUCTION · QUOTE INQUIRY &amp; COST ESTIMATOR</span>
            </div>
            <h1>
                Request a Quote &amp; <span class="gw-gradient-text">Cost Estimator</span>
            </h1>
            <p style="color:var(--gw-text-muted);font-size:16.5px;max-width:740px;margin:0 auto;line-height:1.7;">
                Use our interactive sq.m &times; finish tier calculator for an instant ballpark budget, then attach your estimate directly to your consultation and quote request.
            </p>
        </div>
    </header>

    <section class="gw-section" style="padding-top:0;">
        <div class="gw-container">
            @if (session('inquiry_success'))
                <div role="status" style="margin-bottom:28px;padding:18px 22px;border-radius:12px;border:1px solid rgba(16,185,129,0.45);background:rgba(16,185,129,0.12);color:#d1fae5;display:flex;align-items:flex-start;gap:12px;">
                    <i class="fas fa-check-circle" style="color:#34d399;margin-top:3px;" aria-hidden="true"></i>
                    <div>
                        <strong style="display:block;font-size:15px;color:#ffffff;margin-bottom:4px;">Inquiry Submitted Successfully</strong>
                        <span style="font-size:14px;line-height:1.5;">{{ session('inquiry_success') }}</span>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" style="margin-bottom:28px;padding:16px 20px;border-radius:12px;border:1px solid rgba(239,68,68,0.45);background:rgba(239,68,68,0.12);color:#fecaca;">
                    <strong style="display:block;font-size:14px;color:#ffffff;margin-bottom:6px;">
                        <i class="fas fa-exclamation-triangle" style="color:#f87171;margin-right:6px;" aria-hidden="true"></i>
                        Please review the highlighted fields below:
                    </strong>
                    <ul style="margin:0;padding-left:18px;font-size:13.5px;line-height:1.6;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="gw-bento-grid" style="align-items:start;">
                <!-- Interactive Cost Estimator -->
                <div class="gw-bento-card gw-span-5" style="padding:28px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px;">
                        <span class="gw-spec-chip" style="background:rgba(245,158,11,0.12);color:var(--gw-amber);border-color:var(--gw-amber);">
                            INTERACTIVE ESTIMATOR
                        </span>
                        <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">
                            SQ.M &times; TIER RATE
                        </span>
                    </div>

                    <h2 class="gw-bento-title" style="font-size:22px;margin-bottom:8px;">
                        Construction Cost Calculator
                    </h2>
                    <p class="gw-bento-text" style="margin-bottom:20px;">
                        Enter your target floor area and preferred finish tier to generate a rough project budget and attach it to your quote.
                    </p>

                    <div style="display:flex;flex-direction:column;gap:16px;">
                        <div>
                            <label for="calc_floor_area" style="display:block;font-family:var(--gw-font-mono);font-size:11.5px;text-transform:uppercase;color:#cbd5e1;margin-bottom:6px;">
                                Floor Area (sq.m)
                            </label>
                            <input
                                type="number"
                                id="calc_floor_area"
                                min="1"
                                max="1000000"
                                step="0.5"
                                value="{{ old('floor_area', 120) }}"
                                style="width:100%;padding:11px 14px;border-radius:8px;border:1px solid var(--gw-border-strong);background:rgba(15,23,42,0.75);color:#fff;font-size:15px;"
                            />
                        </div>

                        <div>
                            <label for="calc_finish_tier" style="display:block;font-family:var(--gw-font-mono);font-size:11.5px;text-transform:uppercase;color:#cbd5e1;margin-bottom:6px;">
                                Finish Tier
                            </label>
                            <select
                                id="calc_finish_tier"
                                style="width:100%;padding:11px 14px;border-radius:8px;border:1px solid var(--gw-border-strong);background:rgba(15,23,42,0.75);color:#fff;font-size:14.5px;"
                            >
                                @foreach ($finishTiers as $tierName => $rate)
                                    <option
                                        value="{{ $tierName }}"
                                        data-rate="{{ $rate }}"
                                        @selected(old('finish_tier', 'Standard') === $tierName)
                                    >
                                        {{ $tierName }} — ₱{{ number_format($rate, 0) }} / sq.m
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div style="padding:18px;border-radius:10px;border:1px dashed var(--gw-amber);background:rgba(245,158,11,0.08);">
                            <span style="display:block;font-family:var(--gw-font-mono);font-size:11px;text-transform:uppercase;color:var(--gw-amber);margin-bottom:4px;">
                                Estimated Construction Budget
                            </span>
                            <div id="calc_output_amount" style="font-size:28px;font-weight:800;color:#ffffff;letter-spacing:-0.02em;">
                                ₱2,160,000.00
                            </div>
                            <div id="calc_output_breakdown" style="font-family:var(--gw-font-mono);font-size:12px;color:#cbd5e1;margin-top:4px;">
                                120 sq.m &times; ₱18,000.00 / sq.m (Standard)
                            </div>
                        </div>

                        <button
                            type="button"
                            id="calc_attach_btn"
                            class="gw-btn-amber"
                            style="width:100%;justify-content:center;padding:12px 18px;font-size:14px;cursor:pointer;"
                        >
                            <i class="fas fa-link" aria-hidden="true"></i>
                            <span>Attach Estimate to Quote Form</span>
                        </button>
                    </div>
                </div>

                <!-- Quote Inquiry Form -->
                <div class="gw-bento-card gw-span-7" style="padding:28px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px;">
                        <span class="gw-spec-chip" style="background:rgba(59,130,246,0.12);color:#93c5fd;border-color:rgba(59,130,246,0.4);">
                            CONSULTATION &amp; QUOTE BOOKING
                        </span>
                        <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">
                            RESPONSE WITHIN 24 HRS
                        </span>
                    </div>

                    <h2 class="gw-bento-title" style="font-size:22px;margin-bottom:8px;">
                        Request a Project Quote
                    </h2>
                    <p class="gw-bento-text" style="margin-bottom:22px;">
                        Provide your contact details and project requirements. Our licensed engineers will prepare a formal proposal and schedule a site inspection.
                    </p>

                    <form method="POST" action="{{ route('inquiry.store') }}" novalidate style="display:flex;flex-direction:column;gap:18px;">
                        @csrf

                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:16px;">
                            <div>
                                <label for="client_name" style="display:block;font-family:var(--gw-font-mono);font-size:11.5px;text-transform:uppercase;color:#cbd5e1;margin-bottom:6px;">
                                    Full Name / Company <span style="color:#f87171;">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="client_name"
                                    name="client_name"
                                    value="{{ old('client_name', auth()->user()?->name) }}"
                                    required
                                    placeholder="Juan Dela Cruz"
                                    style="width:100%;padding:11px 14px;border-radius:8px;border:1px solid {{ $errors->has('client_name') ? '#ef4444' : 'var(--gw-border-strong)' }};background:rgba(15,23,42,0.75);color:#fff;font-size:14.5px;"
                                />
                                @error('client_name')
                                    <p style="margin:6px 0 0;font-size:12.5px;color:#fca5a5;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="client_email" style="display:block;font-family:var(--gw-font-mono);font-size:11.5px;text-transform:uppercase;color:#cbd5e1;margin-bottom:6px;">
                                    Email Address <span style="color:#f87171;">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="client_email"
                                    name="client_email"
                                    value="{{ old('client_email', auth()->user()?->email) }}"
                                    required
                                    placeholder="client@example.com"
                                    style="width:100%;padding:11px 14px;border-radius:8px;border:1px solid {{ $errors->has('client_email') ? '#ef4444' : 'var(--gw-border-strong)' }};background:rgba(15,23,42,0.75);color:#fff;font-size:14.5px;"
                                />
                                @error('client_email')
                                    <p style="margin:6px 0 0;font-size:12.5px;color:#fca5a5;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:16px;">
                            <div>
                                <label for="client_phone" style="display:block;font-family:var(--gw-font-mono);font-size:11.5px;text-transform:uppercase;color:#cbd5e1;margin-bottom:6px;">
                                    Phone / Viber Number <span style="color:#f87171;">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="client_phone"
                                    name="client_phone"
                                    value="{{ old('client_phone', auth()->user()?->phone) }}"
                                    required
                                    placeholder="+63 908 782 7867"
                                    style="width:100%;padding:11px 14px;border-radius:8px;border:1px solid {{ $errors->has('client_phone') ? '#ef4444' : 'var(--gw-border-strong)' }};background:rgba(15,23,42,0.75);color:#fff;font-size:14.5px;"
                                />
                                @error('client_phone')
                                    <p style="margin:6px 0 0;font-size:12.5px;color:#fca5a5;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="service_type" style="display:block;font-family:var(--gw-font-mono);font-size:11.5px;text-transform:uppercase;color:#cbd5e1;margin-bottom:6px;">
                                    Service Type <span style="color:#f87171;">*</span>
                                </label>
                                <select
                                    id="service_type"
                                    name="service_type"
                                    required
                                    style="width:100%;padding:11px 14px;border-radius:8px;border:1px solid {{ $errors->has('service_type') ? '#ef4444' : 'var(--gw-border-strong)' }};background:rgba(15,23,42,0.75);color:#fff;font-size:14.5px;"
                                >
                                    <option value="">Select a construction service...</option>
                                    @foreach ($serviceTypes as $type)
                                        <option value="{{ $type }}" @selected(old('service_type') === $type)>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('service_type')
                                    <p style="margin:6px 0 0;font-size:12.5px;color:#fca5a5;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Optional Attached Estimator Specs -->
                        <div style="padding:14px 16px;border-radius:10px;border:1px solid var(--gw-border);background:rgba(255,255,255,0.02);">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                                <span style="font-family:var(--gw-font-mono);font-size:11px;text-transform:uppercase;color:var(--gw-amber);">
                                    Attached Estimator Specs (Optional)
                                </span>
                                <span id="attached_badge" style="font-family:var(--gw-font-mono);font-size:11px;color:#94a3b8;">
                                    Auto-synced from calculator
                                </span>
                            </div>

                            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(150px, 1fr));gap:12px;">
                                <div>
                                    <label for="floor_area" style="display:block;font-size:12px;color:#cbd5e1;margin-bottom:4px;">Floor Area (sq.m)</label>
                                    <input
                                        type="number"
                                        id="floor_area"
                                        name="floor_area"
                                        step="0.5"
                                        min="1"
                                        value="{{ old('floor_area') }}"
                                        placeholder="e.g. 120"
                                        style="width:100%;padding:9px 12px;border-radius:6px;border:1px solid var(--gw-border-strong);background:rgba(15,23,42,0.75);color:#fff;font-size:13.5px;"
                                    />
                                    @error('floor_area')
                                        <p style="margin:4px 0 0;font-size:12px;color:#fca5a5;">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="finish_tier" style="display:block;font-size:12px;color:#cbd5e1;margin-bottom:4px;">Finish Tier</label>
                                    <select
                                        id="finish_tier"
                                        name="finish_tier"
                                        style="width:100%;padding:9px 12px;border-radius:6px;border:1px solid var(--gw-border-strong);background:rgba(15,23,42,0.75);color:#fff;font-size:13.5px;"
                                    >
                                        <option value="">None</option>
                                        @foreach ($finishTiers as $tierName => $rate)
                                            <option value="{{ $tierName }}" @selected(old('finish_tier') === $tierName)>
                                                {{ $tierName }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('finish_tier')
                                        <p style="margin:4px 0 0;font-size:12px;color:#fca5a5;">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="estimated_cost" style="display:block;font-size:12px;color:#cbd5e1;margin-bottom:4px;">Estimated Cost (₱)</label>
                                    <input
                                        type="number"
                                        id="estimated_cost"
                                        name="estimated_cost"
                                        step="0.01"
                                        min="0"
                                        value="{{ old('estimated_cost') }}"
                                        placeholder="Auto-calculated"
                                        style="width:100%;padding:9px 12px;border-radius:6px;border:1px solid var(--gw-border-strong);background:rgba(15,23,42,0.75);color:#fff;font-size:13.5px;"
                                    />
                                    @error('estimated_cost')
                                        <p style="margin:4px 0 0;font-size:12px;color:#fca5a5;">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="project_details" style="display:block;font-family:var(--gw-font-mono);font-size:11.5px;text-transform:uppercase;color:#cbd5e1;margin-bottom:6px;">
                                Project Details &amp; Site Location <span style="color:#f87171;">*</span>
                            </label>
                            <textarea
                                id="project_details"
                                name="project_details"
                                rows="4"
                                required
                                placeholder="Describe your site location (e.g. Dumangas / Iloilo City), number of storeys, target start date, and specific architectural or structural needs..."
                                style="width:100%;padding:12px 14px;border-radius:8px;border:1px solid {{ $errors->has('project_details') ? '#ef4444' : 'var(--gw-border-strong)' }};background:rgba(15,23,42,0.75);color:#fff;font-size:14.5px;line-height:1.6;"
                            >{{ old('project_details') }}</textarea>
                            @error('project_details')
                                <p style="margin:6px 0 0;font-size:12.5px;color:#fca5a5;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div style="display:flex;justify-content:flex-end;">
                            <button type="submit" class="gw-btn-amber" style="padding:13px 26px;font-size:14.5px;cursor:pointer;">
                                <i class="fas fa-paper-plane" aria-hidden="true"></i>
                                <span>Submit Quote Inquiry</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const calcArea = document.getElementById('calc_floor_area');
    const calcTier = document.getElementById('calc_finish_tier');
    const outputAmount = document.getElementById('calc_output_amount');
    const outputBreakdown = document.getElementById('calc_output_breakdown');
    const attachBtn = document.getElementById('calc_attach_btn');

    const formArea = document.getElementById('floor_area');
    const formTier = document.getElementById('finish_tier');
    const formCost = document.getElementById('estimated_cost');
    const attachedBadge = document.getElementById('attached_badge');

    function formatPhp(value) {
        return '₱' + value.toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function computeEstimate() {
        const area = Math.max(0, parseFloat(calcArea.value) || 0);
        const selectedOption = calcTier.options[calcTier.selectedIndex];
        const rate = parseFloat(selectedOption?.dataset?.rate || '0');
        const total = Math.round(area * rate * 100) / 100;

        outputAmount.textContent = formatPhp(total);
        outputBreakdown.textContent = `${area.toLocaleString('en-PH')} sq.m × ${formatPhp(rate)} / sq.m (${calcTier.value})`;

        return { area, tier: calcTier.value, total };
    }

    function syncToForm(highlight = false) {
        const { area, tier, total } = computeEstimate();
        if (area > 0) {
            formArea.value = area;
            formTier.value = tier;
            formCost.value = total.toFixed(2);
            if (highlight) {
                attachedBadge.textContent = 'Attached: ' + formatPhp(total);
                attachedBadge.style.color = '#34d399';
            }
        }
    }

    calcArea.addEventListener('input', computeEstimate);
    calcTier.addEventListener('change', computeEstimate);
    attachBtn.addEventListener('click', function () {
        syncToForm(true);
    });

    computeEstimate();
    if (!formArea.value && !formCost.value) {
        syncToForm(false);
    }
});
</script>
</x-public-layout>
