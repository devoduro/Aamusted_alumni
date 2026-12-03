<!DOCTYPE html>
<html lang="en"><head>@include('home._head')<title>Stories | USTED Alumni</title></head>
<body class="bg-white text-gray-900">
@include('home._nav')
<main class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <h1 class="mb-8 border-b border-gray-200 pb-3 text-4xl font-extrabold">Stories</h1>
    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($stories as $s)
            <a href="{{ route('stories.show', $s) }}" class="group block">
                <div class="aspect-[16/10] overflow-hidden rounded bg-gray-100">@if($s->image_url)<img src="{{ $s->image_url }}" alt="" class="h-full w-full object-cover transition group-hover:scale-105" loading="lazy">@endif</div>
                <h2 class="mt-3 text-lg font-bold leading-snug group-hover:underline">{{ $s->title }}</h2>
                <p class="mt-1 text-sm text-gray-600">{{ $s->summary }}</p>
                <p class="mt-1 text-xs text-gray-500">{{ optional($s->published_at)->format('jS M Y') }}</p>
            </a>
        @empty
            <p class="text-gray-500">No stories yet.</p>
        @endforelse
    </div>
    <div class="mt-10">{{ $stories->links() }}</div>
</main>
@include('home._footer')
</body></html>
