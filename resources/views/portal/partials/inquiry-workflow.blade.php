@php
    $isAdminView = $isAdminView ?? false;
    $progress = (int) ($inq['progress_percentage'] ?? 0);
    $documents = $inq['documents'] ?? [];
    $milestones = $inq['milestones'] ?? [];
    $permits = $inq['permits'] ?? [];
@endphp

<div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--gw-border);display:flex;flex-direction:column;gap:14px;">
    <!-- Top Summary & Printable Proposal -->
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
        <div style="font-family:var(--gw-font-mono);font-size:12px;color:var(--gw-text-muted);">
            @if (! empty($inq['site_location']))
                <span><i class="fas fa-map-pin" style="color:var(--gw-amber);"></i> {{ $inq['site_location'] }}</span>
            @endif
            @if (! empty($inq['floor_area_sqm']))
                <span style="margin-left:10px;"><i class="fas fa-ruler-combined" style="color:var(--gw-amber);"></i> {{ $inq['floor_area_sqm'] }} sq.m</span>
            @endif
            @if (! empty($inq['quoted_amount']))
                <span style="margin-left:10px;color:#fff;font-weight:700;">Contract: &#8369;{{ number_format((float) $inq['quoted_amount'], 2) }}</span>
            @endif
            <span style="margin-left:10px;color:var(--gw-emerald);font-weight:700;">Progress: {{ $progress }}%</span>
        </div>

        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="{{ route('services.workflow.proposal', $inq['id']) }}" target="_blank" class="gw-btn-sm gw-btn-sm-ghost">
                <i class="fas fa-file-pdf"></i> Printable Proposal &amp; BOQ
            </a>
            @if (! $isAdminView && empty($inq['client_approved_at']) && ! empty($inq['quoted_amount']))
                <form action="{{ route('services.workflow.approve', $inq['id']) }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="gw-btn-sm gw-btn-sm-amber">
                        <i class="fas fa-signature"></i> Approve Proposal &amp; Start
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Admin Workflow Controls -->
    @if ($isAdminView)
        <form action="{{ route('services.workflow.update', $inq['id']) }}" method="POST" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:10px;padding:12px;border:1px solid var(--gw-border);border-radius:8px;background:rgba(255,255,255,0.02);">
            @csrf
            @method('PATCH')
            <div>
                <label class="gw-form-label" style="font-size:11px;">Workflow Status</label>
                <select name="status" class="gw-form-select" style="padding:6px 10px;font-size:12px;">
                    @foreach (['Pending Review', 'Site Inspection Scheduled', 'In Estimation', 'Quoted — Awaiting Approval', 'Contract Signed / Active Project', 'Completed'] as $st)
                        <option value="{{ $st }}" @selected($inq['status'] === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="gw-form-label" style="font-size:11px;">Quoted Contract (&#8369;)</label>
                <input type="number" step="0.01" name="quoted_amount" value="{{ $inq['quoted_amount'] ?? '' }}" placeholder="e.g. 950000" class="gw-form-input" style="padding:6px 10px;font-size:12px;" />
            </div>
            <div>
                <label class="gw-form-label" style="font-size:11px;">Ocular Inspection Date</label>
                <input type="date" name="inspection_date" value="{{ $inq['inspection_date'] ?? '' }}" class="gw-form-input" style="padding:6px 10px;font-size:12px;" />
            </div>
            <div style="grid-column:1 / -1;">
                <label class="gw-form-label" style="font-size:11px;">Engineer Notes &amp; Scope Feedback</label>
                <textarea name="admin_notes" rows="2" class="gw-form-textarea" style="padding:6px 10px;font-size:12px;">{{ $inq['admin_notes'] ?? '' }}</textarea>
            </div>
            <div style="grid-column:1 / -1;display:flex;justify-content:flex-end;">
                <button type="submit" class="gw-btn-sm gw-btn-sm-amber">
                    <i class="fas fa-save"></i> Save Quote &amp; Milestones
                </button>
            </div>
        </form>
    @endif

    <!-- Milestones (30/30/30/10) -->
    @if (! empty($milestones))
        <div>
            <div style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-amber);margin-bottom:6px;text-transform:uppercase;">
                Progress Billing Milestones (30 / 30 / 30 / 10)
            </div>
            <div class="gw-table-responsive">
                <table class="gw-table" style="font-size:12px;">
                    <thead>
                        <tr>
                            <th>Phase</th>
                            <th>Share</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th style="text-align:right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($milestones as $ms)
                            <tr>
                                <td>{{ $ms['title'] }}</td>
                                <td>{{ $ms['percentage'] }}%</td>
                                <td>&#8369;{{ number_format((float) $ms['amount'], 2) }}</td>
                                <td style="text-transform:uppercase;font-family:var(--gw-font-mono);font-size:11px;">
                                    {{ str_replace('_', ' ', $ms['status']) }}
                                    @if (! empty($ms['payment_proof_path']))
                                        &middot; <a href="{{ asset('storage/'.$ms['payment_proof_path']) }}" target="_blank" style="color:var(--gw-amber);">View Proof</a>
                                    @endif
                                </td>
                                <td style="text-align:right;">
                                    @if ($isAdminView)
                                        <form action="{{ route('services.workflow.milestones.status', $ms['id']) }}" method="POST" style="display:inline-flex;gap:6px;align-items:center;margin:0;">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="gw-form-select" style="padding:4px 8px;font-size:11px;">
                                                @foreach (['pending', 'billed', 'payment_submitted', 'paid', 'completed'] as $mst)
                                                    <option value="{{ $mst }}" @selected($ms['status'] === $mst)>{{ ucfirst(str_replace('_', ' ', $mst)) }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="gw-btn-sm gw-btn-sm-amber" style="padding:4px 10px;font-size:11px;">Update</button>
                                        </form>
                                    @elseif (in_array($ms['status'], ['billed', 'pending'], true))
                                        <form action="{{ route('services.workflow.milestones.payment', $ms['id']) }}" method="POST" enctype="multipart/form-data" style="display:inline-flex;gap:6px;align-items:center;flex-wrap:wrap;justify-content:flex-end;margin:0;">
                                            @csrf
                                            <select name="payment_method" class="gw-form-select" style="padding:4px 8px;font-size:11px;">
                                                <option value="gcash">GCash QR</option>
                                                <option value="bank_transfer">BDO Bank Transfer</option>
                                            </select>
                                            <input type="file" name="payment_proof" accept="image/*" required style="font-size:11px;max-width:170px;" />
                                            <button type="submit" class="gw-btn-sm gw-btn-sm-amber" style="padding:4px 10px;font-size:11px;">Pay / Upload</button>
                                        </form>
                                    @else
                                        <span style="font-size:11px;color:var(--gw-text-muted);">&mdash;</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Service-Specific Permits Checklist -->
    @if (! empty($permits))
        <div>
            <div style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-amber);margin-bottom:6px;text-transform:uppercase;">
                Required Permits &amp; Clearances
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:8px;">
                @foreach ($permits as $permit)
                    <div style="padding:8px 10px;border:1px solid var(--gw-border);border-radius:6px;display:flex;justify-content:space-between;align-items:center;gap:8px;font-size:12px;">
                        <span>{{ $permit['permit_name'] }}</span>
                        @if ($isAdminView)
                            <form action="{{ route('services.workflow.permits.status', $permit['id']) }}" method="POST" style="display:inline-flex;gap:4px;margin:0;">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="gw-form-select" style="padding:3px 6px;font-size:11px;">
                                    @foreach (['pending', 'submitted', 'approved'] as $pst)
                                        <option value="{{ $pst }}" @selected($permit['status'] === $pst)>{{ ucfirst($pst) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        @else
                            <span style="font-family:var(--gw-font-mono);font-size:10px;text-transform:uppercase;color:{{ $permit['status'] === 'approved' ? '#34d399' : '#fbbf24' }};">
                                {{ $permit['status'] }}
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Document Vault -->
    <div>
        <div style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-amber);margin-bottom:6px;text-transform:uppercase;">
            Project Paperwork &amp; Document Vault
        </div>
        @if (! empty($documents))
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:10px;">
                @foreach ($documents as $doc)
                    <a href="{{ asset('storage/'.$doc['file_path']) }}" target="_blank" class="gw-btn-sm gw-btn-sm-ghost" style="font-size:11px;">
                        <i class="fas fa-file-alt"></i> {{ $doc['title'] }} ({{ str_replace('_', ' ', $doc['doc_type']) }})
                    </a>
                @endforeach
            </div>
        @endif

        <form action="{{ route('services.workflow.documents.store', $inq['id']) }}" method="POST" enctype="multipart/form-data" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
            @csrf
            <select name="doc_type" class="gw-form-select" style="padding:6px 10px;font-size:12px;">
                @if ($isAdminView)
                    <option value="boq_contract">Official BOQ / Contract PDF</option>
                    <option value="permit">Approved Permit Scan</option>
                    <option value="progress_photo">Site Progress Photo</option>
                @else
                    <option value="client_attachment">Lot Plan / TCT / Site Sketch</option>
                    <option value="signed_contract">Signed Contract PDF</option>
                @endif
            </select>
            <input type="text" name="title" placeholder="Document title..." required class="gw-form-input" style="padding:6px 10px;font-size:12px;max-width:200px;" />
            <input type="file" name="document" accept=".pdf,image/*" required style="font-size:12px;max-width:210px;" />
            <button type="submit" class="gw-btn-sm gw-btn-sm-amber" style="padding:6px 12px;font-size:12px;">
                <i class="fas fa-upload"></i> Upload
            </button>
        </form>
    </div>
</div>
