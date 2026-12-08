<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex,nofollow">
    <title>Pay alumni dues | USTED Alumni</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 text-gray-800 antialiased">
@php
    $st = $invoice->status;
    $submit = URL::signedRoute('dues.pay.submit', ['invoice' => $invoice->reference]);
    $statusUrl = URL::signedRoute('dues.pay.status', ['invoice' => $invoice->reference]);
@endphp
<main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-4 py-8">
    <div class="overflow-hidden rounded-2xl bg-white shadow-lg">
        <div class="px-6 py-5 text-white" style="background:#9E1C60">
            <p class="text-xs uppercase tracking-wider opacity-80">USTED Alumni Association</p>
            <h1 class="text-lg font-semibold">{{ $invoice->plan->name }}</h1>
        </div>
        <div class="space-y-5 p-6">
            <div>
                <p class="text-sm text-gray-500">For {{ $invoice->member->first_name }} {{ $invoice->member->last_name }} · {{ $invoice->period_label }}</p>
                <p class="mt-1 text-4xl font-bold" style="color:#9E1C60">GH₵ {{ number_format($invoice->payable, 2) }}</p>
            </div>

            @if($invoice->plan->is_activation && $st !== 'paid')
                <div class="rounded-lg p-3 text-sm" style="background:rgba(245,173,24,.15)">Pay the annual dues to <strong>activate your alumni account</strong>. You can also pay later from your dashboard after signing in.</div>
            @endif

            @if(session('pay_error'))
                <div class="rounded-lg bg-red-50 p-3 text-sm text-red-700" role="alert">{{ session('pay_error') }}</div>
            @endif

            @if($st === 'paid')
                <div class="rounded-xl bg-green-50 p-4 text-center">
                    <p class="text-lg font-semibold text-green-700">Payment received. Thank you!</p>
                    <p class="mt-1 text-sm text-green-700">Paid {{ $invoice->paid_at?->format('d M Y, H:i') }}. A receipt SMS has been sent.</p>
                    @if($invoice->plan->is_activation)<p class="mt-2 text-sm font-semibold text-green-800">Your account is now active.</p><a href="{{ route('login') }}" class="mt-3 inline-block rounded-lg px-5 py-2 text-sm font-semibold text-white" style="background:#9E1C60">Sign in</a>@endif
                </div>
            @elseif($st === 'cancelled')
                <div class="rounded-xl bg-gray-100 p-4 text-center text-sm text-gray-600">This invoice was cancelled. Please contact the alumni office.</div>
            @elseif($st === 'awaiting')
                <div id="waiting" class="rounded-xl bg-amber-50 p-4 text-center">
                    <div class="mx-auto mb-3 h-8 w-8 animate-spin rounded-full border-4 border-amber-300 border-t-transparent"></div>
                    <p class="font-semibold text-amber-800">Approve the prompt on your phone</p>
                    <p class="mt-1 text-sm text-amber-800">We sent a request to {{ $invoice->payment_mobile }}. Enter your Mobile Money PIN to finish. This page updates by itself.</p>
                </div>
                <form method="POST" action="{{ $submit }}" class="text-center">@csrf
                    <input type="hidden" name="momo_number" value="{{ $invoice->payment_mobile }}"><input type="hidden" name="network" value="{{ $invoice->payment_network }}">
                    <button class="text-sm text-gray-500 underline">No prompt? Send it again</button>
                </form>
                <script>
                (function () {
                    var n = 0, t = setInterval(function () {
                        if (++n > 90) { clearInterval(t); return; }
                        fetch(@json($statusUrl), {headers: {'Accept': 'application/json'}}).then(function (r) { return r.json(); })
                            .then(function (d) { if (d.state !== 'awaiting') { clearInterval(t); location.reload(); } }).catch(function () {});
                    }, 4000);
                })();
                </script>
            @elseif(! $enabled)
                <div class="rounded-xl bg-gray-100 p-4 text-sm text-gray-600">Online payment is temporarily unavailable. Please try again later or contact the alumni office.</div>
            @else
                <form method="POST" action="{{ $submit }}" class="space-y-4" novalidate>@csrf
                    <div>
                        <label for="network" class="mb-1 block text-sm font-medium">Mobile money network</label>
                        <select id="network" name="network" required class="w-full rounded-lg border border-gray-300 px-3 py-3 text-base focus:border-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-200">
                            @foreach($networks as $code => $label)
                                <option value="{{ $code }}" @selected(old('network', $invoice->payment_network) === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('network')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="momo" class="mb-1 block text-sm font-medium">Mobile money number</label>
                        <input id="momo" name="momo_number" type="tel" inputmode="numeric" autocomplete="tel" required maxlength="13" placeholder="0241234567"
                               value="{{ old('momo_number', $invoice->payment_mobile ?: $invoice->member->phone) }}"
                               class="w-full rounded-lg border border-gray-300 px-3 py-3 text-base focus:border-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-200">
                        @error('momo_number')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="w-full rounded-xl px-4 py-3.5 text-base font-semibold text-white shadow active:scale-[.99]" style="background:#9E1C60">
                        Pay GH₵ {{ number_format($invoice->payable, 2) }}
                    </button>
                    <p class="text-center text-xs text-gray-500">You will get a prompt on your phone to approve. Payments are processed securely by Speso.</p>
                </form>
            @endif
        </div>
    </div>
</main>
</body>
</html>
