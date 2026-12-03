@extends('components.app-layout')

@section('title', 'SMS Credits')
@section('subtitle', 'Manage your SMS credit balance and purchase more credits')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-gradient-to-r from-green-600 to-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                <i class="fas fa-credit-card text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent">SMS Credits</h1>
            <p class="text-gray-600 text-lg mt-2">Manage your SMS credit balance and top up when needed</p>
        </div>

        <!-- Credit Balance Card -->
        <div class="bg-gradient-to-r from-green-600 to-emerald-600 rounded-3xl shadow-2xl p-8 mb-8 text-white">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-center md:text-left mb-6 md:mb-0">
                    <h2 class="text-2xl font-bold mb-2">Current Balance</h2>
                    <div class="text-5xl font-bold mb-2">{{ number_format($userCredit->credits) }}</div>
                    <p class="text-green-100">SMS Credits Available</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#packages" 
                       class="inline-flex items-center px-6 py-3 bg-white text-green-600 font-semibold rounded-2xl hover:bg-gray-50 transition-all duration-300 shadow-lg hover:shadow-xl">
                        <i class="fas fa-plus mr-2"></i>
                        Buy Credits
                    </a>
                    <a href="{{ route('message.credits.transactions') }}" 
                       class="inline-flex items-center px-6 py-3 bg-green-500 text-white font-semibold rounded-2xl hover:bg-green-400 transition-all duration-300 shadow-lg hover:shadow-xl border-2 border-white/20">
                        <i class="fas fa-history mr-2"></i>
                        Transaction History
                    </a>
                </div>
            </div>
        </div>

        @if(auth()->user()->role === 'admin')
        <!-- Speso sender ID + SMS wallet (admin) -->
        <div id="senderPanel" class="mb-8 rounded-3xl border border-white/30 bg-white/80 p-6 shadow-xl backdrop-blur-xl">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl font-bold text-gray-900"><i class="fas fa-id-badge mr-2 text-green-600"></i>Sender ID &amp; Speso SMS wallet</h2>
                <div class="rounded-xl bg-green-50 px-4 py-2 text-sm text-green-800">SMS wallet: <strong id="smsWallet">…</strong></div>
            </div>
            <p id="senderNote" class="mb-3 text-sm text-gray-600">Texts show this name as the sender. A sender ID must be <strong>approved</strong> by Speso before it works.</p>
            <div id="senderList" class="mb-4 flex flex-wrap gap-2 text-sm"></div>
            <form id="senderForm" class="flex flex-col gap-3 sm:flex-row">
                <input name="sender_id" maxlength="11" required placeholder="e.g. USTEDALUMNI (max 11)" class="flex-1 rounded-xl border-2 border-gray-200 px-4 py-2.5 focus:border-green-500 focus:outline-none">
                <button class="rounded-xl bg-green-600 px-5 py-2.5 font-semibold text-white hover:bg-green-700">Register sender ID</button>
            </form>
            <p id="senderMsg" class="mt-3 hidden text-sm"></p>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Purchase link -->
            <div id="packages" class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white/30 p-8 scroll-mt-6">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-2xl flex items-center justify-center shadow-lg mr-4">
                        <i class="fas fa-link text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Buy SMS Credits</h2>
                        <p class="text-gray-500 text-sm">Pay any amount through a secure Speso link</p>
                    </div>
                </div>

                <p class="text-gray-700">You get <strong>{{ rtrim(rtrim(number_format(config('services.speso.credits_per_ghs', 10), 2), '0'), '.') }} credits for every GHS 1</strong>. Open the link, choose your amount and pay with mobile money. Credits are added to your balance automatically once the payment completes.</p>

                <div class="mt-6">
                    <button type="button" id="getLinkBtn" class="inline-flex w-full items-center justify-center rounded-2xl bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-3.5 font-semibold text-white shadow-lg transition hover:from-green-700 hover:to-emerald-700 disabled:opacity-60 sm:w-auto">
                        <i class="fas fa-link mr-2"></i><span>Get purchase link</span>
                    </button>
                </div>

                <div id="linkBox" class="mt-5 hidden rounded-2xl border border-green-200 bg-green-50 p-4">
                    <p class="mb-2 text-sm font-semibold text-green-900">Your purchase link</p>
                    <input id="linkUrl" readonly class="w-full rounded-xl border border-green-200 bg-white px-3 py-2 font-mono text-sm text-gray-800">
                    <div class="mt-3 flex flex-wrap gap-2">
                        <a id="linkOpen" href="#" target="_blank" rel="noopener" class="inline-flex items-center rounded-xl bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700"><i class="fas fa-external-link-alt mr-2"></i>Open &amp; pay</a>
                        <button type="button" id="linkCopy" class="inline-flex items-center rounded-xl bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50"><i class="fas fa-copy mr-2"></i>Copy link</button>
                    </div>
                </div>
                <p id="linkMsg" class="mt-4 hidden rounded-xl bg-red-50 p-3 text-sm text-red-800"></p>

                <div class="mt-6 p-4 bg-blue-50 rounded-2xl border border-blue-200">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                        <p class="text-sm text-blue-700">Works with MTN MoMo, Telecel Cash and AirtelTigo Money. Refresh this page after paying to see your new balance.</p>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white/30 p-8">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg mr-4">
                            <i class="fas fa-receipt text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Recent Transactions</h2>
                            <p class="text-gray-500 text-sm">Your latest credit activities</p>
                        </div>
                    </div>
                    <a href="{{ route('message.credits.transactions') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        View All
                    </a>
                </div>

                <div class="space-y-4">
                    @forelse($recentTransactions as $transaction)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center mr-3
                                    {{ $transaction->type === 'purchase' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                    <i class="fas fa-{{ $transaction->type === 'purchase' ? 'plus' : 'minus' }}"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $transaction->description }}</p>
                                    <p class="text-sm text-gray-500">{{ $transaction->created_at->format('M d, Y g:i A') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold {{ $transaction->type === 'purchase' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $transaction->type === 'purchase' ? '+' : '-' }}{{ number_format(abs($transaction->credits)) }}
                                </p>
                                @if($transaction->amount)
                                    <p class="text-sm text-gray-500">GHS {{ number_format($transaction->amount, 2) }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-receipt text-gray-400 text-2xl"></i>
                            </div>
                            <p class="text-gray-500">No transactions yet</p>
                            <p class="text-sm text-gray-400">Your credit activities will appear here</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Usage Statistics -->
        <div class="mt-8 bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white/30 p-8">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl flex items-center justify-center shadow-lg mr-4">
                    <i class="fas fa-chart-bar text-white text-lg"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Usage Overview</h2>
                    <p class="text-gray-500 text-sm">Your SMS credit usage patterns</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="text-center p-4 bg-blue-50 rounded-2xl">
                    <div class="text-2xl font-bold text-blue-600">{{ number_format($userCredit->credits) }}</div>
                    <div class="text-sm text-blue-800 font-medium">Available Credits</div>
                </div>
                <div class="text-center p-4 bg-green-50 rounded-2xl">
                    <div class="text-2xl font-bold text-green-600">
                        {{ $recentTransactions->where('type', 'purchase')->sum('credits') }}
                    </div>
                    <div class="text-sm text-green-800 font-medium">Credits Purchased</div>
                </div>
                <div class="text-center p-4 bg-red-50 rounded-2xl">
                    <div class="text-2xl font-bold text-red-600">
                        {{ abs($recentTransactions->where('type', 'usage')->sum('credits')) }}
                    </div>
                    <div class="text-sm text-red-800 font-medium">Credits Used</div>
                </div>
                <div class="text-center p-4 bg-purple-50 rounded-2xl">
                    <div class="text-2xl font-bold text-purple-600">
                        GHS {{ number_format($recentTransactions->where('type', 'purchase')->sum('amount'), 2) }}
                    </div>
                    <div class="text-sm text-purple-800 font-medium">Total Spent</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const btn = document.getElementById('getLinkBtn');
    const msg = document.getElementById('linkMsg');
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    btn.addEventListener('click', async () => {
        btn.disabled = true; msg.classList.add('hidden');
        try {
            const r = await fetch('{{ route("message.credits.link") }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } });
            const d = await r.json();
            if (!d.status) { msg.textContent = d.message || 'Could not get the link.'; msg.classList.remove('hidden'); return; }
            document.getElementById('linkUrl').value = d.url;
            document.getElementById('linkOpen').href = d.url;
            document.getElementById('linkBox').classList.remove('hidden');
        } catch (e) {
            msg.textContent = 'A network error occurred. Please try again.'; msg.classList.remove('hidden');
        } finally { btn.disabled = false; }
    });
    document.getElementById('linkCopy').addEventListener('click', function () {
        navigator.clipboard.writeText(document.getElementById('linkUrl').value).then(() => {
            this.innerHTML = '<i class="fas fa-check mr-2"></i>Copied'; setTimeout(() => this.innerHTML = '<i class="fas fa-copy mr-2"></i>Copy link', 2000);
        });
    });
})();

@if(auth()->user()->role === 'admin')
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const esc = t => String(t).replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
    const colors = { approved: 'bg-green-100 text-green-800', pending: 'bg-yellow-100 text-yellow-800', rejected: 'bg-red-100 text-red-800' };
    async function load() {
        const d = await (await fetch('{{ route("message.credits.sender-ids") }}', { headers: { Accept: 'application/json' } })).json();
        const note = document.getElementById('senderNote');
        if (!d.configured) { note.textContent = 'Speso is not configured. Set SPESO_API_KEY in .env.'; return; }
        if (d.error) note.textContent = 'Could not reach Speso: ' + d.error;
        document.getElementById('smsWallet').textContent = d.wallet ? d.wallet.currency + ' ' + Number(d.wallet.balance).toFixed(2) : 'unavailable';
        document.getElementById('senderList').innerHTML = d.sender_ids.length
            ? d.sender_ids.map(s => `<span class="rounded-full px-3 py-1 ${colors[s.status] || 'bg-gray-100'}">${esc(s.sender_id)}: ${esc(s.status)}${s.sender_id === d.current ? ' (in use)' : ''}</span>`).join('')
            : '<span class="text-gray-500">No sender IDs registered yet.</span>';
    }
    document.getElementById('senderForm').addEventListener('submit', async e => {
        e.preventDefault();
        const m = document.getElementById('senderMsg');
        const r = await fetch('{{ route("message.credits.sender-ids.store") }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' }, body: new FormData(e.target) });
        const d = await r.json();
        m.className = 'mt-3 text-sm ' + (d.status ? 'text-green-700' : 'text-red-700');
        m.textContent = d.status ? (d.message + ' Set SPESO_SMS_SENDER_ID=' + d.sender_id + ' in .env once it is approved.') : (d.message || Object.values(d.errors || {}).flat()[0] || 'Failed.');
        if (d.status) { e.target.reset(); load(); }
    });
    load();
})();
@endif
</script>
@endsection
