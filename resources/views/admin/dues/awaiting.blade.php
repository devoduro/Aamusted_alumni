@extends('components.app-layout')

@section('title', 'Awaiting activation')
@section('subtitle', 'Members who have not paid the activation dues yet')

@section('content')
<div class="space-y-6">
    @foreach(['success' => 'green', 'error' => 'red'] as $k => $c)
        @if(session($k))<div class="rounded-lg bg-{{ $c }}-50 p-3 text-sm text-{{ $c }}-800">{{ session($k) }}</div>@endif
    @endforeach

    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-semibold">Awaiting activation <span class="text-sm font-normal text-gray-500">({{ number_format($members->total()) }} members, {{ number_format($withPhone) }} with a phone number)</span></h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.dues.paid') }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50"><i class="fas fa-arrow-left mr-1"></i>Paid members</a>
                <form method="POST" action="{{ route('admin.dues.awaiting.remind-all') }}" onsubmit="return confirm('Send an SMS reminder to every member with a phone number who has not activated (max 300, none reminded in the last 24 hours)?')">
                    @csrf
                    <button class="rounded-lg bg-primary-600 px-3 py-2 text-sm font-medium text-white"><i class="fas fa-sms mr-1"></i>Remind all</button>
                </form>
            </div>
        </div>

        <form method="GET" class="mb-4 flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Name, index number or phone" class="min-w-[14rem] flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <button class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white">Search</button>
        </form>

        <div class="-mx-4 overflow-x-auto sm:mx-0">
            <table class="min-w-full text-sm">
                <thead><tr class="border-b text-left text-xs uppercase text-gray-500"><th class="px-4 py-2">Member</th><th class="px-4 py-2">Phone</th><th class="px-4 py-2">Email</th><th class="px-4 py-2"></th></tr></thead>
                <tbody>
                @forelse($members as $m)
                    <tr class="border-b last:border-0">
                        <td class="px-4 py-2"><a href="{{ route('members.show', $m) }}" class="font-medium hover:underline">{{ $m->first_name }} {{ $m->last_name }}</a><p class="text-xs text-gray-500">{{ $m->student_id }}</p></td>
                        <td class="px-4 py-2 text-xs text-gray-600">{{ $m->phone ?: '—' }}</td>
                        <td class="px-4 py-2 text-xs text-gray-600">{{ $m->email ?: '—' }}</td>
                        <td class="px-4 py-2 text-right">
                            @if($m->phone)
                                <form method="POST" action="{{ route('admin.dues.awaiting.remind', $m) }}">@csrf
                                    <button class="rounded-lg border border-primary-300 px-3 py-1 text-xs text-primary-700 hover:bg-primary-50"><i class="fas fa-sms mr-1"></i>Send reminder</button>
                                </form>
                            @else
                                <span class="text-xs text-gray-400">No phone</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Everyone has activated.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $members->links() }}</div>
    </div>
</div>
@endsection
