@if($faqs->count())
<section class="faq-area section-space-top section-meadium-bottom">
    <div class="container">
        <div class="row align-items-center align-items-xl-end">
            <div class="col-lg-6">
                <div class="section-title mb-40">
                    <h2 class="title">Frequently Asked Questions</h2>
                </div>
                <div class="faq-wrapper">
                    <div class="accordion" id="accordionExample">
                        @foreach($faqs as $faq)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $faq->id }}">
                                <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $faq->id }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="collapse{{ $faq->id }}">
                                    {{ $faq->question }}
                                </button>
                            </h2>
                            <div id="collapse{{ $faq->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="heading{{ $faq->id }}" data-bs-parent="#accordionExample">
                                <div class="accordion-body">{!! nl2br(e($faq->answer)) !!}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="faq-map-area">
                    <div class="faq-map-title">
                        <h4 class="title">We are everywhere</h4>
                        <p>Not sure if we cover your area? Send a connection request and our team will confirm it by phone.</p>
                    </div>
                    <div class="faq-map text-center">
                        <img src="{{ url('assets/frontend/imgs/images/map_img.png') }}" alt="">
                        <a href="{{ route('contact') }}" wire:navigate class="btn map-btn">Check Your Coverage</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
