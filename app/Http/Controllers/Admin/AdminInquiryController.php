<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminInquiryController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');

        $query = Inquiry::query()->latest();
        if (is_string($statusFilter) && in_array($statusFilter, Inquiry::STATUSES, true)) {
            $query->where('status', $statusFilter);
        }

        return view('admin.inquiries.index', [
            'inquiries' => $query->paginate(15)->withQueryString(),
            'statuses' => Inquiry::STATUSES,
            'activeStatus' => $statusFilter,
        ]);
    }

    public function update(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Inquiry::STATUSES)],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? $inquiry->admin_notes,
        ]);

        return redirect()
            ->route('admin.inquiries.index', array_filter([
                'status' => $request->input('status_filter'),
            ]))
            ->with('admin_success', sprintf('Inquiry #INQ-%04d updated to "%s".', $inquiry->id, $inquiry->status));
    }
}
