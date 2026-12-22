@extends('frontend.layouts.app')


@section('content')
<!-- banner-area -->
<livewire:frontend.component.banner />
<!-- banner-area-end -->

<!-- pricing-area -->
<livewire:frontend.component.pricing />
<!-- pricing-area-end -->

<!-- video-area -->
<livewire:frontend.component.video-area />
<!-- video-area-end -->

<!-- services-area -->
<livewire:frontend.component.services />
<!-- services-area-end -->

<!-- cta-area -->
<livewire:frontend.component.cta-area />
<!-- cta-area-end -->

<!-- special-offer-area -->
<livewire:frontend.component.special-offer />
<!-- special-offer-area-end -->

<!-- subscribe-area -->
<livewire:frontend.component.subscribe />
<!-- subscribe-area-end -->

<!-- faq-area -->
<livewire:frontend.component.faq />
<!-- faq-area-end -->

<!-- blog-area -->
<livewire:frontend.component.blog />
<!-- blog-area-end -->

<!-- brand-area -->
<livewire:frontend.component.brands />
<!-- brand-area-end -->



@if(Session::get('showmodal') != 'dontshow' && \App\Models\Setting::where('id', 1)->value('show_quote_modal'))
<!-- quote-modal -->
<livewire:frontend.component.quote-modal />
<!-- quote-modal end -->
@endif


@endsection