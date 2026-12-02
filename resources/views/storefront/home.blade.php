@extends('layouts.storefront')

@section('full_bleed_hero', '1')

@section('content')
@if($previewDraft)
    <div class="fixed bottom-4 left-4 z-50 rounded-full bg-amber-500 text-slate-950 text-[11px] font-bold uppercase tracking-widest py-2 px-4 shadow-xl">
        Visual Builder Draft Preview Mode
    </div>
@endif

@foreach($blocks as $block)
    @include('storefront.partials.builder-section', ['block' => $block])
@endforeach
@endsection
