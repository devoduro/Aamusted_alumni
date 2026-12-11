@extends('member.layouts.app')

@section('title', 'Payment History')

@section('content')
@php
    $badge = ['successful' => 'bg-green-100 text-green-800', 'failed' => 'bg-red-100 text-red-800', 'pending' => 'bg-amber-100 text-amber-800'];
    $tabs = ['all' => 'All', 'successful' => 'Successful', 'failed' => 'Failed', 'pending' => 'Pending'];
@endphp
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Payment History</h1>
            <p class="text-sm text-gray-600 mt-1">Every payment you made or tried, including ones that did not go through.</p>
        </div>
        <a href="{{ route('member.dashboard') }}#donate-section" class="inline-flex items-center px-4 py-2 rounded-xl text-white text-sm font-semibold shadow" style="background:#9E1C60">
            <i class="fas fa-credit-card mr-2"></i>Pay Dues
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
            <div class="text-xs text-gray-500 uppercase tracking-wide">Total paid</div>
            <div class="text-xl font-bold text-gray-900 mt-1">GHS {{ number_format($totalPaid, 2) }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
            <div class="text-xs text-gray-500 uppercase tracking-wide">Successful</div>
            <div class="text-xl font-bold text-green-700 mt-1">{{ $counts['successful'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
            <div class="text-xs text-gray-500 uppercase tracking-wide">Failed</div>
            <div class="text-xl font-bold text-red-700 mt-1">{{ $counts['failed'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
            <div class="text-xs text-gray-500 uppercase tracking-wide">Pending</div>
            <div class="text-xl font-bold text-amber-700 mt-1">{{ $counts['pending'] }}</div>
        </div>
    </div>

    <div class="flex flex-wrap gap-2 mb-4">
        @foreach($tabs as $key => $label)
            <a href="{{ route('member.payments.history', $key === 'all' ? [] : ['status' => $key]) }}"
               class="px-3 py-1.5 rounded-full text-sm font-semibold {{ $filter === $key ? 'text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}"
               style="{{ $filter === $key ? 'background:#9E1C60' : '' }}">
                {{ $label }} <span class="opacity-75">({{ $counts[$key] }})</span>
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        @if($page->isEmpty())
            <div class="p-10 text-center text-gray-500">
                <i class="fas fa-receipt text-3xl mb-3 text-gray-300"></i>
                <p>No payments {{ $filter === 'all' ? 'yet' : 'in this list' }}.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-left">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Date</th>
                            <th class="px-4 py-3 font-semibold">Description</th>
                            <th class="px-4 py-3 font-semibold">Method</th>
                            <th class="px-4 py-3 font-semibold text-right">Amount (GHS)</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Receipt / Ref</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($page as $row)
                            <tr class="align-top">
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                                    {{ \Illuminate\Support\Carbon::parse($row['date'])->format('d M Y') }}
                                    <div class="text-xs text-gray-400">{{ \Illuminate\Support\Carbon::parse($row['date'])->format('g:i a') }}</div>
                                </td>
                                <td class="px-4 py-3 text-gray-900">
                                    {{ $row['description'] }}
                                    @if($row['note'])
                                        <div class="text-xs {{ $row['group'] === 'failed' ? 'text-red-600' : 'text-gray-500' }} mt-0.5">{{ $row['note'] }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-gray-700">{{ $row['method'] }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-gray-900">{{ number_format($row['amount'], 2) }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge[$row['group']] }}">{{ $row['label'] }}</span>
                                </td>
                                <td class="px-4 py-3 text-gray-600 font-mono text-xs">{{ $row['reference'] ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-gray-100">{{ $page->links() }}</div>
        @endif
    </div>
</div>
@endsection
