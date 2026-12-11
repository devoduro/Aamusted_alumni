@extends('components.app-layout')

@section('title', 'Alumni Dues')
@section('subtitle', 'Set what members pay and how often they get a pay link')

@section('content')
@php $badge = ['paid' => 'bg-green-100 text-green-700', 'pending' => 'bg-gray-100 text-gray-700', 'awaiting' => 'bg-amber-100 text-amber-700', 'cancelled' => 'bg-red-100 text-red-700']; @endphp
<div class="space-y-6" x-data="{ editing: null, creating: false }">
    @if(session('success'))<div class="rounded-xl bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
    @unless($speso)<div class="rounded-xl bg-amber-50 p-3 text-sm text-amber-800">Speso is not configured: set <code>SPESO_API_KEY</code>, <code>SPESO_WEBHOOK_SECRET</code>, <code>SPESO_CALLBACK_URL</code> and <code>SMS_PROVIDER=speso</code> in .env so links can collect payments.</div>@endunless

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach([['Collected this month', 'GH₵ '.number_format($stats['collected_month'],2), 'text-green-600'], ['Collected overall', 'GH₵ '.number_format($stats['collected_total'],2), 'text-primary-600'], ['Outstanding', 'GH₵ '.number_format($stats['outstanding'],2).' ('.$stats['outstanding_count'].')', 'text-amber-600'], ['Collection rate', $stats['rate'].'%', 'text-blue-600']] as [$l,$v,$c])
            <div class="rounded-2xl bg-white p-4 shadow-sm"><p class="text-xs text-gray-500">{{ $l }}</p><p class="mt-1 break-words text-lg font-bold sm:text-xl {{ $c }}">{{ $v }}</p></div>
        @endforeach
    </div>

    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-lg font-semibold">Dues plans</h2>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.dues.paid') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50"><i class="fas fa-check-circle mr-1 text-green-600"></i>Paid members</a>
                <a href="{{ route('admin.dues.attempts') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50"><i class="fas fa-list mr-1 text-primary-600"></i>Payment attempts</a>
                <a href="{{ route('admin.dues.report') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50"><i class="fas fa-print mr-1"></i>Print report</a>
                <button type="button" @click="creating = !creating; editing = null" class="rounded-lg bg-primary-600 px-3 py-2 text-sm font-medium text-white hover:bg-primary-700"><i class="fas fa-plus mr-1"></i>New plan</button>
            </div>
        </div>

        <template x-if="creating"><div>@include('admin.dues._plan-form', ['plan' => null])</div></template>

        <div class="space-y-3">
            @forelse($plans as $plan)
                <div class="rounded-xl border border-gray-200 p-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-semibold">{{ $plan->name }} @unless($plan->is_active)<span class="ml-1 rounded bg-gray-100 px-2 py-0.5 text-xs text-gray-600">Inactive</span>@endunless</p>
                            <p class="text-sm text-gray-600">GH₵ {{ number_format((float)$plan->amount,2) }} per {{ $plan->cycle === 'monthly' ? 'month' : 'year' }} · link sent {{ strtolower(\App\Models\DuesPlan::FREQUENCIES[$plan->reminder_frequency]) }} by {{ collect([$plan->send_email ? 'email' : null, $plan->send_sms ? 'SMS' : null])->filter()->implode(' + ') }}</p>
                            <p class="text-xs text-gray-500">Next send: {{ $plan->next_send_on?->format('d M Y') ?? '—' }} · Last sent: {{ $plan->last_sent_at?->diffForHumans() ?? 'never' }} · {{ $plan->paid_count }} paid, {{ $plan->outstanding_count }} outstanding</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <form method="POST" action="{{ route('admin.dues.plans.send', $plan) }}" onsubmit="return confirm('Send the pay link to all targeted members now?')">@csrf
                                <button class="rounded-lg bg-green-600 px-3 py-2 text-sm text-white hover:bg-green-700" @disabled(! $plan->is_active)><i class="fas fa-paper-plane mr-1"></i>Send now</button></form>
                            <button type="button" @click="editing = editing === {{ $plan->id }} ? null : {{ $plan->id }}; creating = false" class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50">Edit</button>
                            <form method="POST" action="{{ route('admin.dues.plans.destroy', $plan) }}" onsubmit="return confirm('Delete this plan?')">@csrf @method('DELETE')
                                <button class="rounded-lg border border-red-200 px-3 py-2 text-sm text-red-600 hover:bg-red-50">Delete</button></form>
                        </div>
                    </div>
                    <div x-show="editing === {{ $plan->id }}" x-cloak class="mt-4 border-t pt-4">@include('admin.dues._plan-form', ['plan' => $plan])</div>
                </div>
            @empty
                <p class="rounded-xl bg-gray-50 p-6 text-center text-sm text-gray-500">No plans yet. Create one to set the amount and how often members get a pay link.</p>
            @endforelse
        </div>
    </div>

    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-6">
        <h2 class="mb-4 text-lg font-semibold">Invoices</h2>
        <form method="GET" class="mb-4 grid grid-cols-1 gap-2 sm:grid-cols-4">
            <input name="q" value="{{ request('q') }}" placeholder="Search name, phone, email" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm"><option value="">All statuses</option>@foreach(['pending','awaiting','paid','cancelled'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
            <select name="plan" class="rounded-lg border border-gray-300 px-3 py-2 text-sm"><option value="">All plans</option>@foreach($plans as $p)<option value="{{ $p->id }}" @selected(request('plan')==$p->id)>{{ $p->name }}</option>@endforeach</select>
            <button class="rounded-lg bg-gray-800 px-3 py-2 text-sm text-white">Filter</button>
        </form>
        <div class="-mx-4 overflow-x-auto sm:mx-0">
            <table class="min-w-full text-sm">
                <thead><tr class="border-b text-left text-xs uppercase text-gray-500"><th class="px-4 py-2">Member</th><th class="px-4 py-2">Plan / period</th><th class="px-4 py-2">Amount</th><th class="px-4 py-2">Status</th><th class="px-4 py-2">Last sent</th><th class="px-4 py-2"></th></tr></thead>
                <tbody>
                @forelse($invoices as $i)
                    <tr class="border-b last:border-0">
                        <td class="px-4 py-2"><p class="font-medium">{{ $i->member?->first_name }} {{ $i->member?->last_name }}</p><p class="text-xs text-gray-500">{{ $i->member?->phone ?: $i->member?->email }}</p></td>
                        <td class="px-4 py-2">{{ $i->plan?->name }}<p class="text-xs text-gray-500">{{ $i->period_label }}</p></td>
                        <td class="whitespace-nowrap px-4 py-2">GH₵ {{ number_format((float)$i->amount,2) }}</td>
                        <td class="px-4 py-2"><span class="rounded-full px-2 py-0.5 text-xs {{ $badge[$i->status] ?? '' }}">{{ ucfirst($i->status) }}</span>@if($i->last_error)<p class="max-w-[12rem] text-xs text-red-500">{{ $i->last_error }}</p>@endif</td>
                        <td class="whitespace-nowrap px-4 py-2 text-xs text-gray-500">{{ $i->last_sent_at?->diffForHumans() ?? 'not sent' }}</td>
                        <td class="whitespace-nowrap px-4 py-2 text-right">
                            @if(in_array($i->status, ['pending','awaiting']))
                                <form method="POST" action="{{ route('admin.dues.invoices.resend', $i) }}" class="inline">@csrf<button class="text-primary-600 hover:underline">Resend</button></form>
                                <form method="POST" action="{{ route('admin.dues.invoices.cancel', $i) }}" class="ml-2 inline" onsubmit="return confirm('Cancel this invoice?')">@csrf<button class="text-red-600 hover:underline">Cancel</button></form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No invoices yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $invoices->links() }}</div>
    </div>
</div>
@endsection
