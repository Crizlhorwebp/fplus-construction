<x-public-layout title="Order Confirmation {{ $order->order_number }} — F+ Construction">
    <section class="max-w-[1100px] mx-auto px-[5vw] pt-32 pb-24">
        <div class="border-2 border-zinc-900 bg-white p-8 md:p-12 shadow-[8px_8px_0px_#0F0F0F]">
            <div class="flex flex-wrap items-start justify-between gap-4 pb-6 border-b-2 border-zinc-900">
                <div>
                    <div class="fx-table-sub">DISPATCH REQUISITION CONFIRMED</div>
                    <h1 class="mt-1 text-3xl md:text-4xl font-black tracking-tight text-zinc-950">
                        Order <span class="font-mono text-[#E60000]">{{ $order->order_number }}</span>
                    </h1>
                    <p class="mt-2 text-sm text-zinc-600">
                        Submitted on {{ $order->created_at->format('M d, Y \a\t h:i A') }}
                    </p>
                </div>

                <span class="border-2 border-zinc-900 bg-[#F2F1EC] px-3.5 py-1.5 font-mono text-xs font-bold uppercase tracking-wider text-zinc-950">
                    Status: {{ strtoupper($order->status) }}
                </span>
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <div class="border border-zinc-300 bg-[#FBFBF9] p-5">
                    <div class="font-mono text-[11px] uppercase tracking-widest text-zinc-500">Delivery Recipient</div>
                    <p class="mt-2 font-bold text-zinc-950">{{ $order->customer_name }}</p>
                    <p class="font-mono text-xs text-zinc-600 mt-1">{{ $order->customer_phone }}</p>
                    <p class="mt-2 text-zinc-700 leading-relaxed">{{ $order->delivery_address }}</p>
                    @if ($order->notes)
                        <p class="mt-2 text-xs font-mono text-zinc-500">Note: {{ $order->notes }}</p>
                    @endif
                </div>

                <div class="border border-zinc-300 bg-[#FBFBF9] p-5">
                    <div class="font-mono text-[11px] uppercase tracking-widest text-zinc-500">Payment Summary</div>
                    <p class="mt-2 font-bold text-zinc-950 uppercase font-mono">
                        Method: {{ str_replace('_', ' ', $order->payment_method) }}
                    </p>
                    <dl class="mt-3 space-y-1.5 font-mono text-xs">
                        <div class="flex justify-between text-zinc-600">
                            <dt>Subtotal</dt>
                            <dd>&#8369;{{ number_format((float) $order->subtotal, 2) }}</dd>
                        </div>
                        <div class="flex justify-between text-zinc-600">
                            <dt>Dispatch Fee</dt>
                            <dd>&#8369;{{ number_format((float) $order->delivery_fee, 2) }}</dd>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-zinc-300 text-sm font-black text-[#E60000]">
                            <dt>Total Amount</dt>
                            <dd>&#8369;{{ number_format((float) $order->total_amount, 2) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="mt-8">
                <h2 class="font-mono text-xs font-bold uppercase tracking-widest text-zinc-700 mb-3">Dispatched Items</h2>
                <div class="border-2 border-zinc-900 divide-y divide-zinc-200">
                    @foreach ($order->items as $item)
                        <div class="p-4 flex items-center justify-between gap-4 text-sm">
                            <div>
                                <div class="font-bold text-zinc-950">{{ $item->product_name }}</div>
                                <div class="font-mono text-xs text-zinc-500">
                                    {{ $item->quantity }} &times; &#8369;{{ number_format((float) $item->unit_price, 2) }} ({{ $item->unit }})
                                </div>
                            </div>
                            <div class="font-mono font-bold text-zinc-950">
                                &#8369;{{ number_format((float) $item->line_total, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('shop.index') }}" class="fx-pill-btn">
                    Continue Browsing Materials &rarr;
                </a>
                <a href="{{ route('home') }}" class="fx-pill-btn secondary">
                    Return Home
                </a>
            </div>
        </div>
    </section>
</x-public-layout>
