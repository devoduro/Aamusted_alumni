@extends('components.app-layout')
@section('title', $story->exists ? 'Edit Story' : 'New Story')
@section('content')
<div class="mx-auto max-w-3xl px-4 py-6">
    <form method="POST" enctype="multipart/form-data" action="{{ $story->exists ? route('admin.stories.update', $story) : route('admin.stories.store') }}" class="space-y-5 rounded-2xl bg-white p-6 shadow">
        @csrf @if($story->exists) @method('PUT') @endif
        @if($errors->any())<div class="rounded-xl bg-red-50 p-3 text-sm text-red-800">{{ $errors->first() }}</div>@endif
        <div><label class="mb-1 block text-sm font-semibold">Title</label><input name="title" required maxlength="200" value="{{ old('title', $story->title) }}" class="w-full rounded-xl border-2 border-gray-200 px-4 py-2.5 focus:border-indigo-500 focus:outline-none"></div>
        <div><label class="mb-1 block text-sm font-semibold">Short summary <span class="font-normal text-gray-500">(optional, shown on the home page)</span></label><textarea name="excerpt" rows="2" maxlength="500" class="w-full rounded-xl border-2 border-gray-200 px-4 py-2.5 focus:border-indigo-500 focus:outline-none">{{ old('excerpt', $story->excerpt) }}</textarea></div>
        <div><label class="mb-1 block text-sm font-semibold">Story</label><textarea name="body" rows="12" required class="w-full rounded-xl border-2 border-gray-200 px-4 py-2.5 focus:border-indigo-500 focus:outline-none">{{ old('body', $story->body) }}</textarea><p class="mt-1 text-xs text-gray-500">Leave a blank line between paragraphs.</p></div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div><label class="mb-1 block text-sm font-semibold">Photo</label>@if($story->image_url)<img src="{{ $story->image_url }}" class="mb-2 h-24 rounded" alt="">@endif<input type="file" name="image" accept="image/*" class="block w-full text-sm"></div>
            <div><label class="mb-1 block text-sm font-semibold">Publish date</label><input type="datetime-local" name="published_at" value="{{ old('published_at', optional($story->published_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border-2 border-gray-200 px-4 py-2.5"></div>
        </div>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $story->is_published))> <span class="text-sm font-medium">Published (uncheck to save as draft)</span></label>
        <div class="flex gap-3"><button class="rounded-xl bg-green-600 px-6 py-2.5 font-semibold text-white hover:bg-green-700">Save</button><a href="{{ route('admin.stories.index') }}" class="rounded-xl bg-gray-100 px-6 py-2.5 font-semibold text-gray-700">Cancel</a></div>
    </form>
</div>
@endsection
