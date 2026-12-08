{{-- Shown to a signed-in member whose account is not active yet. Needs $member. --}}
@if(! $member->isActivated())
    @php $fee = \App\Models\DuesPlan::activationFee(); @endphp
    <div class="mb-6 overflow-hidden rounded-2xl shadow-lg" style="background:linear-gradient(135deg,#9E1C60,#7d1650)">
        <div class="flex flex-col items-start gap-4 p-6 text-white sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full" style="background:#F5AD18"><i class="fas fa-bolt text-xl"></i></span>
                <div>
                    <h3 class="text-lg font-extrabold">Activate your account</h3>
                    <p class="mt-1 text-sm text-white/85">Pay the annual dues of <strong>GH₵{{ number_format($fee, 2) }}</strong> with Mobile Money to activate your membership. You can keep your profile up to date in the meantime.</p>
                </div>
            </div>
            <form method="POST" action="{{ route('member.activation.pay') }}" class="shrink-0">
                @csrf
                <button type="submit" class="rounded-xl px-6 py-3 font-bold text-gray-900 shadow transition hover:opacity-90" style="background:#F5AD18"><i class="fas fa-mobile-alt mr-2"></i>Pay GH₵{{ number_format($fee, 0) }} &amp; activate</button>
            </form>
        </div>
    </div>
@endif
