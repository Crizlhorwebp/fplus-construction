@php
    $prefillArea = request()->query('area');
    $prefillStories = request()->query('stories');
    $prefillTier = request()->query('tier');
    $prefillBudget = request()->query('budget');

    $storiesLabel = match ((string) $prefillStories) {
        '1' => 'Single-Storey Bungalow',
        '2' => 'Two-Storey Modern Villa',
        '3' => 'Three-Storey Commercial',
        '4' => 'Four-Storey Multi-Family',
        default => null,
    };

    $tierLabel = match ((string) $prefillTier) {
        '1' => 'Standard Residential (₱12,000 / sq.m)',
        '2' => 'Semi-Commercial Finish (₱18,000 / sq.m)',
        '3' => 'High-End Luxury Turnkey (₱26,000 / sq.m)',
        default => null,
    };

    $prefillNotes = '';
    if ($prefillArea || $prefillBudget) {
        $parts = [];
        if ($prefillArea) {
            $parts[] = "Planned Floor Area: {$prefillArea} sq.m";
        }
        if ($storiesLabel) {
            $parts[] = "Classification: {$storiesLabel}";
        }
        if ($tierLabel) {
            $parts[] = "Finishing Tier: {$tierLabel}";
        }
        if ($prefillBudget && is_numeric($prefillBudget)) {
            $parts[] = 'Estimated BOQ Budget: ₱'.number_format((float) $prefillBudget);
        }
        $prefillNotes = implode("\n", $parts);
    }

    $services = [
        [
            'sku' => 'RSDTL-CONST',
            'category' => 'Turnkey Division',
            'title' => 'Residential Construction',
            'price' => 'Starts at ₱9,000.00 / sq.m',
            'desc' => 'Custom home building, structural framing, and turnkey residential architecture engineered for NSCP Zone 4 standards.',
        ],
        [
            'sku' => 'COM-CONST',
            'category' => 'Heavy Contracting',
            'title' => 'Commercial Building',
            'price' => 'Starts at ₱150,000.00',
            'desc' => 'Mid-rise commercial complexes, agricultural warehouses, retail fit-outs, and structural steel engineering.',
        ],
        [
            'sku' => 'REVO&REMOD-CONST',
            'category' => 'Reconstruction',
            'title' => 'Renovation & Remodeling',
            'price' => 'Starts at ₱450,000.00',
            'desc' => 'Full structural retrofitting, interior modernization, seismic strengthening, and heritage restoration.',
        ],
        [
            'sku' => 'ARCHI&CIVIL_WORKS',
            'category' => 'Civil Engineering',
            'title' => 'Architectural & Civil Works',
            'price' => 'Starts at ₱40,000.00',
            'desc' => 'Blueprint drafting, structural load analysis, site grading, soil preparation, and drainage infrastructure.',
        ],
        [
            'sku' => 'PROJ-MGMT',
            'category' => 'Project Management',
            'title' => 'Project Management & Quantity Surveying',
            'price' => 'Starts at ₱40,000.00',
            'desc' => 'End-to-end site supervision, Bill of Quantities auditing, procurement scheduling, and safety compliance.',
        ],
    ];
@endphp

