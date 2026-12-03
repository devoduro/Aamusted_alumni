{{-- Quick-link tiles (managed by admin) --}}
@php $tiles = $tiles->reject(fn ($t) => str_contains($t->url, 'jobs') && ! \App\Models\Member::viewerHasPaidDues())->values(); @endphp
@if($tiles->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-{{ min(max($tiles->count(), 1), 3) }}">
        @foreach($tiles as $tile)
            <a href="{{ $tile->url }}" class="group relative block aspect-[3/2] overflow-hidden rounded-lg bg-gray-800 shadow">
                @if($tile->image_url)
                    <img src="{{ $tile->image_url }}" alt="" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                @else
                    <div class="absolute inset-0" style="background: linear-gradient(135deg,#9E1C60,#F5AD18)"></div>
                @endif
                <div class="absolute inset-0 bg-black/45 transition group-hover:bg-black/35"></div>
                <span class="absolute inset-0 flex items-center justify-center p-6 text-center text-2xl font-bold text-white drop-shadow sm:text-3xl">{{ $tile->title }}</span>
            </a>
        @endforeach
    </div>
</section>
@endif

{{-- Stories + Programmes & Events --}}
<section class="mx-auto grid max-w-7xl gap-12 px-4 pb-16 sm:px-6 lg:grid-cols-2 lg:px-8">
    <div>
        <div class="mb-6 flex items-end justify-between border-b border-gray-200 pb-3">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Stories</h2>
            <a href="{{ route('stories.index') }}" class="text-sm font-semibold hover:underline" style="color:#9E1C60">All stories &rarr;</a>
        </div>
        <div class="space-y-8">
            @forelse($stories as $story)
                <article class="flex flex-col gap-4 sm:flex-row">
                    <a href="{{ route('stories.show', $story) }}" class="block h-44 w-full shrink-0 overflow-hidden rounded bg-gray-100 sm:h-36 sm:w-44">
                        @if($story->image_url)<img src="{{ $story->image_url }}" alt="" class="h-full w-full object-cover" loading="lazy">@else<div class="flex h-full items-center justify-center text-4xl text-gray-300"><i class="fas fa-newspaper"></i></div>@endif
                    </a>
                    <div class="min-w-0">
                        <h3 class="text-xl font-bold leading-snug text-gray-900"><a href="{{ route('stories.show', $story) }}" class="hover:underline">{{ $story->title }}</a></h3>
                        <p class="mt-2 text-sm text-gray-600">{{ $story->summary }}</p>
                        <p class="mt-2 text-xs text-gray-500"><i class="far fa-calendar mr-1"></i>Published: {{ optional($story->published_at ?? $story->created_at)->format('jS M Y') }}</p>
                    </div>
                </article>
            @empty
                <p class="rounded-xl bg-gray-50 p-6 text-gray-500">No stories yet. Check back soon.</p>
            @endforelse
        </div>
    </div>

    <div>
        <div class="mb-6 flex items-end justify-between border-b border-gray-200 pb-3">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Programmes &amp; Events</h2>
        </div>
        <div class="space-y-8">
            @forelse($events as $event)
                <article class="flex gap-4">
                    <div class="w-14 shrink-0 text-center">
                        <div class="text-3xl font-extrabold text-green-700">{{ $event->start_datetime->format('d') }}</div>
                        <div class="text-sm font-semibold text-gray-700">{{ $event->start_datetime->format('M') }}</div>
                        <div class="text-xs text-gray-500">{{ $event->start_datetime->format('Y') }}</div>
                    </div>
                    @if($event->image_path)
                        <img src="{{ asset('storage/' . $event->image_path) }}" alt="" class="hidden h-32 w-32 shrink-0 rounded object-cover sm:block" loading="lazy">
                    @endif
                    <div class="min-w-0">
                        <h3 class="text-xl font-bold leading-snug text-gray-900">{{ $event->title }}@if($event->start_datetime->isPast()) <span class="ml-1 align-middle rounded bg-gray-100 px-2 py-0.5 text-xs font-semibold text-gray-500">Past</span>@endif</h3>
                        @if($event->description)<p class="mt-2 text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($event->description, 140) }}</p>@endif
                        <p class="mt-2 text-sm text-gray-600"><i class="far fa-clock mr-1.5"></i>Time: {{ $event->is_all_day ? 'All day' : $event->start_datetime->format('g:i A') }}</p>
                        @if($event->location)<p class="mt-1 text-sm text-gray-600"><i class="fas fa-map-marker-alt mr-2"></i>Venue: {{ $event->location }}</p>@endif
                    </div>
                </article>
            @empty
                <p class="rounded-xl bg-gray-50 p-6 text-gray-500">No programmes yet.</p>
            @endforelse
        </div>
    </div>
</section>
