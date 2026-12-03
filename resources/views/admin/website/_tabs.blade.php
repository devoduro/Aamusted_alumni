<nav class="mb-5 inline-flex rounded-xl bg-gray-100 p-1 text-sm font-semibold">
    @foreach(['slides' => 'Slider', 'tiles' => 'Tiles', 'stories' => 'Stories'] as $k => $label)
        <a href="{{ route("admin.$k.index") }}" class="rounded-lg px-4 py-2 {{ request()->routeIs("admin.$k.*") ? 'bg-white text-gray-900 shadow' : 'text-gray-600 hover:text-gray-900' }}">{{ $label }}</a>
    @endforeach
</nav>
