@extends('components.app-layout')

@section('title', 'Payment attempts')
@section('subtitle', 'Every mobile money payment members started, successful and failed')

@section('content')
@php
    $badge = ['completed' => 'bg-green-100 text-green-700', 'failed' => 'bg-red-100 text-red-700', 'expired' => 'bg-gray-200 text-gray-700',
        'requested' => 'bg-amber-100 text-amber-700', 'awaiting' => 'bg-amber-100 text-amber-700', 'review' => 'bg-purple-100 text-purple-700'];
@endphp
<div class="space-y-6">
    @include('admin.activity-logs._tabs')

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-5">
        @foreach([['Attempts in this list', number_format($totals['all']), 'text-gray-900'], ['Successful', number_format($totals['successful']), 'text-green-600'], ['Failed / not completed', number_format($totals['failed']), 'text-red-600'], ['Pending', number_format($totals['pending']), 'text-amber-600'], ['Amount received', 'GH₵ '.number_format($totals['received'], 2), 'text-green-700']] as [$l, $v, $c])
            <div class="rounded-2xl bg-white p-4 shadow-sm"><p class="text-xs text-gray-500">{{ $l }}</p><p class="mt-1 text-xl font-bold {{ $c }}">{{ $v }}</p></div>
        @endforeach
    </div>

    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-semibold">Payment attempts</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.dues.index') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50"><i class="fas fa-arrow-left mr-1"></i>Dues</a>
                <a href="{{ route('admin.dues.attempts', array_merge(request()->query(), ['export' => 1])) }}" class="rounded-lg bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-900"><i class="fas fa-download mr-1"></i>Export CSV</a>
            </div>
        </div>

        <form method="GET" class="mb-4 flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Name, index number, phone, MoMo number or reference" class="min-w-[14rem] flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="">All results</option>
                <option value="successful" @selected(request('status') === 'successful')>Successful</option>
                <option value="failed" @selected(request('status') === 'failed')>Failed / not completed</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            </select>
            <select name="kind" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="">Dues and advance</option>
                <option value="dues" @selected(request('kind') === 'dues')>Dues invoices</option>
                <option value="advance" @selected(request('kind') === 'advance')>Paid in advance</option>
            </select>
            <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm" title="From">
            <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm" title="To">
            @if(request('member'))<input type="hidden" name="member" value="{{ request('member') }}">@endif
            <button class="rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white">Filter</button>
            @if(request()->hasAny(['q', 'status', 'kind', 'from', 'to', 'member']))<a href="{{ route('admin.dues.attempts') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">Clear</a>@endif
        </form>

        <div class="-mx-4 overflow-x-auto sm:mx-0">
            <table class="min-w-full text-sm">
                <thead><tr class="border-b text-left text-xs uppercase text-gray-500"><th class="px-4 py-2">When</th><th class="px-4 py-2">Member</th><th class="px-4 py-2">Paid for</th><th class="px-4 py-2">Amount</th><th class="px-4 py-2">MoMo</th><th class="px-4 py-2">Result</th><th class="px-4 py-2">Reference</th></tr></thead>
                <tbody>
                @forelse($attempts as $a)
                    <tr class="border-b last:border-0 align-top">
                        <td class="whitespace-nowrap px-4 py-2 text-xs text-gray-600">{{ $a->created_at?->format('d M Y') }}<p>{{ $a->created_at?->format('H:i:s') }}</p></td>
                        <td class="px-4 py-2">
                            @if($a->member)
                                <a href="{{ route('admin.dues.attempts', ['member' => $a->member_id]) }}" class="font-medium hover:underline" title="Only this member's attempts">{{ $a->member->first_name }} {{ $a->member->last_name }}</a>
                                <p class="text-xs text-gray-500">{{ $a->member->student_id }} · {{ $a->member->phone }}</p>
                            @else
                                <span class="text-gray-500">Member #{{ $a->member_id }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $a->description }}<p class="text-xs text-gray-500">{{ $a->kind === 'advance' ? 'Paid in advance' : 'Dues invoice' }}</p></td>
                        <td class="whitespace-nowrap px-4 py-2 font-semibold {{ $a->status === 'completed' ? 'text-green-700' : 'text-gray-800' }}">GH₵ {{ number_format((float) $a->amount, 2) }}</td>
                        <td class="whitespace-nowrap px-4 py-2 text-xs text-gray-600">{{ $a->network }}<p>{{ $a->mobile }}</p></td>
                        <td class="px-4 py-2">
                            <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $badge[$a->status] ?? 'bg-gray-100 text-gray-600' }}">{{ $a->status_label }}</span>
                            @if($a->failure_reason)<p class="mt-1 max-w-xs text-xs {{ in_array($a->status, ['failed', 'expired']) ? 'text-red-600' : 'text-gray-500' }}">{{ $a->failure_reason }}</p>@endif
                        </td>
                        <td class="px-4 py-2 text-xs text-gray-500">
                            @if($a->payment?->receipt_number)<p>Receipt {{ $a->payment->receipt_number }}</p>@endif
                            @if($a->speso_reference)<p>{{ $a->speso_reference }}</p>@endif
                            <p class="font-mono text-[11px] text-gray-400">{{ $a->order_id }}</p>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No payment attempts in this list.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $attempts->links() }}</div>
    </div>
</div>
@endsection
