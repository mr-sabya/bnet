@extends('frontend.layouts.app')


@section('content')
<livewire:frontend.component.banner />

<livewire:frontend.component.coverage-checker />

<livewire:frontend.component.pricing />

<livewire:frontend.component.bdix />

<livewire:frontend.component.services />

<livewire:frontend.component.process />

<livewire:frontend.component.video-area />

<livewire:frontend.component.subscribe />

<livewire:frontend.component.special-offer />

<livewire:frontend.component.cta-area />

<livewire:frontend.component.faq />

<livewire:frontend.component.blog />

<livewire:frontend.component.brands />

@if(Session::get('showmodal') != 'dontshow' && \App\Models\Setting::current()?->show_quote_modal)
<!-- quote-modal -->
<livewire:frontend.component.quote-modal />
<!-- quote-modal end -->
@endif


@endsection