<x-public-layout title="Turnkey Services & Quote Request — F+ Construction">
    <section class="max-w-[1600px] mx-auto px-[5vw] pt-32 pb-20 border-b border-[var(--brand-line)]">
        <div class="flex flex-wrap items-end justify-between gap-6 mb-12">
            <div>
                <div class="fx-table-sub">ARCHITECTURAL ENGINEERING &amp; GENERAL CONTRACTING</div>
                <h1 class="fx-display-title text-[clamp(2.4rem,5vw,4.5rem)] text-zinc-950">
                    Turnkey <span style="color: var(--brand-primary);">Construction</span> Services
                </h1>
                <p class="mt-3 max-w-2xl text-sm md:text-base text-zinc-600">
                    Licensed civil engineering, structural design, and turnkey execution from Barangay Ermita, Dumangas across Iloilo &amp; Panay.
                </p>
            </div>

            <a href="#quote-form" class="fx-pill-btn">Request Engineering Review &darr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-20">
            @foreach ($services as $service)
                <div class="border-2 border-zinc-900 bg-white p-6 flex flex-col justify-between shadow-[5px_5px_0px_#0F0F0F]">
                    <div>
                        <div class="flex items-center justify-between font-mono text-[11px] uppercase tracking-wider text-zinc-500">
                            <span>{{ $service['category'] }}</span>
                            <span>{{ $service['sku'] }}</span>
                        </div>
                        <h2 class="mt-3 text-xl font-extrabold text-zinc-950">{{ $service['title'] }}</h2>
                        <p class="mt-2 text-sm text-zinc-600 leading-relaxed">{{ $service['desc'] }}</p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-zinc-200 flex items-center justify-between">
                        <span class="font-mono text-sm font-bold text-[#E60000]">{{ $service['price'] }}</span>
                        <a href="#quote-form" class="font-mono text-xs font-bold uppercase hover:text-[#E60000]">Inquire &rarr;</a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Quote / Engineering Review Form Shell -->
        <div id="quote-form" class="border-2 border-zinc-900 bg-[#F2F1EC] p-6 md:p-10 shadow-[8px_8px_0px_#0F0F0F]">
            <div class="max-w-3xl">
                <div class="fx-table-sub">DIRECT ENGINEERING CONSULTATION</div>
                <h2 class="text-2xl md:text-3xl font-black tracking-tight text-zinc-950">
                    Request Engineering Review
                </h2>
                <p class="mt-2 text-sm text-zinc-600">
                    Submit your planned project specifications for a formal Bill of Quantities review by our Dumangas engineering team.
                </p>

                @if ($prefillArea || $prefillBudget)
                    <div class="mt-5 border-2 border-zinc-900 bg-white p-4 font-mono text-xs">
                        <div class="font-bold text-[#E60000] uppercase mb-1">Imported BOQ Estimator Parameters</div>
                        <div class="text-zinc-700 flex flex-wrap gap-x-6 gap-y-1">
                            @if ($prefillArea)
                                <span>Floor Area: <strong>{{ $prefillArea }} sq.m</strong></span>
                            @endif
                            @if ($storiesLabel)
                                <span>Type: <strong>{{ $storiesLabel }}</strong></span>
                            @endif
                            @if ($tierLabel)
                                <span>Tier: <strong>{{ $tierLabel }}</strong></span>
                            @endif
                            @if ($prefillBudget && is_numeric($prefillBudget))
                                <span>Est. Budget: <strong>&#8369;{{ number_format((float) $prefillBudget) }}</strong></span>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Member 4 Integration Hook: bind form action to route('inquiries.store') --}}
                <form method="POST" action="#quote-form" class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                    @csrf

                    <div>
                        <label for="full_name" class="block font-mono text-xs font-bold uppercase tracking-wider text-zinc-800">Full Name</label>
                        <input id="full_name" name="full_name" type="text" required value="{{ old('full_name', auth()->user()?->name) }}"
                               class="mt-1.5 w-full border-2 border-zinc-900 bg-white px-3.5 py-2.5 text-sm focus:border-[#E60000] focus:ring-0" />
                    </div>

                    <div>
                        <label for="email" class="block font-mono text-xs font-bold uppercase tracking-wider text-zinc-800">Email Address</label>
                        <input id="email" name="email" type="email" required value="{{ old('email', auth()->user()?->email) }}"
                               class="mt-1.5 w-full border-2 border-zinc-900 bg-white px-3.5 py-2.5 text-sm focus:border-[#E60000] focus:ring-0" />
                    </div>

                    <div>
                        <label for="phone" class="block font-mono text-xs font-bold uppercase tracking-wider text-zinc-800">Contact Number</label>
                        <input id="phone" name="phone" type="text" required value="{{ old('phone', auth()->user()?->phone) }}" placeholder="+63 918 933 8813"
                               class="mt-1.5 w-full border-2 border-zinc-900 bg-white px-3.5 py-2.5 text-sm focus:border-[#E60000] focus:ring-0" />
                    </div>

                    <div>
                        <label for="service_type" class="block font-mono text-xs font-bold uppercase tracking-wider text-zinc-800">Service Division</label>
                        <select id="service_type" name="service_type"
                                class="mt-1.5 w-full border-2 border-zinc-900 bg-white px-3.5 py-2.5 text-sm focus:border-[#E60000] focus:ring-0">
                            @foreach ($services as $service)
                                <option value="{{ $service['title'] }}">{{ $service['title'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <input type="hidden" name="floor_area_sqm" value="{{ $prefillArea }}" />
                    <input type="hidden" name="stories" value="{{ $prefillStories }}" />
                    <input type="hidden" name="finishing_tier" value="{{ $tierLabel }}" />
                    <input type="hidden" name="estimated_budget" value="{{ $prefillBudget }}" />

                    <div class="md:col-span-2">
                        <label for="project_details" class="block font-mono text-xs font-bold uppercase tracking-wider text-zinc-800">Project Scope &amp; Site Location</label>
                        <textarea id="project_details" name="project_details" rows="4" required
                                  class="mt-1.5 w-full border-2 border-zinc-900 bg-white px-3.5 py-2.5 text-sm focus:border-[#E60000] focus:ring-0"
                                  placeholder="Describe your site location, target timeline, and structural requirements...">{{ old('project_details', $prefillNotes) }}</textarea>
                    </div>

                    <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-4 pt-2">
                        <span class="font-mono text-[11px] text-zinc-500">
                            Form shell ready for <strong>Member 4</strong> (<code class="text-[#E60000]">InquiryController@store</code>).
                        </span>
                        <button type="submit" class="fx-pill-btn">
                            Submit Quote Request &rarr;
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-public-layout>
