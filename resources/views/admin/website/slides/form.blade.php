@extends('components.app-layout')
@section('title', $slide->exists ? 'Edit Slide' : 'New Slide')
@section('content')
<div class="mx-auto max-w-2xl px-4 py-6">
    <form method="POST" enctype="multipart/form-data" action="{{ $slide->exists ? route('admin.slides.update', $slide) : route('admin.slides.store') }}" class="space-y-5 rounded-2xl bg-white p-6 shadow">
        @csrf @if($slide->exists) @method('PUT') @endif
        @if($errors->any())<div class="rounded-xl bg-red-50 p-3 text-sm text-red-800">{{ $errors->first() }}</div>@endif
        <div><label class="mb-1 block text-sm font-semibold">Headline</label><input name="title" required maxlength="120" value="{{ old('title', $slide->title) }}" class="w-full rounded-xl border-2 border-gray-200 px-4 py-2.5 focus:border-indigo-500 focus:outline-none"></div>
        <div><label class="mb-1 block text-sm font-semibold">Sub-text <span class="font-normal text-gray-500">(optional)</span></label><textarea name="subtitle" rows="2" maxlength="300" class="w-full rounded-xl border-2 border-gray-200 px-4 py-2.5 focus:border-indigo-500 focus:outline-none">{{ old('subtitle', $slide->subtitle) }}</textarea></div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div><label class="mb-1 block text-sm font-semibold">Button text <span class="font-normal text-gray-500">(optional)</span></label><input name="link_label" maxlength="40" value="{{ old('link_label', $slide->link_label) }}" placeholder="Learn more" class="w-full rounded-xl border-2 border-gray-200 px-4 py-2.5 focus:border-indigo-500 focus:outline-none"></div>
            <div><label class="mb-1 block text-sm font-semibold">Button link</label><input name="link_url" value="{{ old('link_url', $slide->link_url) }}" placeholder="/stories or https://..." class="w-full rounded-xl border-2 border-gray-200 px-4 py-2.5 focus:border-indigo-500 focus:outline-none"></div>
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div><label class="mb-1 block text-sm font-semibold">Background photo (wide, about 1600×600)</label>@if($slide->image_url)<img src="{{ $slide->image_url }}" class="mb-2 h-20 rounded" alt="">@endif<input type="file" name="image" accept="image/*" class="block w-full text-sm"></div>
            <div><label class="mb-1 block text-sm font-semibold">Order</label><input type="number" name="sort_order" min="0" max="999" value="{{ old('sort_order', $slide->sort_order) }}" class="w-full rounded-xl border-2 border-gray-200 px-4 py-2.5"></div>
        </div>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slide->is_active))> <span class="text-sm font-medium">Show in the slider</span></label>
        <div class="flex gap-3"><button class="rounded-xl bg-green-600 px-6 py-2.5 font-semibold text-white hover:bg-green-700">Save</button><a href="{{ route('admin.slides.index') }}" class="rounded-xl bg-gray-100 px-6 py-2.5 font-semibold text-gray-700">Cancel</a></div>
    </form>
</div>
@endsection
