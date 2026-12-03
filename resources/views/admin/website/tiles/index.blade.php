@extends('components.app-layout')
@section('title', 'Home Page Tiles')
@section('subtitle', 'The big picture links at the top of the public home page')
@section('content')
<div class="mx-auto max-w-5xl px-4 py-6">
    @if(session('success'))<div class="mb-4 rounded-xl bg-green-50 p-3 text-green-800">{{ session('success') }}</div>@endif
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        @include('admin.website._tabs')
        <a href="{{ route('admin.tiles.create') }}" class="rounded-xl bg-green-600 px-5 py-2.5 font-semibold text-white hover:bg-green-700"><i class="fas fa-plus mr-2"></i>New tile</a>
    </div>
    <p class="mb-4 text-sm text-gray-600">Events on the home page come from <a href="{{ route('events.index') }}" class="font-semibold text-indigo-600">Events</a>: any <em>published</em> upcoming event appears there automatically.</p>
    <div class="overflow-hidden rounded-2xl bg-white shadow">
        @forelse($tiles as $t)
            <div class="flex items-center gap-4 border-b border-gray-100 p-4 last:border-0">
                <div class="h-16 w-24 shrink-0 overflow-hidden rounded bg-gray-100">@if($t->image_url)<img src="{{ $t->image_url }}" class="h-full w-full object-cover" alt="">@endif</div>
                <div class="min-w-0 flex-1"><p class="font-semibold">{{ $t->title }}</p><p class="truncate text-xs text-gray-500">{{ $t->url }} · order {{ $t->sort_order }} · <span class="{{ $t->is_active ? 'text-green-600' : 'text-amber-600' }}">{{ $t->is_active ? 'Shown' : 'Hidden' }}</span></p></div>
                <a href="{{ route('admin.tiles.edit', $t) }}" class="text-sm font-semibold text-indigo-600">Edit</a>
                <form method="POST" action="{{ route('admin.tiles.destroy', $t) }}" onsubmit="return confirm('Delete this tile?')">@csrf @method('DELETE')<button class="text-sm font-semibold text-red-600">Delete</button></form>
            </div>
        @empty
            <p class="p-8 text-center text-gray-500">No tiles yet.</p>
        @endforelse
    </div>
</div>
@endsection
