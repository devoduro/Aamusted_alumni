{{--
    Member portal pages share the main app layout (same sidebar, header and look as the member home at /dashboard).
    Pages keep using @extends('member.layouts.app') with @section('title') / @section('content').
--}}
@extends('components.app-layout')

@push('styles')
<script>
    // Member pages were written with indigo/purple/pink utilities; resolve them to the USTED maroon and gold, as the old member layout did.
    (function () {
        const maroon = {50:'#fdf2f8',100:'#fbe6f1',200:'#f6c9de',300:'#ee9ec1',400:'#d9609a',500:'#b92f78',600:'#9E1C60',700:'#8B1854',800:'#721546',900:'#5c1239'};
        const gold = {50:'#fffaeb',100:'#fef0c7',200:'#fde08a',300:'#fbcc57',400:'#f8bc34',500:'#F5AD18',600:'#db9410',700:'#b8760c',800:'#945d0f',900:'#7a4c10'};
        const cfg = window.tailwind && tailwind.config ? tailwind.config : {};
        cfg.theme = cfg.theme || {};
        cfg.theme.extend = cfg.theme.extend || {};
        cfg.theme.extend.colors = Object.assign({}, cfg.theme.extend.colors || {}, { indigo: maroon, purple: maroon, violet: maroon, pink: gold });
        if (window.tailwind) { tailwind.config = cfg; }
    })();
</script>
@endpush
