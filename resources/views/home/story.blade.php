<!DOCTYPE html>
<html lang="en"><head>@include('home._head')<title>{{ $story->title }} | USTED Alumni</title></head>
<body class="bg-white text-gray-900">
@include('home._nav')
<main class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
    <a href="{{ route('stories.index') }}" class="text-sm font-semibold maroon hover:underline">&larr; All stories</a>
    <h1 class="mt-4 text-3xl font-extrabold leading-tight sm:text-4xl">{{ $story->title }}</h1>
    <p class="mt-2 text-sm text-gray-500"><i class="far fa-calendar mr-1"></i>Published: {{ optional($story->published_at)->format('jS M Y') }}</p>
    @if($story->image_url)<img src="{{ $story->image_url }}" alt="" class="mt-6 w-full rounded">@endif
    <div class="mt-6 space-y-4 text-lg leading-relaxed text-gray-800">
        @foreach(preg_split('/\R{2,}/', trim($story->body)) as $para)<p>{!! nl2br(e($para)) !!}</p>@endforeach
    </div>
    @if($more->isNotEmpty())
        <h2 class="mt-14 border-b border-gray-200 pb-2 text-2xl font-extrabold">More stories</h2>
        <ul class="mt-4 space-y-2">@foreach($more as $m)<li><a href="{{ route('stories.show', $m) }}" class="font-semibold hover:underline">{{ $m->title }}</a></li>@endforeach</ul>
    @endif
</main>
@include('home._footer')
</body></html>
