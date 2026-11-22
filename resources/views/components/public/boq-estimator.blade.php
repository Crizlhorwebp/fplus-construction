<section id="estimator" class="fx-estimator-sec">
    <div class="fx-table-sub">PROJECT BUDGET CALCULATOR &middot; ACCREDITED NSCP &amp; DPWH ESTIMATION STANDARDS</div>
    <h3 style="font-size:clamp(2.4rem, 4.8vw, 4.2rem);font-weight:900;letter-spacing:-0.04em;">Interactive BOQ Cost Estimator</h3>

    <div class="fx-estimator-grid">
        <div class="fx-calc-box">
            <div class="fx-calc-group">
                <div class="fx-calc-label">
                    <span>01. Planned Floor Area</span>
                    <span class="fx-calc-val" id="dispArea">150 sq.m</span>
                </div>
                <input type="range" class="fx-calc-slider" id="sliderArea" min="30" max="600" value="150" step="5" />
            </div>

            <div class="fx-calc-group">
                <div class="fx-calc-label">
                    <span>02. Building Classification &amp; Stories</span>
                    <span class="fx-calc-val" id="dispStories">Two-Storey Modern Villa</span>
                </div>
                <input type="range" class="fx-calc-slider" id="sliderStories" min="1" max="4" value="2" step="1" />
            </div>

            <div class="fx-calc-group">
                <div class="fx-calc-label">
                    <span>03. Structural Finishing Tier</span>
                    <span class="fx-calc-val" id="dispTier">Semi-Commercial Finish (&#8369;18,000 / sq.m)</span>
                </div>
                <input type="range" class="fx-calc-slider" id="sliderTier" min="1" max="3" value="2" step="1" />
            </div>

            <div style="margin-top:28px;">
                <a
                    id="boqLockBtn"
                    data-base-url="{{ route('services.index') }}"
                    href="{{ route('services.index') }}#quote-form"
                    class="fx-pill-btn"
                    style="width:100%;justify-content:center;"
                >
                    Lock In Estimate &amp; Request Engineering Review &rarr;
                </a>
            </div>
        </div>

        <div class="fx-results-box">
            <div>
                <div style="font-family:'JetBrains Mono',monospace;font-size:0.76rem;text-transform:uppercase;color:var(--brand-muted);letter-spacing:0.1em;margin-bottom:14px;">
                    CALCULATED BILL OF QUANTITIES
                </div>

                <div class="fx-res-row">
                    <span>Portland Cement Bags (40kg)</span>
                    <span id="resCement" style="font-weight:700;">1,350 Bags</span>
                </div>
                <div class="fx-res-row">
                    <span>Washed River Sand</span>
                    <span id="resSand" style="font-weight:700;">68 m&sup3;</span>
                </div>
                <div class="fx-res-row">
                    <span>Crushed 3/4" Gravel</span>
                    <span id="resGravel" style="font-weight:700;">135 m&sup3;</span>
                </div>
                <div class="fx-res-row">
                    <span>Structural Steel Rebar (Grade 60)</span>
                    <span id="resRebar" style="font-weight:700;">4,800 kg</span>
                </div>
                <div class="fx-res-row">
                    <span>Estimated Project Duration</span>
                    <span id="resTimeline" style="font-weight:700;">6 &ndash; 8 Months</span>
                </div>
            </div>

            <div class="fx-res-row" style="margin-top:24px;">
                <span>ESTIMATED TOTAL BUDGET</span>
                <span class="total-val" id="resBudget">&#8369;5,400,000</span>
            </div>
        </div>
    </div>
</section>
