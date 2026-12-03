<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(): View
    {
        return view('inquiry.index', [
            'serviceTypes' => Inquiry::SERVICE_TYPES,
            'finishTiers' => Inquiry::FINISH_TIERS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'client_email' => ['required', 'email', 'max:150'],
            'client_phone' => ['required', 'string', 'max:30'],
            'service_type' => ['required', 'string', Rule::in(Inquiry::SERVICE_TYPES)],
            'project_details' => ['required', 'string', 'min:10', 'max:5000'],
            'floor_area' => ['nullable', 'numeric', 'min:1', 'max:1000000'],
            'finish_tier' => ['nullable', 'string', Rule::in(array_keys(Inquiry::FINISH_TIERS))],
            'estimated_cost' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
        ], [
            'client_name.required' => 'Please enter your full name or company contact.',
            'client_email.required' => 'Please provide a valid email address for your quote.',
            'client_email.email' => 'Please enter a properly formatted email address.',
            'client_phone.required' => 'Please provide a contact phone or Viber number.',
            'service_type.required' => 'Please select a construction service type.',
            'service_type.in' => 'The selected construction service type is invalid.',
            'project_details.required' => 'Please describe your project scope, location, and timeline.',
            'project_details.min' => 'Please provide at least 10 characters of project details.',
            'floor_area.numeric' => 'Floor area must be a valid number in square meters.',
            'floor_area.min' => 'Floor area must be at least 1 sq.m.',
            'finish_tier.in' => 'Please select a valid finish tier (Standard, Deluxe, or Premium).',
        ]);

        $floorArea = isset($validated['floor_area']) ? (float) $validated['floor_area'] : null;
        $finishTier = $validated['finish_tier'] ?? null;
        $computedEstimate = Inquiry::calculateEstimate($floorArea, $finishTier);
        $estimatedCost = $computedEstimate ?? (isset($validated['estimated_cost']) ? (float) $validated['estimated_cost'] : null);

        $inquiry = Inquiry::create([
            'user_id' => $request->user()?->id,
            'client_name' => trim($validated['client_name']),
            'client_email' => trim($validated['client_email']),
            'client_phone' => trim($validated['client_phone']),
            'service_type' => $validated['service_type'],
            'project_details' => trim($validated['project_details']),
            'floor_area' => $floorArea,
            'finish_tier' => $finishTier,
            'estimated_cost' => $estimatedCost,
            'status' => 'New',
        ]);

        $this->sendConfirmationEmailIfConfigured($inquiry);

        $estimateNote = $inquiry->estimated_cost !== null
            ? ' Attached estimate: ₱'.number_format((float) $inquiry->estimated_cost, 2).'.'
            : '';

        return redirect()
            ->route('inquiry.index')
            ->with(
                'inquiry_success',
                sprintf(
                    'Thank you, %s! Your %s quote inquiry (#INQ-%04d) has been received.%s Our engineering team will contact you shortly.',
                    $inquiry->client_name,
                    $inquiry->service_type,
                    $inquiry->id,
                    $estimateNote
                )
            );
    }

    private function sendConfirmationEmailIfConfigured(Inquiry $inquiry): void
    {
        $mailer = (string) config('mail.default', 'log');
        if (in_array($mailer, ['log', 'array', ''], true)) {
            return;
        }

        try {
            $body = sprintf(
                "Hello %s,\n\nWe have received your %s quote inquiry (#INQ-%04d) at F+ Construction.\n%s\nProject Details:\n%s\n\nOur team will review your request and follow up within 1 business day.",
                $inquiry->client_name,
                $inquiry->service_type,
                $inquiry->id,
                $inquiry->estimated_cost !== null
                    ? 'Estimated Cost: PHP '.number_format((float) $inquiry->estimated_cost, 2)."\n"
                    : '',
                $inquiry->project_details
            );

            Mail::raw($body, function ($message) use ($inquiry): void {
                $message->to($inquiry->client_email, $inquiry->client_name)
                    ->subject(sprintf('F+ Construction Quote Inquiry #INQ-%04d Received', $inquiry->id));
            });
        } catch (\Throwable) {
            // Do not fail inquiry persistence if outbound mail transport is not available.
        }
    }
}
