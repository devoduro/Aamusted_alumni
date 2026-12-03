{{-- A member's dues: what they have been billed (with a Pay button), their credit, and recent payments. Needs $member. --}}
@php
    $duesOpen = \App\Models\DuesInvoice::where('member_id', $member->id)->outstanding()->with('plan')->orderBy('due_date')->get();
    $duesPaid = \App\Models\DuesInvoice::where('member_id', $member->id)->where('status', 'paid')->with('plan')->latest('paid_at')->limit(5)->get();
@endphp
<section id="my-dues" class="mb-8 overflow-hidden rounded-2xl bg-white shadow-lg" style="border:1px solid rgba(158,28,96,.15)">
    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5" style="background:linear-gradient(135deg,#9E1C60,#7d1650)">
        <h2 class="flex items-center text-xl font-bold text-white"><i class="fas fa-file-invoice-dollar mr-3" style="color:#F5AD18"></i>My Dues</h2>
        <span class="rounded-full bg-white/15 px-4 py-1.5 text-sm font-semibold text-white ring-1 ring-white/30">Dues credit: GH₵{{ number_format((float) $member->dues_credit, 2) }}</span>
    </div>

    <div class="p-6">
        @forelse($duesOpen as $inv)
            <div class="mb-3 flex flex-col gap-3 rounded-xl p-4 sm:flex-row sm:items-center sm:justify-between" style="background:rgba(245,173,24,.1); border:1px solid rgba(245,173,24,.45)">
                <div>
                    <p class="font-bold text-gray-900">{{ $inv->plan?->name ?? 'Alumni dues' }} &middot; {{ $inv->period_label }}</p>
                    <p class="text-sm text-gray-600">
                        Invoice {{ strtoupper(substr($inv->reference, 0, 8)) }}
                        @if($inv->due_date) &middot; due {{ $inv->due_date->format('j M Y') }}@endif
                        @if($inv->due_date && $inv->due_date->isPast()) <span class="ml-1 rounded bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-700">Overdue</span>@endif
                        @if((float) $inv->credit_applied > 0) &middot; GH₵{{ number_format((float) $inv->credit_applied, 2) }} paid from credit @endif
                    </p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-2xl font-extrabold" style="color:#9E1C60">GH₵{{ number_format($inv->payable, 2) }}</span>
                    <a href="{{ $inv->payUrl() }}" class="rounded-xl px-6 py-3 font-bold text-white shadow transition hover:opacity-90" style="background:#9E1C60"><i class="fas fa-mobile-alt mr-2"></i>Pay now</a>
                </div>
            </div>
        @empty
            <div class="flex items-center gap-4 rounded-xl bg-green-50 p-4 text-green-800">
                <i class="fas fa-check-circle text-2xl"></i>
                <div><p class="font-bold">You have no unpaid dues.</p><p class="text-sm">New dues will appear here when you are billed. You can also <a href="#donate-section" class="font-semibold underline">pay in advance</a>.</p></div>
            </div>
        @endforelse

        @if($duesPaid->isNotEmpty())
            <h3 class="mb-3 mt-6 text-sm font-bold uppercase tracking-wide text-gray-500">Recent payments</h3>
            <div class="divide-y divide-gray-100 rounded-xl border border-gray-100">
                @foreach($duesPaid as $inv)
                    <div class="flex items-center justify-between px-4 py-3 text-sm">
                        <span class="font-semibold text-gray-800">{{ $inv->plan?->name ?? 'Alumni dues' }} &middot; {{ $inv->period_label }}</span>
                        <span class="text-gray-500">{{ $inv->paid_at?->format('j M Y') }}</span>
                        <span class="font-bold text-green-700">GH₵{{ number_format((float) $inv->amount, 2) }} <i class="fas fa-check-circle ml-1"></i></span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
