<?php

namespace App\Http\Controllers;

use App\Models\ProjectDocument;
use App\Models\ProjectMilestone;
use App\Models\ProjectPermit;
use App\Models\ServiceInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceWorkflowController extends Controller
{
    /**
     * Render the printable / downloadable F+ Construction Proposal & BOQ Summary.
     */
    public function proposal(ServiceInquiry $inquiry): View
    {
        $this->authorizeInquiryAccess($inquiry, true);

        $inquiry->ensureWorkflowInitialized();
        $inquiry->load(['documents', 'milestones', 'permits']);

        $baseAmount = (float) ($inquiry->quoted_amount ?? 0);
        if ($baseAmount <= 0 && $inquiry->floor_area_sqm) {
            $baseAmount = (float) $inquiry->floor_area_sqm * 9000.00;
        }
        if ($baseAmount <= 0) {
            $baseAmount = 150000.00;
        }

        $boqItems = [
            ['code' => 'DIV-01', 'description' => 'General Requirements, Permits & Mobilization', 'share' => 0.10],
            ['code' => 'DIV-02', 'description' => 'Site Clearing, Excavation & Earthworks', 'share' => 0.12],
            ['code' => 'DIV-03', 'description' => 'Structural Concrete, Formworks & Reinforcing Steel', 'share' => 0.35],
            ['code' => 'DIV-04', 'description' => 'Masonry, Roofing, Architectural Finishes & Painting', 'share' => 0.28],
            ['code' => 'DIV-05', 'description' => 'Electrical, Plumbing & Sanitary (MEPFS) Works', 'share' => 0.15],
        ];

        $boqBreakdown = array_map(function (array $row) use ($baseAmount): array {
            $row['amount'] = round($baseAmount * $row['share'], 2);

            return $row;
        }, $boqItems);

        return view('services.proposal', [
            'inquiry' => $inquiry,
            'totalAmount' => $baseAmount,
            'boqBreakdown' => $boqBreakdown,
        ]);
    }

    /**
     * Admin: Update inquiry status, quoted contract amount, ocular inspection date, and notes.
     */
    public function updateWorkflow(Request $request, ServiceInquiry $inquiry): RedirectResponse
    {
        abort_unless($request->user()?->isStaff(), 403);

        $validated = $request->validate([
            'status' => ['required', 'string', 'max:60'],
            'quoted_amount' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'inspection_date' => ['nullable', 'date'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->update([
            'status' => $validated['status'],
            'quoted_amount' => $validated['quoted_amount'] ?? $inquiry->quoted_amount,
            'inspection_date' => $validated['inspection_date'] ?? $inquiry->inspection_date,
            'admin_notes' => $validated['admin_notes'] ?? $inquiry->admin_notes,
        ]);

        $inquiry->ensureWorkflowInitialized();
        $inquiry->syncMilestoneAmounts();

        return redirect()->route('portal')->with('workflow_notice', "Updated workflow for Inquiry #INQ-{$inquiry->id}.");
    }

    /**
     * Client or Admin: Upload project paperwork (Lot Plan, BOQ/Contract PDF, Signed Contract, Progress Photo).
     */
    public function uploadDocument(Request $request, ServiceInquiry $inquiry): RedirectResponse
    {
        $this->authorizeInquiryAccess($inquiry);

        $validated = $request->validate([
            'doc_type' => ['required', 'string', Rule::in([
                'client_attachment',
                'boq_contract',
                'signed_contract',
                'permit',
                'progress_photo',
            ])],
            'title' => ['required', 'string', 'max:150'],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $path = $request->file('document')->store('project_documents', 'public');

        ProjectDocument::create([
            'service_inquiry_id' => $inquiry->id,
            'user_id' => $request->user()?->id,
            'doc_type' => $validated['doc_type'],
            'title' => $validated['title'],
            'file_path' => $path,
        ]);

        return redirect()->route('portal')->with('workflow_notice', "Document \"{$validated['title']}\" uploaded to #INQ-{$inquiry->id}.");
    }

    /**
     * Client: Approve the issued quotation/BOQ and unlock Milestone 1 billing.
     */
    public function approveProposal(Request $request, ServiceInquiry $inquiry): RedirectResponse
    {
        $this->authorizeInquiryAccess($inquiry);

        $inquiry->ensureWorkflowInitialized();
        $inquiry->update([
            'client_approved_at' => now(),
            'status' => 'Contract Signed / Active Project',
        ]);

        $firstMilestone = $inquiry->milestones()->orderBy('sort_order')->first();
        if ($firstMilestone && $firstMilestone->status === 'pending') {
            $firstMilestone->update(['status' => 'billed']);
        }

        return redirect()->route('portal')->with('workflow_notice', "Proposal #INQ-{$inquiry->id} approved! Milestone 1 (Mobilization) is now ready for payment.");
    }

    /**
     * Client: Submit GCash or BDO Bank Transfer payment proof for a billed milestone.
     */
    public function submitMilestonePayment(Request $request, ProjectMilestone $milestone): RedirectResponse
    {
        $inquiry = $milestone->inquiry;
        $this->authorizeInquiryAccess($inquiry);

        $validated = $request->validate([
            'payment_method' => ['required', 'string', Rule::in(['gcash', 'bank_transfer'])],
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $proofPath = $request->file('payment_proof')->store('milestone_proofs', 'public');

        $milestone->update([
            'payment_method' => $validated['payment_method'],
            'payment_proof_path' => $proofPath,
            'status' => 'payment_submitted',
        ]);

        return redirect()->route('portal')->with('workflow_notice', "Payment proof submitted for {$milestone->title}.");
    }

    /**
     * Admin: Update milestone billing / verification status.
     */
    public function updateMilestoneStatus(Request $request, ProjectMilestone $milestone): RedirectResponse
    {
        abort_unless($request->user()?->isStaff(), 403);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['pending', 'billed', 'payment_submitted', 'paid', 'completed'])],
        ]);

        $paidAt = in_array($validated['status'], ['paid', 'completed'], true)
            ? ($milestone->paid_at ?? now())
            : null;

        $milestone->update([
            'status' => $validated['status'],
            'paid_at' => $paidAt,
        ]);

        return redirect()->route('portal')->with('workflow_notice', "Milestone \"{$milestone->title}\" marked as {$validated['status']}.");
    }

    /**
     * Admin: Update permit clearance status.
     */
    public function updatePermitStatus(Request $request, ProjectPermit $permit): RedirectResponse
    {
        abort_unless($request->user()?->isStaff(), 403);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['pending', 'submitted', 'approved'])],
        ]);

        $permit->update(['status' => $validated['status']]);

        return redirect()->route('portal')->with('workflow_notice', "Permit \"{$permit->permit_name}\" updated to {$validated['status']}.");
    }

    private function authorizeInquiryAccess(ServiceInquiry $inquiry, bool $allowSessionGuest = false): void
    {
        if ($allowSessionGuest && (int) session('last_inquiry_id') === (int) $inquiry->id) {
            return;
        }

        $user = auth()->user();
        abort_unless($user !== null, 403);

        $isOwner = $inquiry->user_id === $user->id
            || strcasecmp((string) $inquiry->client_email, (string) $user->email) === 0;

        abort_unless($isOwner || $user->isStaff(), 403);
    }
}
