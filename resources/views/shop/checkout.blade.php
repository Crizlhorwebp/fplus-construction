<x-public-layout title="Material Dispatch Checkout — F+ Construction">
    <section
        class="max-w-[1600px] mx-auto px-[5vw] pt-32 pb-24 border-b border-[var(--brand-line)]"
        x-data="{ paymentMethod: '{{ old('payment_method', 'cod') }}' }"
    >
        <div class="flex flex-wrap items-end justify-between gap-6 mb-10">
            <div>
                <div class="fx-table-sub">PANAY ISLAND DIRECT YARD DISPATCH</div>
                <h1 class="fx-display-title text-[clamp(2.4rem,5vw,4.2rem)] text-zinc-950">
                    Dispatch <span style="color: var(--brand-primary);">Checkout</span>
                </h1>
            </div>

            <a href="{{ route('cart.index') }}" class="fx-pill-btn secondary">&larr; Back to Cart</a>
        </div>

        @if ($errors->any())
            <div class="mb-8 border-2 border-zinc-900 bg-[#E60000] text-white p-5 shadow-[6px_6px_0px_#0F0F0F]">
                <p class="font-mono text-xs font-bold uppercase tracking-widest">Please review your dispatch details</p>
                <ul class="mt-2 list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            @csrf

            <!-- Left Column: Delivery & Payment Details -->
            <div class="lg:col-span-7 space-y-8">
                <!-- Delivery Information -->
                <div class="border-2 border-zinc-900 bg-white p-6 md:p-8 shadow-[6px_6px_0px_#0F0F0F]">
                    <div class="font-mono text-[11px] uppercase tracking-widest text-zinc-500">Step 01</div>
                    <h2 class="mt-1 text-2xl font-extrabold text-zinc-950">Site Delivery Details</h2>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="customer_name" class="block font-mono text-xs font-bold uppercase tracking-wider text-zinc-700 mb-2">
                                Recipient / Site Foreman Name *
                            </label>
                            <input
                                id="customer_name"
                                type="text"
                                name="customer_name"
                                value="{{ old('customer_name', auth()->user()?->name) }}"
                                required
                                class="w-full border-2 border-zinc-900 bg-[#FBFBF9] px-3.5 py-2.5 text-sm text-zinc-950 focus:outline-none focus:border-[#E60000]"
                            />
                        </div>

                        <div>
                            <label for="customer_phone" class="block font-mono text-xs font-bold uppercase tracking-wider text-zinc-700 mb-2">
                                Mobile / Contact Number *
                            </label>
                            <input
                                id="customer_phone"
                                type="text"
                                name="customer_phone"
                                value="{{ old('customer_phone', auth()->user()?->phone) }}"
                                placeholder="e.g. 0917 123 4567"
                                required
                                class="w-full border-2 border-zinc-900 bg-[#FBFBF9] px-3.5 py-2.5 font-mono text-sm text-zinc-950 focus:outline-none focus:border-[#E60000]"
                            />
                        </div>
                    </div>

                    <div class="mt-5">
                        <label for="delivery_province" class="block font-mono text-xs font-bold uppercase tracking-wider text-zinc-700 mb-2">
                            Panay Island Dispatch Province *
                        </label>
                        <select
                            id="delivery_province"
                            name="delivery_province"
                            required
                            class="w-full border-2 border-zinc-900 bg-[#FBFBF9] px-3.5 py-2.5 text-sm text-zinc-950 focus:outline-none focus:border-[#E60000]"
                        >
                            @foreach ($provinces as $province)
                                <option value="{{ $province }}" @selected(old('delivery_province', 'Iloilo') === $province)>
                                    {{ $province }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-5">
                        <label for="delivery_address" class="block font-mono text-xs font-bold uppercase tracking-wider text-zinc-700 mb-2">
                            Exact Site Street / Barangay / Municipality *
                        </label>
                        <textarea
                            id="delivery_address"
                            name="delivery_address"
                            rows="3"
                            required
                            placeholder="House/Lot No., Street, Barangay, Municipality/City"
                            class="w-full border-2 border-zinc-900 bg-[#FBFBF9] px-3.5 py-2.5 text-sm text-zinc-950 focus:outline-none focus:border-[#E60000]"
                        >{{ old('delivery_address', auth()->user()?->address) }}</textarea>
                    </div>

                    <div class="mt-5">
                        <label for="notes" class="block font-mono text-xs font-bold uppercase tracking-wider text-zinc-700 mb-2">
                            Drop-off / Gate Access Notes (Optional)
                        </label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="2"
                            placeholder="Truck access width, preferred delivery window, or landmark..."
                            class="w-full border-2 border-zinc-900 bg-[#FBFBF9] px-3.5 py-2.5 text-sm text-zinc-950 focus:outline-none focus:border-[#E60000]"
                        >{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="border-2 border-zinc-900 bg-white p-6 md:p-8 shadow-[6px_6px_0px_#0F0F0F]">
                    <div class="font-mono text-[11px] uppercase tracking-widest text-zinc-500">Step 02</div>
                    <h2 class="mt-1 text-2xl font-extrabold text-zinc-950">Payment Method</h2>

                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="cursor-pointer border-2 border-zinc-900 p-4 flex items-start gap-3 transition" :class="paymentMethod === 'cod' ? 'bg-zinc-900 text-white' : 'bg-[#FBFBF9] text-zinc-900'">
                            <input type="radio" name="payment_method" value="cod" x-model="paymentMethod" class="mt-1 accent-[#E60000]" />
                            <div>
                                <div class="font-mono text-xs font-bold uppercase">Cash on Delivery</div>
                                <div class="text-xs opacity-75 mt-1">Pay driver upon site arrival</div>
                            </div>
                        </label>

                        <label class="cursor-pointer border-2 border-zinc-900 p-4 flex items-start gap-3 transition" :class="paymentMethod === 'gcash' ? 'bg-zinc-900 text-white' : 'bg-[#FBFBF9] text-zinc-900'">
                            <input type="radio" name="payment_method" value="gcash" x-model="paymentMethod" class="mt-1 accent-[#E60000]" />
                            <div>
                                <div class="font-mono text-xs font-bold uppercase">GCash QR</div>
                                <div class="text-xs opacity-75 mt-1">Scan QR &amp; upload receipt</div>
                            </div>
                        </label>

                        <label class="cursor-pointer border-2 border-zinc-900 p-4 flex items-start gap-3 transition" :class="paymentMethod === 'bank_transfer' ? 'bg-zinc-900 text-white' : 'bg-[#FBFBF9] text-zinc-900'">
                            <input type="radio" name="payment_method" value="bank_transfer" x-model="paymentMethod" class="mt-1 accent-[#E60000]" />
                            <div>
                                <div class="font-mono text-xs font-bold uppercase">Bank Transfer</div>
                                <div class="text-xs opacity-75 mt-1">BDO / BPI deposit slip</div>
                            </div>
                        </label>
                    </div>

                    <!-- GCash QR Code Panel -->
                    <div x-show="paymentMethod === 'gcash'" x-transition class="mt-6 border-2 border-zinc-900 bg-[#F2F1EC] p-5 flex flex-col sm:flex-row items-center gap-5">
                        <div class="w-28 h-28 shrink-0 border-2 border-zinc-900 bg-white p-1.5">
                            <img src="{{ asset('assets/payments/gcash-qr.jpg') }}" alt="F+ Construction GCash QR Code" class="w-full h-full object-contain" />
                        </div>
                        <div class="text-sm text-zinc-700 space-y-2">
                            <p class="font-mono text-xs font-bold uppercase tracking-wider text-zinc-950">Scan GCash QR to Pay</p>
                            <p>Send the exact total amount of <strong class="font-mono text-[#E60000]">&#8369;{{ number_format($totalAmount, 2) }}</strong> and upload your transaction screenshot below for yard verification.</p>
                        </div>
                    </div>

                    <!-- Bank Transfer Details Panel -->
                    <div x-show="paymentMethod === 'bank_transfer'" x-transition style="display: none;" class="mt-6 border-2 border-zinc-900 bg-[#F2F1EC] p-5 text-sm text-zinc-700 space-y-1.5">
                        <p class="font-mono text-xs font-bold uppercase tracking-wider text-zinc-950">Bank Transfer Instructions</p>
                        <p><strong>Bank:</strong> BDO Unibank &mdash; Iloilo Branch</p>
                        <p><strong>Account Name:</strong> F+ Construction &amp; Supply</p>
                        <p><strong>Account Number:</strong> <span class="font-mono">0012-3456-7890</span></p>
                        <p class="pt-1 text-xs text-zinc-600">Upload a clear photo or screenshot of your transfer receipt below.</p>
                    </div>

                    <!-- Payment Proof Upload -->
                    <div x-show="paymentMethod === 'gcash' || paymentMethod === 'bank_transfer'" x-transition class="mt-5">
                        <label for="payment_proof" class="block font-mono text-xs font-bold uppercase tracking-wider text-zinc-700 mb-2">
                            Upload Payment Receipt / Screenshot *
                        </label>
                        <input
                            id="payment_proof"
                            type="file"
                            name="payment_proof"
                            accept="image/png,image/jpeg,image/webp"
                            class="w-full border-2 border-zinc-900 bg-[#FBFBF9] px-3 py-2 font-mono text-xs text-zinc-900 file:mr-4 file:border-0 file:bg-zinc-900 file:px-3 file:py-1.5 file:font-mono file:text-xs file:font-bold file:uppercase file:text-white hover:file:bg-[#E60000]"
                        />
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Order Summary -->
            <aside class="lg:col-span-5 border-2 border-zinc-900 bg-white p-6 md:p-8 shadow-[8px_8px_0px_#0F0F0F] lg:sticky lg:top-28">
                <div class="font-mono text-[11px] uppercase tracking-widest text-zinc-500">Order Review</div>
                <h2 class="mt-1 text-2xl font-extrabold text-zinc-950">Queued Materials ({{ $itemCount }})</h2>

                <div class="mt-6 divide-y divide-zinc-200 border-t border-b border-zinc-200">
                    @foreach ($items as $entry)
                        <div class="py-3.5 flex items-start justify-between gap-4 text-sm">
                            <div>
                                <div class="font-bold text-zinc-950">{{ $entry['product']->name }}</div>
                                <div class="font-mono text-xs text-zinc-500">
                                    {{ $entry['quantity'] }} &times; &#8369;{{ number_format($entry['unit_price'], 2) }} ({{ $entry['product']->unit }})
                                </div>
                            </div>
                            <div class="font-mono font-bold text-zinc-950 shrink-0">
                                &#8369;{{ number_format($entry['line_total'], 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <dl class="mt-5 space-y-2.5 font-mono text-sm">
                    <div class="flex items-center justify-between text-zinc-600">
                        <dt>Materials Subtotal</dt>
                        <dd class="font-bold text-zinc-950">&#8369;{{ number_format($subtotal, 2) }}</dd>
                    </div>
                    <div class="flex items-center justify-between text-zinc-600">
                        <dt>Panay Yard Dispatch Fee</dt>
                        <dd class="font-bold text-zinc-950">&#8369;{{ number_format($deliveryFee, 2) }}</dd>
                    </div>
                    <div class="pt-3 border-t border-zinc-200 flex items-baseline justify-between">
                        <dt class="text-xs font-bold uppercase tracking-wider text-zinc-700">Total Payable</dt>
                        <dd class="text-2xl font-black text-[#E60000]">&#8369;{{ number_format($totalAmount, 2) }}</dd>
                    </div>
                </dl>

                <button type="submit" class="mt-6 fx-pill-btn w-full justify-center">
                    Confirm &amp; Submit Dispatch Order &rarr;
                </button>
            </aside>
        </form>
    </section>
</x-public-layout>
