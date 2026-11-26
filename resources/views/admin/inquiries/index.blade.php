<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-mono uppercase tracking-wider text-red-600 font-semibold">
                    F+ Construction &middot; Admin Backoffice
                </p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Manage Inquiries &amp; Leads
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('admin.partials.nav')

            <!-- Status Filter -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.inquiries.index') }}"
                   class="px-3 py-1.5 rounded-full text-xs font-semibold {{ !$activeStatus ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-200' }}">
                    All
                </a>
                @foreach ($statuses as $status)
                    <a href="{{ route('admin.inquiries.index', ['status' => $status]) }}"
                       class="px-3 py-1.5 rounded-full text-xs font-semibold {{ $activeStatus === $status ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-200' }}">
                        {{ $status }}
                    </a>
                @endforeach
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">ID / Date</th>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">Client</th>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">Service &amp; Estimate</th>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">Project Details</th>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">Status &amp; Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($inquiries as $inquiry)
                                <tr class="align-top">
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="font-mono font-semibold text-gray-900">#INQ-{{ str_pad((string) $inquiry->id, 4, '0', STR_PAD_LEFT) }}</div>
                                        <div class="text-xs text-gray-500">{{ $inquiry->created_at?->format('M j, Y g:i A') }}</div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="font-semibold text-gray-900">{{ $inquiry->client_name }}</div>
                                        <div class="text-xs text-gray-600">{{ $inquiry->client_email }}</div>
                                        <div class="text-xs text-gray-500">{{ $inquiry->client_phone }}</div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-800">
                                            {{ $inquiry->service_type }}
                                        </span>
                                        @if ($inquiry->floor_area || $inquiry->finish_tier || $inquiry->estimated_cost)
                                            <div class="mt-2 text-xs text-gray-700 space-y-0.5">
                                                @if ($inquiry->floor_area)
                                                    <div>Area: {{ number_format($inquiry->floor_area, 1) }} sq.m</div>
                                                @endif
                                                @if ($inquiry->finish_tier)
                                                    <div>Tier: {{ $inquiry->finish_tier }}</div>
                                                @endif
                                                @if ($inquiry->estimated_cost !== null)
                                                    <div class="font-semibold text-amber-700">Est: ₱{{ number_format($inquiry->estimated_cost, 2) }}</div>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 max-w-xs">
                                        <p class="text-xs text-gray-700 whitespace-pre-line">{{ $inquiry->project_details }}</p>
                                    </td>
                                    <td class="px-4 py-4 min-w-[240px]">
                                        <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}" class="space-y-2">
                                            @csrf
                                            @method('PATCH')
                                            @if ($activeStatus)
                                                <input type="hidden" name="status_filter" value="{{ $activeStatus }}">
                                            @endif
                                            <select name="status" class="w-full rounded-md border-gray-300 text-xs shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                                @foreach ($statuses as $statusOption)
                                                    <option value="{{ $statusOption }}" @selected($inquiry->status === $statusOption)>
                                                        {{ $statusOption }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input
                                                type="text"
                                                name="admin_notes"
                                                value="{{ $inquiry->admin_notes }}"
                                                placeholder="Internal notes..."
                                                class="w-full rounded-md border-gray-300 text-xs shadow-sm focus:border-amber-500 focus:ring-amber-500"
                                            />
                                            <button type="submit" class="inline-flex items-center rounded-md bg-gray-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-gray-800 transition">
                                                Save
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-gray-500">No inquiries found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($inquiries->hasPages())
                    <div class="px-4 py-3 border-t border-gray-100">
                        {{ $inquiries->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
