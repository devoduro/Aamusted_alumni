@extends('components.app-layout')

@section('title', 'Visitors Log')
@section('subtitle', 'Pages viewed by members, staff and guests')

@section('content')
@php $typeBadge = ['Member' => 'bg-green-100 text-green-700', 'Staff' => 'bg-blue-100 text-blue-700', 'Guest' => 'bg-gray-100 text-gray-600']; @endphp
<div class="space-y-6">
    @include('admin.activity-logs._tabs')

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach([['Page views today', $stats['views_today'], 'text-gray-900'], ['Unique visitors today', $stats['visitors_today'], 'text-primary-600'], ['Members who visited today', $stats['members_today'], 'text-green-600'], ['Online now (15 min)', $stats['online_now'], 'text-amber-600']] as [$l, $v, $c])
            <div class="rounded-2xl bg-white p-4 shadow-sm"><p class="text-xs text-gray-500">{{ $l }}</p><p class="mt-1 text-xl font-bold {{ $c }}">{{ number_format($v) }}</p></div>
        @endforeach
    </div>

    @if($topPages->isNotEmpty())
    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-6">
        <h2 class="mb-3 text-sm font-semibold text-gray-700">Most viewed pages (last 7 days)</h2>
        <div class="space-y-2">
            @php $max = max($topPages->max('views'), 1); @endphp
            @foreach($topPages as $p)
                <div class="flex items-center gap-3 text-sm">
                    <span class="w-64 truncate font-mono text-xs text-gray-700" title="{{ $p->path }}">{{ $p->path }}</span>
                    <div class="h-2 flex-1 rounded-full bg-gray-100"><div class="h-2 rounded-full bg-primary-500" style="width: {{ round($p->views / $max * 100) }}%"></div></div>
                    <span class="w-12 text-right text-xs text-gray-600">{{ number_format($p->views) }}</span>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-semibold">Page views</h2>
            <a href="{{ route('activity-logs.visitors', array_merge(request()->query(), ['export' => 1])) }}" class="rounded-lg bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-900"><i class="fas fa-download mr-1"></i>Export CSV</a>
        </div>

        <form method="GET" class="mb-4 flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Member name, email, phone, page or IP" class="min-w-[14rem] flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <select name="who" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="">Everyone</option>
                <option value="members" @selected(request('who') === 'members')>Members</option>
                <option value="guests" @selected(request('who') === 'guests')>Guests</option>
                <option value="staff" @selected(request('who') === 'staff')>Staff / admins</option>
            </select>
            <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm" title="From">
            <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm" title="To">
            @if(request('member'))<input type="hidden" name="member" value="{{ request('member') }}">@endif
            <button class="rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white">Filter</button>
            @if(request()->hasAny(['q', 'who', 'from', 'to', 'member']))<a href="{{ route('activity-logs.visitors') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">Clear</a>@endif
        </form>

        <div class="-mx-4 overflow-x-auto sm:mx-0">
            <table class="min-w-full text-sm">
                <thead><tr class="border-b text-left text-xs uppercase text-gray-500"><th class="px-4 py-2">When</th><th class="px-4 py-2">Visitor</th><th class="px-4 py-2">Page</th><th class="px-4 py-2">Came from</th><th class="px-4 py-2">Device</th><th class="px-4 py-2">IP address</th></tr></thead>
                <tbody>
                @forelse($visits as $v)
                    <tr class="border-b last:border-0 align-top">
                        <td class="whitespace-nowrap px-4 py-2 text-xs text-gray-600">{{ $v->created_at?->format('d M Y') }}<p>{{ $v->created_at?->format('H:i:s') }}</p></td>
                        <td class="px-4 py-2">
                            @if($v->member)
                                <a href="{{ route('activity-logs.visitors', ['member' => $v->member_id]) }}" class="font-medium hover:underline" title="Only this member's visits">{{ $v->member->first_name }} {{ $v->member->last_name }}</a>
                            @else
                                <span class="font-medium">{{ $v->user?->name ?? 'Guest' }}</span>
                            @endif
                            <p><span class="rounded-full px-2 py-0.5 text-xs {{ $typeBadge[$v->visitor_type] }}">{{ $v->visitor_type }}</span></p>
                        </td>
                        <td class="px-4 py-2 font-mono text-xs text-gray-700 break-all">{{ $v->path }}</td>
                        <td class="max-w-[14rem] truncate px-4 py-2 text-xs text-gray-500" title="{{ $v->referrer }}">{{ $v->referrer ? (parse_url($v->referrer, PHP_URL_HOST) === request()->getHost() ? parse_url($v->referrer, PHP_URL_PATH) : parse_url($v->referrer, PHP_URL_HOST)) : 'Direct' }}</td>
                        <td class="whitespace-nowrap px-4 py-2 text-xs text-gray-600">{{ $v->device }}</td>
                        <td class="px-4 py-2 text-xs text-gray-500">{{ $v->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No visits recorded in this list yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $visits->links() }}</div>
    </div>
</div>
@endsection
