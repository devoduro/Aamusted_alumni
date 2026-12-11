@extends('components.app-layout')

@section('title', 'Members who have paid')
@section('subtitle', 'Annual dues and account activation payments received through Speso')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach([['Payments in this list', number_format($totals['count']), 'text-gray-900'], ['Amount received', 'GH₵ '.number_format($totals['sum'], 2), 'text-green-600'], ['Accounts activated', number_format($activated), 'text-primary-600'], ['Not yet activated', number_format($awaiting), 'text-amber-600']] as [$l, $v, $c])
            <div class="rounded-2xl bg-white p-4 shadow-sm"><p class="text-xs text-gray-500">{{ $l }}</p><p class="mt-1 text-xl font-bold {{ $c }}">{{ $v }}</p></div>
        @endforeach
    </div>

    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-semibold">Paid members</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.dues.index') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50"><i class="fas fa-arrow-left mr-1"></i>Dues</a>
                <a href="{{ route('admin.dues.attempts') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50"><i class="fas fa-list mr-1"></i>All attempts</a>
                <a href="{{ route('admin.dues.awaiting') }}" class="rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-sm text-amber-800 hover:bg-amber-100"><i class="fas fa-bell mr-1"></i>Awaiting activation ({{ number_format($awaiting) }})</a>
                <a href="{{ route('admin.dues.paid', array_merge(request()->query(), ['export' => 1])) }}" class="rounded-lg bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-900"><i class="fas fa-download mr-1"></i>Export CSV</a>
            </div>
        </div>

        <form method="GET" class="mb-4 flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Name, index number, phone or email" class="min-w-[14rem] flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <select name="type" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="">All dues payments</option>
                <option value="activation" @selected(request('type') === 'activation')>Account activation only</option>
            </select>
            <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm" title="Paid from">
            <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm" title="Paid to">
            <button class="rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white">Filter</button>
        </form>

        <div class="-mx-4 overflow-x-auto sm:mx-0">
            <table class="min-w-full text-sm">
                <thead><tr class="border-b text-left text-xs uppercase text-gray-500"><th class="px-4 py-2">Member</th><th class="px-4 py-2">Contact</th><th class="px-4 py-2">Plan / period</th><th class="px-4 py-2">Amount</th><th class="px-4 py-2">Paid on</th><th class="px-4 py-2">Reference</th><th class="px-4 py-2">Account</th></tr></thead>
                <tbody>
                @forelse($payments as $p)
                    <tr class="border-b last:border-0">
                        <td class="px-4 py-2"><a href="{{ $p->member ? route('members.show', $p->member) : '#' }}" class="font-medium hover:underline">{{ $p->member?->first_name }} {{ $p->member?->last_name }}</a><p class="text-xs text-gray-500">{{ $p->member?->student_id }}</p></td>
                        <td class="px-4 py-2 text-xs text-gray-600">{{ $p->member?->phone }}<br>{{ $p->member?->email }}</td>
                        <td class="px-4 py-2">{{ $p->plan?->name }}<p class="text-xs text-gray-500">{{ $p->period_label }}</p></td>
                        <td class="whitespace-nowrap px-4 py-2 font-semibold text-green-700">GH₵ {{ number_format((float) $p->amount, 2) }}</td>
                        <td class="whitespace-nowrap px-4 py-2 text-xs text-gray-600">{{ $p->paid_at?->format('d M Y, H:i') }}<p>{{ $p->payment_network ?: ($p->payment_reference === 'DUES-CREDIT' ? 'From credit' : '') }}</p></td>
                        <td class="px-4 py-2 text-xs text-gray-500">{{ $p->payment_reference }}</td>
                        <td class="px-4 py-2">@if($p->member?->activated_at)<span class="rounded-full bg-green-100 px-2 py-0.5 text-xs text-green-700">Active</span>@else<span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs text-gray-600">Not activated</span>@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No payments yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $payments->links() }}</div>
    </div>
</div>
@endsection
