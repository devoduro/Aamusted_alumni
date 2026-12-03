@extends('components.app-layout')

@section('title', 'Yearly Report & KPIs')
@section('subtitle', 'Members, payments and finances for ' . $year)

@push('styles')
<style>@media print { aside, header, .no-print { display:none !important; } main { padding:0 !important; } body { background:#fff !important; } .card { box-shadow:none !important; border:1px solid #e5e7eb; break-inside:avoid; } canvas { max-height:220px; } }</style>
@endpush

@php
    $ghs = fn ($v) => 'GH₵ ' . number_format((float) $v, 2);
    $delta = function ($now, $prev) {
        if ($now === null || $prev === null) return null;
        if ($prev == 0) return $now == 0 ? ['flat', '0%'] : ['up', 'new'];
        $d = round(($now - $prev) / abs($prev) * 100, 1);
        return [$d > 0 ? 'up' : ($d < 0 ? 'down' : 'flat'), ($d > 0 ? '+' : '') . $d . '%'];
    };
    $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
@endphp

@section('content')
<div class="space-y-6">
    <form method="GET" class="no-print flex flex-wrap items-end gap-2">
        <label class="text-sm">Year
            <select name="year" onchange="this.form.submit()" class="ml-1 rounded-lg border border-gray-300 px-3 py-2">@foreach($years as $y)<option value="{{ $y }}" @selected($y == $year)>{{ $y }}</option>@endforeach</select>
        </label>
        <button type="button" onclick="window.print()" class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white"><i class="fas fa-print mr-1"></i>Print / save PDF</button>
        <a href="{{ route('admin.dues.report', ['from' => $year.'-01-01', 'to' => $year.'-12-31']) }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">Member-by-member dues report</a>
    </form>
    <p class="hidden print:block text-sm text-gray-600">AAMUSTED Alumni Association · Yearly report {{ $year }} · printed {{ now()->format('d M Y H:i') }}</p>

    {{-- Indicators --}}
    <section>
        <h2 class="mb-3 text-lg font-semibold">Performance indicators <span class="text-sm font-normal text-gray-500">(arrows compare with {{ $prev }})</span></h2>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($kpis as $k)
                @php $d = $delta($k['now'], $k['prev']); @endphp
                <div class="card rounded-2xl bg-white p-4 shadow-sm {{ ($k['warn'] ?? false) ? 'ring-1 ring-amber-300' : '' }}">
                    <p class="text-xs uppercase tracking-wide text-gray-500">{{ $k['label'] }}</p>
                    <p class="mt-1 break-words text-2xl font-bold text-gray-900">{{ $k['value'] }}</p>
                    <p class="mt-1 text-xs text-gray-500">{{ $k['hint'] }}</p>
                    @if($d)<p class="mt-1 text-xs font-semibold {{ $d[0] === 'up' ? 'text-green-600' : ($d[0] === 'down' ? 'text-red-600' : 'text-gray-500') }}">{{ $d[0] === 'up' ? '▲' : ($d[0] === 'down' ? '▼' : '■') }} {{ $d[1] }} vs {{ $prev }}</p>@endif
                    @if($k['warn'] ?? false)<p class="mt-1 text-xs font-semibold text-amber-600">Needs attention</p>@endif
                </div>
            @endforeach
        </div>
    </section>

    {{-- Members --}}
    <section class="card rounded-2xl bg-white p-4 shadow-sm sm:p-6">
        <h2 class="mb-4 text-lg font-semibold"><i class="fas fa-users mr-2 text-primary-600"></i>Members report</h2>
        <div class="grid gap-6 lg:grid-cols-2">
            <div><p class="mb-2 text-sm font-medium text-gray-600">New registrations per month, {{ $year }}</p><canvas id="cMembers" height="170"></canvas></div>
            <div><p class="mb-2 text-sm font-medium text-gray-600">Registrations by year</p><canvas id="cByYear" height="170"></canvas></div>
        </div>
        <div class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
            @foreach([['Top faculties', $members['by_faculty']], ['Chapters', $members['by_chapter']], ['Graduation year (latest 10)', $members['by_grad']], ['Gender', $members['by_gender']]] as [$title, $rows])
                <div><p class="mb-2 text-sm font-semibold">{{ $title }}</p>
                    <table class="w-full text-sm">@forelse($rows as $label => $n)<tr class="border-b last:border-0"><td class="py-1.5 pr-2 break-words">{{ ucfirst((string) $label) }}</td><td class="py-1.5 text-right font-medium">{{ number_format($n) }}</td></tr>@empty<tr><td class="py-2 text-gray-500">No data</td></tr>@endforelse</table></div>
            @endforeach
        </div>
        <p class="mt-4 text-xs text-gray-500">{{ number_format($members['total']) }} members in total, {{ number_format($members['active']) }} active, {{ number_format($members['with_photo']) }} with a profile photo.</p>
    </section>

    {{-- Payments --}}
    <section class="card rounded-2xl bg-white p-4 shadow-sm sm:p-6">
        <h2 class="mb-4 text-lg font-semibold"><i class="fas fa-coins mr-2 text-green-600"></i>Payments report</h2>
        <div class="mb-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach([['Dues', $payments['dues'], $payments['dues_prev']], ['Other member payments', $payments['other'], $payments['other_prev']], ['Donations', $payments['donations'], $payments['donations_prev']], ['Outstanding dues', $payments['outstanding'], null]] as [$l, $v, $pv])
                @php $d = $delta($pv === null ? null : $v, $pv); @endphp
                <div class="rounded-xl bg-gray-50 p-3"><p class="text-xs text-gray-500">{{ $l }}</p><p class="break-words text-lg font-bold">{{ $ghs($v) }}</p>@if($d)<p class="text-xs {{ $d[0] === 'down' ? 'text-red-600' : 'text-green-600' }}">{{ $d[1] }} vs {{ $prev }}</p>@endif</div>
            @endforeach
        </div>
        <p class="mb-2 text-sm font-medium text-gray-600">Receipts per month, {{ $year }}</p><canvas id="cPay" height="120"></canvas>
        <div class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
            <div><p class="mb-2 text-sm font-semibold">By method</p><table class="w-full text-sm">@forelse($payments['by_method'] as $r)<tr class="border-b last:border-0"><td class="py-1.5">{{ ucfirst(str_replace('_',' ',$r->payment_method)) }}</td><td class="py-1.5 text-right">{{ $ghs($r->t) }}</td></tr>@empty<tr><td class="py-2 text-gray-500">No payments</td></tr>@endforelse</table></div>
            <div><p class="mb-2 text-sm font-semibold">By type</p><table class="w-full text-sm">@forelse($payments['by_type'] as $r)<tr class="border-b last:border-0"><td class="py-1.5">{{ ucfirst(str_replace('_',' ',$r->payment_type)) }}</td><td class="py-1.5 text-right">{{ $ghs($r->t) }}</td></tr>@empty<tr><td class="py-2 text-gray-500">No payments</td></tr>@endforelse</table></div>
            <div><p class="mb-2 text-sm font-semibold">Dues by plan (pay links)</p><table class="w-full text-sm">@forelse($payments['by_plan'] as $r)<tr class="border-b last:border-0"><td class="py-1.5">{{ $r->name }} <span class="text-xs text-gray-500">×{{ $r->n }}</span></td><td class="py-1.5 text-right">{{ $ghs($r->t) }}</td></tr>@empty<tr><td class="py-2 text-gray-500">No pay-link payments</td></tr>@endforelse</table></div>
            <div><p class="mb-2 text-sm font-semibold">Top contributors</p><table class="w-full text-sm">@forelse($payments['top_payers'] as $r)<tr class="border-b last:border-0"><td class="py-1.5">{{ $r->name }}</td><td class="py-1.5 text-right">{{ $ghs($r->t) }}</td></tr>@empty<tr><td class="py-2 text-gray-500">No payments</td></tr>@endforelse</table></div>
        </div>
    </section>

    {{-- Finance --}}
    <section class="card rounded-2xl bg-white p-4 shadow-sm sm:p-6">
        <h2 class="mb-4 text-lg font-semibold"><i class="fas fa-balance-scale mr-2 text-blue-600"></i>Financial report <span class="text-sm font-normal text-gray-500">(approved ledger entries)</span></h2>
        <div class="mb-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach([['Income', $finance['income'], $finance['income_prev'], 'text-green-700'], ['Expenses', $finance['expense'], $finance['expense_prev'], 'text-red-700'], ['Net', $finance['net'], $finance['income_prev'] - $finance['expense_prev'], $finance['net'] < 0 ? 'text-red-700' : 'text-blue-700']] as [$l, $v, $pv, $c])
                @php $d = $delta($v, $pv); @endphp
                <div class="rounded-xl bg-gray-50 p-3"><p class="text-xs text-gray-500">{{ $l }}</p><p class="break-words text-lg font-bold {{ $c }}">{{ $ghs($v) }}</p>@if($d)<p class="text-xs text-gray-500">{{ $d[1] }} vs {{ $prev }}</p>@endif</div>
            @endforeach
            <div class="rounded-xl bg-gray-50 p-3"><p class="text-xs text-gray-500">Awaiting approval</p><p class="text-lg font-bold">{{ $finance['pending'] }}</p><p class="text-xs text-gray-500">not counted above</p></div>
        </div>
        <p class="mb-2 text-sm font-medium text-gray-600">Income vs expenses per month, {{ $year }}</p><canvas id="cFin" height="120"></canvas>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            @foreach([['Income by category', $finance['income_by_cat']], ['Expenses by category', $finance['expense_by_cat']]] as [$t, $rows])
                <div><p class="mb-2 text-sm font-semibold">{{ $t }}</p><table class="w-full text-sm">@forelse($rows as $r)<tr class="border-b last:border-0"><td class="py-1.5">{{ $r->name }}</td><td class="py-1.5 text-right">{{ $ghs($r->t) }}</td></tr>@empty<tr><td class="py-2 text-gray-500">No entries</td></tr>@endforelse</table></div>
            @endforeach
        </div>
    </section>

    {{-- Engagement --}}
    <section class="card rounded-2xl bg-white p-4 shadow-sm sm:p-6">
        <h2 class="mb-4 text-lg font-semibold"><i class="fas fa-handshake mr-2 text-orange-600"></i>Engagement</h2>
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-5">
            @foreach([['Jobs posted', $engagement['jobs'], $engagement['jobs_prev']], ['Applications', $engagement['applications'], null], ['Mentorships started', $engagement['mentorships'], $engagement['mentorships_prev']], ['Active mentorships', $engagement['mentorships_active'], null], ['Willing mentors', $engagement['mentors'], null]] as [$l, $v, $pv])
                @php $d = $delta($pv === null ? null : $v, $pv); @endphp
                <div class="rounded-xl bg-gray-50 p-3"><p class="text-xs text-gray-500">{{ $l }}</p><p class="text-lg font-bold">{{ number_format($v) }}</p>@if($d)<p class="text-xs text-gray-500">{{ $d[1] }} vs {{ $prev }}</p>@endif</div>
            @endforeach
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
(function () {
    if (typeof Chart === 'undefined') return;
    const M = @json($months), brand = '#9E1C60', gold = '#F5AD18', green = '#16a34a', red = '#dc2626', blue = '#2563eb';
    const bar = (id, labels, sets, stacked) => { const el = document.getElementById(id); if (!el) return; new Chart(el, { type: 'bar', data: { labels, datasets: sets }, options: { responsive: true, plugins: { legend: { display: sets.length > 1 } }, scales: { x: { stacked: !!stacked }, y: { stacked: !!stacked, beginAtZero: true } } } }); };
    bar('cMembers', M, [{ label: 'New members', data: @json($members['monthly']), backgroundColor: brand }]);
    bar('cByYear', @json(array_map('strval', array_keys($members['by_year']))), [{ label: 'Registrations', data: @json(array_values($members['by_year'])), backgroundColor: gold }]);
    bar('cPay', M, [{ label: 'Dues', data: @json($payments['monthly_dues']), backgroundColor: brand }, { label: 'Other payments', data: @json($payments['monthly_other']), backgroundColor: gold }, { label: 'Donations', data: @json($payments['monthly_donations']), backgroundColor: green }], true);
    bar('cFin', M, [{ label: 'Income', data: @json($finance['monthly_income']), backgroundColor: green }, { label: 'Expenses', data: @json($finance['monthly_expense']), backgroundColor: red }]);
})();
</script>
@endpush
