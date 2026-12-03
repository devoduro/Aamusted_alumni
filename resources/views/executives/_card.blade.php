<div class="group rounded-3xl bg-white/95 p-6 text-center shadow-lg ring-1 ring-black/5 transition duration-300 hover:-translate-y-1 hover:shadow-2xl" style="border-top: 4px solid {{ $accent }};">
    <div class="mx-auto mb-4 w-fit rounded-full p-1 shadow-md" style="background: linear-gradient(135deg, #9E1C60, #F5AD18);">
        <div class="rounded-full bg-white p-0.5">{!! $avatar($e, 'w-28 h-28') !!}</div>
    </div>
    <h3 class="text-lg font-bold leading-snug" style="color:#9E1C60">{{ $e['name'] }}</h3>
    <p class="mt-1 text-sm font-semibold uppercase tracking-wide" style="color:#c98a00">{{ $e['position'] }}</p>
    <div class="mt-4 flex items-center justify-center gap-2">
        <a href="tel:{{ $e['tel'] }}" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50" aria-label="Call {{ $e['name'] }}"><i class="fas fa-phone" style="color:{{ $accent }}"></i>{{ $e['display'] }}</a>
        <a href="https://wa.me/{{ $e['wa'] }}" target="_blank" rel="noopener" class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-green-500 text-white hover:bg-green-600" aria-label="WhatsApp {{ $e['name'] }}"><i class="fab fa-whatsapp"></i></a>
    </div>
</div>
