@extends('components.app-layout')

@section('title', 'Alumni Executives')
@section('subtitle', 'Meet the USTED Alumni Association leadership')

@section('content')
<div class="relative min-h-screen" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.03) 0%, rgba(245, 173, 24, 0.03) 100%);">
    <!-- Background Pattern -->
    <div class="absolute inset-0 bg-white/40 backdrop-blur-sm"></div>
    
    <div class="relative z-10 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="text-center mb-12">
                <div class="w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-5 shadow-2xl" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);">
                    <i class="fas fa-users text-white text-3xl"></i>
                </div>
                <h1 class="text-4xl sm:text-5xl font-bold mb-3" style="color: #9E1C60;">Alumni Executives</h1>
                <p class="text-xl font-semibold mb-2 text-gray-700">{{ $term }} Administration</p>
                <p class="text-gray-500 text-base sm:text-lg max-w-2xl mx-auto">Leadership committed to strengthening our alumni network and fostering excellence.</p>
                <div class="mt-5 inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-2 text-sm font-medium text-gray-600 shadow">
                    <i class="fas fa-user-tie" style="color:#9E1C60"></i>{{ $total }} leaders serving you
                </div>
            </div>

            @php
                $avatar = function ($e, $size = 'w-28 h-28', $text = 'text-3xl') {
                    return $e['photo_url']
                        ? '<img src="'.e($e['photo_url']).'" alt="'.e($e['name']).'" class="'.$size.' rounded-full object-cover" loading="lazy">'
                        : '<img src="'.e(asset('images/logos/avatar.png')).'" alt="'.e($e['name']).'" class="'.$size.' rounded-full object-cover" loading="lazy">';
                };
            @endphp

            <!-- President (featured) -->
            @if($president)
            <div class="mb-10 overflow-hidden rounded-3xl bg-white/95 shadow-2xl ring-1 ring-black/5">
                <div class="flex flex-col items-center gap-6 p-8 text-center sm:flex-row sm:text-left lg:p-10" style="background: linear-gradient(135deg, rgba(158,28,96,.08), rgba(245,173,24,.12));">
                    <div class="shrink-0 rounded-full p-1 shadow-xl" style="background: linear-gradient(135deg, #9E1C60, #F5AD18);">
                        <div class="rounded-full bg-white p-1">{!! $avatar($president, 'w-36 h-36') !!}</div>
                    </div>
                    <div class="flex-1">
                        <span class="inline-block rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wider text-white" style="background:#9E1C60">{{ $president['position'] }}</span>
                        <h2 class="mt-3 text-2xl sm:text-3xl font-bold" style="color:#9E1C60">{{ $president['name'] }}</h2>
                        <div class="mt-5 flex flex-wrap justify-center gap-3 sm:justify-start">
                            <a href="tel:{{ $president['tel'] }}" class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 font-semibold text-white shadow hover:opacity-90" style="background:#9E1C60"><i class="fas fa-phone"></i>{{ $president['display'] }}</a>
                            <a href="https://wa.me/{{ $president['wa'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-xl bg-green-500 px-5 py-2.5 font-semibold text-white shadow hover:bg-green-600"><i class="fab fa-whatsapp"></i>WhatsApp</a>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Executive officers -->
            <h2 class="mb-5 flex items-center gap-3 text-xl font-bold text-gray-800"><span class="h-6 w-1.5 rounded" style="background:#F5AD18"></span>Executive Officers</h2>
            <div class="mb-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($officers as $e)
                    @include('executives._card', ['e' => $e, 'avatar' => $avatar, 'accent' => $loop->odd ? '#9E1C60' : '#F5AD18'])
                @endforeach
            </div>

            <!-- Co-opted -->
            @if($coopted->isNotEmpty())
            <h2 class="mb-5 flex items-center gap-3 text-xl font-bold text-gray-800"><span class="h-6 w-1.5 rounded" style="background:#9E1C60"></span>Co-opted Members</h2>
            <div class="mb-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($coopted as $e)
                    @include('executives._card', ['e' => $e, 'avatar' => $avatar, 'accent' => $loop->odd ? '#9E1C60' : '#F5AD18'])
                @endforeach
            </div>
            @endif

            <!-- Social Media Section -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-12 border border-white/50 text-center">
                <h2 class="text-3xl font-bold mb-6" style="color: #9E1C60;">Connect With Us</h2>
                <p class="text-gray-600 mb-8 text-lg">Follow us on social media for updates and alumni news</p>
                <div class="flex items-center justify-center space-x-8">
                    <a href="https://facebook.com/Alumni_USTED" target="_blank" class="group">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110" style="background: linear-gradient(135deg, #1877F2 0%, #0C63D4 100%);">
                            <i class="fab fa-facebook-f text-white text-2xl"></i>
                        </div>
                        <p class="text-sm mt-2 text-gray-600 font-semibold">Facebook</p>
                    </a>
                    <a href="https://twitter.com/Alumni_USTED" target="_blank" class="group">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110" style="background: linear-gradient(135deg, #000000 0%, #333333 100%);">
                            <i class="fab fa-x-twitter text-white text-2xl"></i>
                        </div>
                        <p class="text-sm mt-2 text-gray-600 font-semibold">X (Twitter)</p>
                    </a>
                    <a href="https://linkedin.com/company/Alumni_USTED" target="_blank" class="group">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110" style="background: linear-gradient(135deg, #0A66C2 0%, #004182 100%);">
                            <i class="fab fa-linkedin-in text-white text-2xl"></i>
                        </div>
                        <p class="text-sm mt-2 text-gray-600 font-semibold">LinkedIn</p>
                    </a>
                    <a href="https://instagram.com/Alumni_USTED" target="_blank" class="group">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110" style="background: linear-gradient(135deg, #E4405F 0%, #C13584 50%, #833AB4 100%);">
                            <i class="fab fa-instagram text-white text-2xl"></i>
                        </div>
                        <p class="text-sm mt-2 text-gray-600 font-semibold">Instagram</p>
                    </a>
                </div>
                <div class="mt-8 text-gray-600">
                    <p class="font-semibold text-lg">@Alumni_USTED</p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
