@extends('layouts.storefront')

@section('content')
@if($previewDraft)
    <div class="bg-amber-500 text-slate-950 text-xs font-bold uppercase tracking-widest py-2 px-4 text-center">
        Visual Builder Draft Preview Mode — Unpublished edits are visible only to administrators
    </div>
@endif

@foreach($blocks as $block)
    @include('storefront.partials.builder-section', ['block' => $block])
@endforeach
@endsection
