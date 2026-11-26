<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>

            <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                Role: {{ auth()->user()->role?->label() ?? 'Client' }}
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Welcome back, {{ auth()->user()->name }}
                            </h3>
                            <p class="text-sm text-gray-600">
                                {{ __("You're logged in!") }}
                            </p>
                        </div>

                        <a href="{{ route('portal') }}"
                           class="inline-flex items-center px-4 py-2 bg-amber-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-700 transition">
                            Open Client Portal &rarr;
                        </a>

                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition">
                                Open Admin Portal &rarr;
                            </a>
                        @endif
                    </div>

                    <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-gray-100 text-sm">
                        <div>
                            <dt class="text-xs font-mono uppercase text-gray-500">Email</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ auth()->user()->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-mono uppercase text-gray-500">Company</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ auth()->user()->company_name ?? 'Individual Client' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-mono uppercase text-gray-500">Contact Number</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ auth()->user()->phone ?? 'Not provided' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
