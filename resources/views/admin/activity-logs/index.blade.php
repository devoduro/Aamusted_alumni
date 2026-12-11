@extends('components.app-layout')

@section('title', 'Activity Logs')
@section('subtitle', 'Sign-ins and actions by members and staff')

@section('content')
@php
    $actionBadge = fn ($a) => match ($a) {
        'login' => 'bg-green-100 text-green-700',
        'logout' => 'bg-gray-100 text-gray-600',
        'login_failed' => 'bg-red-100 text-red-700',
        default => 'bg-blue-100 text-blue-700',
    };
@endphp
<div class="space-y-6">
    @include('admin.activity-logs._tabs')

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach([['Events today', $stats['today'], 'text-gray-900'], ['Member sign-ins today', $stats['member_logins_today'], 'text-green-600'], ['Failed sign-ins today', $stats['failed_today'], 'text-red-600'], ['Members online (15 min)', $stats['members_online'], 'text-primary-600']] as [$l, $v, $c])
            <div class="rounded-2xl bg-white p-4 shadow-sm"><p class="text-xs text-gray-500">{{ $l }}</p><p class="mt-1 text-xl font-bold {{ $c }}">{{ number_format($v) }}</p></div>
        @endforeach
    </div>

    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-semibold">Activity</h2>
            <a href="{{ route('activity-logs.index', array_merge(request()->query(), ['export' => 1])) }}" class="rounded-lg bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-900"><i class="fas fa-download mr-1"></i>Export CSV</a>
        </div>

        <form method="GET" class="mb-4 flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Name, email, phone, IP or details" class="min-w-[14rem] flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <select name="who" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="">Everyone</option>
                <option value="members" @selected(request('who') === 'members')>Members</option>
                <option value="staff" @selected(request('who') === 'staff')>Staff / admins</option>
            </select>
            <select name="action" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="">All actions</option>
                @foreach($actions as $a)<option value="{{ $a }}" @selected(request('action') === $a)>{{ ucwords(str_replace('_', ' ', $a)) }}</option>@endforeach
            </select>
            <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm" title="From">
            <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm" title="To">
            <button class="rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white">Filter</button>
        </form>

        <div class="-mx-4 overflow-x-auto sm:mx-0">
            <table class="min-w-full text-sm">
                <thead><tr class="border-b text-left text-xs uppercase text-gray-500"><th class="px-4 py-2">When</th><th class="px-4 py-2">Who</th><th class="px-4 py-2">Action</th><th class="px-4 py-2">Details</th><th class="px-4 py-2">IP address</th></tr></thead>
                <tbody>
                @forelse($logs as $log)
                    @php $name = $names[$log->user_type][$log->user_id] ?? null; $isMember = $log->user_type === \App\Models\Member::class; @endphp
                    <tr class="border-b last:border-0 align-top">
                        <td class="whitespace-nowrap px-4 py-2 text-xs text-gray-600">{{ $log->created_at?->format('d M Y') }}<p>{{ $log->created_at?->format('H:i:s') }}</p></td>
                        <td class="px-4 py-2">
                            @if($name && $isMember)
                                <a href="{{ route('members.show', $log->user_id) }}" class="font-medium hover:underline">{{ $name }}</a>
                            @else
                                <span class="font-medium">{{ $name ?? ($log->user_id ? '#' . $log->user_id : 'Unknown') }}</span>
                            @endif
                            <p class="text-xs text-gray-500">{{ $isMember ? 'Member' : ($log->user_type === \App\Models\User::class ? 'Staff' : 'System') }}</p>
                        </td>
                        <td class="px-4 py-2"><span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $actionBadge($log->action) }}">{{ ucwords(str_replace('_', ' ', $log->action)) }}</span></td>
                        <td class="px-4 py-2 text-gray-700">{{ $log->description }}</td>
                        <td class="px-4 py-2 text-xs text-gray-500">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No activity in this list.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $logs->links() }}</div>
    </div>
</div>
@endsection
