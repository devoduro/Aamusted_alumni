@extends('components.app-layout')

@section('title', 'Password Reset History')
@section('subtitle', 'Who had their password reset, when, and how they were notified')

@section('content')
<div class="rounded-2xl bg-white p-4 shadow-sm sm:p-6">
    <form method="GET" class="mb-4 grid grid-cols-1 gap-2 sm:grid-cols-4">
        <select name="reset_type" class="rounded-lg border border-gray-300 px-3 py-2 text-sm"><option value="">All types</option>@foreach(['individual','bulk'] as $t)<option value="{{ $t }}" @selected(request('reset_type')===$t)>{{ ucfirst($t) }}</option>@endforeach</select>
        <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
        <input type="date" name="end_date" value="{{ request('end_date') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
        <button class="rounded-lg bg-gray-800 px-3 py-2 text-sm text-white">Filter</button>
    </form>
    <div class="-mx-4 overflow-x-auto sm:mx-0"><table class="min-w-full text-sm">
        <thead><tr class="border-b text-left text-xs uppercase text-gray-500"><th class="px-4 py-2">When</th><th class="px-4 py-2">Member</th><th class="px-4 py-2">Type</th><th class="px-4 py-2">Sent by</th><th class="px-4 py-2">Notes</th></tr></thead>
        <tbody>@forelse($resets as $r)
            <tr class="border-b last:border-0"><td class="whitespace-nowrap px-4 py-2">{{ $r->created_at->format('d M Y H:i') }}</td>
            <td class="px-4 py-2">{{ $r->member?->first_name }} {{ $r->member?->last_name }}</td><td class="px-4 py-2">{{ ucfirst($r->reset_type) }}</td>
            <td class="px-4 py-2">{{ collect([$r->email_sent ? 'Email' : null, $r->sms_sent ? 'SMS' : null])->filter()->implode(' + ') ?: 'Not delivered' }}</td><td class="px-4 py-2">{{ $r->notes }}</td></tr>
        @empty<tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No resets yet.</td></tr>@endforelse</tbody>
    </table></div>
    <div class="mt-4">{{ $resets->links() }}</div>
</div>
@endsection
