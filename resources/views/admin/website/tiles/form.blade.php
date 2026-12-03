@extends('components.app-layout')
@section('title', $tile->exists ? 'Edit Tile' : 'New Tile')
@section('content')
<div class="mx-auto max-w-2xl px-4 py-6">
    <form method="POST" enctype="multipart/form-data" action="{{ $tile->exists ? route('admin.tiles.update', $tile) : route('admin.tiles.store') }}" class="space-y-5 rounded-2xl bg-white p-6 shadow">
        @csrf @if($tile->exists) @method('PUT') @endif
        @if($errors->any())<div class="rounded-xl bg-red-50 p-3 text-sm text-red-800">{{ $errors->first() }}</div>@endif
        <div><label class="mb-1 block text-sm font-semibold">Text on the tile</label><input name="title" required maxlength="80" value="{{ old('title', $tile->title) }}" class="w-full rounded-xl border-2 border-gray-200 px-4 py-2.5 focus:border-indigo-500 focus:outline-none"></div>
        <div><label class="mb-1 block text-sm font-semibold">Link</label><input name="url" required value="{{ old('url', $tile->url) }}" placeholder="/jobs or https://example.com" class="w-full rounded-xl border-2 border-gray-200 px-4 py-2.5 focus:border-indigo-500 focus:outline-none"><p class="mt-1 text-xs text-gray-500">A page on this site (starts with /) or a full https:// link.</p></div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div><label class="mb-1 block text-sm font-semibold">Background photo</label>@if($tile->image_url)<img src="{{ $tile->image_url }}" class="mb-2 h-20 rounded" alt="">@endif<input type="file" name="image" accept="image/*" class="block w-full text-sm"></div>
            <div><label class="mb-1 block text-sm font-semibold">Order</label><input type="number" name="sort_order" min="0" max="999" value="{{ old('sort_order', $tile->sort_order) }}" class="w-full rounded-xl border-2 border-gray-200 px-4 py-2.5"></div>
        </div>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $tile->is_active))> <span class="text-sm font-medium">Show on the home page</span></label>
        <div class="flex gap-3"><button class="rounded-xl bg-green-600 px-6 py-2.5 font-semibold text-white hover:bg-green-700">Save</button><a href="{{ route('admin.tiles.index') }}" class="rounded-xl bg-gray-100 px-6 py-2.5 font-semibold text-gray-700">Cancel</a></div>
    </form>
</div>
@endsection
