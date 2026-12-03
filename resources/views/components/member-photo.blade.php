@props(['member'])

@php
    // The DB value alone is not enough: the file must exist, otherwise the <img> 404s.
    // Falls back to the same avatar picture slce_portal uses.
    $hasPhoto = $member->photo_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($member->photo_path);
    $src = $hasPhoto ? asset('storage/' . $member->photo_path) : asset('images/logos/avatar.png');
@endphp

<img src="{{ $src }}" alt="{{ $member->first_name }} {{ $member->last_name }}" loading="lazy"
    {{ $attributes->merge(['class' => 'object-cover object-top']) }}>
