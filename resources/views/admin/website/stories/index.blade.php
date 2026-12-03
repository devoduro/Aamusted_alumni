@extends('components.app-layout')
@section('title', 'Website Stories')
@section('subtitle', 'Stories shown on the public home page')
@section('content')
<div class="mx-auto max-w-6xl px-4 py-6">
    @if(session('success'))<div class="mb-4 rounded-xl bg-green-50 p-3 text-green-800">{{ session('success') }}</div>@endif
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        @include('admin.website._tabs')
        <a href="{{ route('admin.stories.create') }}" class="rounded-xl bg-green-600 px-5 py-2.5 font-semibold text-white hover:bg-green-700"><i class="fas fa-plus mr-2"></i>New story</a>
    </div>
    <div class="overflow-hidden rounded-2xl bg-white shadow">
        @forelse($stories as $s)
            <div class="flex items-center gap-4 border-b border-gray-100 p-4 last:border-0">
                <div class="h-16 w-24 shrink-0 overflow-hidden rounded bg-gray-100">@if($s->image_url)<img src="{{ $s->image_url }}" class="h-full w-full object-cover" alt="">@endif</div>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-semibold">{{ $s->title }}</p>
                    <p class="text-xs text-gray-500">{{ optional($s->published_at)->format('d M Y') }} · <span class="{{ $s->is_published ? 'text-green-600' : 'text-amber-600' }}">{{ $s->is_published ? 'Published' : 'Draft' }}</span></p>
                </div>
                <a href="{{ route('stories.show', $s) }}" target="_blank" class="text-sm text-gray-500 hover:text-gray-800">View</a>
                <a href="{{ route('admin.stories.edit', $s) }}" class="text-sm font-semibold text-indigo-600">Edit</a>
                <form method="POST" action="{{ route('admin.stories.destroy', $s) }}" onsubmit="return confirm('Delete this story?')">@csrf @method('DELETE')<button class="text-sm font-semibold text-red-600">Delete</button></form>
            </div>
        @empty
            <p class="p-8 text-center text-gray-500">No stories yet. Add the first one.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $stories->links() }}</div>
</div>
@endsection
