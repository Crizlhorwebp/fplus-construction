<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Proposal &amp; BOQ Summary — #INQ-{{ $inquiry->id }} — F+ Construction</title>
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; color: #111827; background: #f3f4f6; margin: 0; padding: 24px; }
        .sheet { max-width: 900px; margin: 0 auto; background: #ffffff; border: 1px solid #d1d5db; padding: 40px 48px; box-shadow: 0 10px 30px rgba(0,0,0,0.06); }
        .topbar { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; border-bottom: 3px solid #111827; padding-bottom: 18px; margin-bottom: 24px; }
        .brand { font-size: 26px; font-weight: 900; letter-spacing: -0.02em; }
        .brand span { color: #dc2626; }
        .meta { font-size: 12px; color: #4b5563; line-height: 1.6; }
        .badge { display: inline-block; padding: 4px 10px; font-size: 11px; font-weight: 700; text-transform: uppercase; background: #fef3c7; color: #92400e; border: 1px solid #f59e0b; border-radius: 4px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px; }
        .box { border: 1px solid #e5e7eb; padding: 14px 16px; border-radius: 6px; background: #f9fafb; font-size: 13px; line-height: 1.6; }
        h2 { font-size: 14px; text-transform: uppercase; letter-spacing: 0.06em; color: #111827; border-left: 4px solid #f59e0b; padding-left: 10px; margin: 26px 0 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; margin-bottom: 12px; }
        th, td { border: 1px solid #e5e7eb; padding: 9px 12px; text-align: left; }
        th { background: #f3f4f6; font-weight: 700; font-size: 12px; text-transform: uppercase; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .total-row td { font-weight: 800; background: #fef3c7; font-size: 14px; }
        .signatures { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 44px; padding-top: 20px; }
        .sig-line { border-top: 1px solid #111827; padding-top: 8px; font-size: 13px; }
        .actions { max-width: 900px; margin: 0 auto 16px; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 6px; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; border: 0; }
        .btn-primary { background: #f59e0b; color: #111827; }
        .btn-secondary { background: #ffffff; color: #111827; border: 1px solid #d1d5db; }
        @media print {
            body { background: #ffffff; padding: 0; }
            .actions { display: none; }
            .sheet { border: 0; box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('portal') }}" class="btn btn-secondary">&larr; Back to Portal</a>
        <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save as PDF</button>
    </div>

    <div class="sheet">
        <div class="topbar">
            <div>
                <div class="brand">F<span>+</span> CONSTRUCTION</div>
                <div class="meta">
                    Design &middot; Build &middot; Supply &mdash; Brgy. Ermita, Dumangas, Iloilo 5006<br />
                    <strong>{{ \App\Models\ServiceInquiry::PCAB_LICENSE }}</strong><br />
                    Hotline: 0908 782 7867 &middot; Email: jcjamesula@gmail.com
                </div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:18px;font-weight:800;">FORMAL PROPOSAL &amp; BOQ</div>
                <div class="meta">Reference: <strong>#INQ-{{ $inquiry->id }}</strong></div>
                <div class="meta">Issued: {{ now()->format('M d, Y') }}</div>
                <div style="margin-top:6px;"><span class="badge">{{ $inquiry->status }}</span></div>
            </div>
        </div>

        <div class="grid-2">
            <div class="box">
                <strong>Client / Project Owner</strong><br />
                {{ $inquiry->client_name }}<br />
                {{ $inquiry->client_phone }} &middot; {{ $inquiry->client_email }}
            </div>
            <div class="box">
                <strong>Project Scope &amp; Site</strong><br />
                Division: <strong>{{ $inquiry->project_scope }}</strong><br />
                Site Location: {{ $inquiry->site_location ?: 'Dumangas / Panay Island, Iloilo' }}<br />
                Floor Area: {{ $inquiry->floor_area_sqm ? $inquiry->floor_area_sqm . ' sq.m' : 'Subject to Ocular Survey' }}
            </div>
        </div>

        <h2>1. Preliminary Bill of Quantities (BOQ) Summary</h2>
        <table>
            <thead>
                <tr>
                    <th>Division</th>
                    <th>Scope of Works</th>
                    <th class="num">Allocation</th>
                    <th class="num">Estimated Cost (PHP)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($boqBreakdown as $row)
                    <tr>
                        <td><strong>{{ $row['code'] }}</strong></td>
                        <td>{{ $row['description'] }}</td>
                        <td class="num">{{ (int) ($row['share'] * 100) }}%</td>
                        <td class="num">&#8369;{{ number_format($row['amount'], 2) }}</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="3">TOTAL {{ $inquiry->quoted_amount ? 'QUOTED CONTRACT AMOUNT' : 'PRELIMINARY ESTIMATE' }}</td>
                    <td class="num">&#8369;{{ number_format($totalAmount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <h2>2. Standard Progress Billing &amp; Milestone Schedule (30 / 30 / 30 / 10)</h2>
        <table>
            <thead>
                <tr>
                    <th>Phase</th>
                    <th>Milestone Deliverable</th>
                    <th class="num">Share</th>
                    <th class="num">Amount (PHP)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inquiry->milestones as $milestone)
                    <tr>
                        <td>Phase {{ $milestone->sort_order }}</td>
                        <td>{{ $milestone->title }}</td>
                        <td class="num">{{ $milestone->percentage }}%</td>
                        <td class="num">&#8369;{{ number_format($totalAmount * ($milestone->percentage / 100), 2) }}</td>
                        <td style="text-transform:uppercase;font-size:11px;font-weight:700;">{{ str_replace('_', ' ', $milestone->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h2>3. Required Permits &amp; Regulatory Clearances</h2>
        <table>
            <thead>
                <tr>
                    <th>Permit / Clearance</th>
                    <th>Requirement</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inquiry->permits as $permit)
                    <tr>
                        <td>{{ $permit->permit_name }}</td>
                        <td>Required for {{ $inquiry->project_scope }}</td>
                        <td style="text-transform:uppercase;font-size:11px;font-weight:700;">{{ $permit->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="box" style="margin-top:18px;">
            <strong>Payment Channels (Mobilization &amp; Milestone Billing):</strong><br />
            &bull; <strong>GCash QR:</strong> Scan official F+ Construction GCash QR in the Client Portal<br />
            &bull; <strong>Bank Transfer:</strong> BDO Unibank (Iloilo Branch) &mdash; Account Name: <em>F+ Construction &amp; Supply</em> &mdash; Acct #: <code>0012-3456-7890</code>
        </div>

        <div class="signatures">
            <div>
                <div class="sig-line">
                    <strong>{{ \App\Models\ServiceInquiry::SIGNATORIES }}</strong><br />
                    <span style="font-size:12px;color:#4b5563;">Authorized Signatories &mdash; F+ Construction</span>
                </div>
            </div>
            <div>
                <div class="sig-line">
                    <strong>{{ $inquiry->client_name }}</strong><br />
                    <span style="font-size:12px;color:#4b5563;">Client Conforme &amp; Approval @if ($inquiry->client_approved_at)(Approved {{ $inquiry->client_approved_at->format('M d, Y') }})@endif</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
