<section class="hero">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <div class="hero__content reveal">
                    @if($setting?->tagline)<span class="hero__chip"><i class="fas fa-bolt"></i> {{ $setting->tagline }}</span>@endif
                    <h1 class="hero__title">{{ $home->banner_heading }}</h1>
                    <p class="hero__text">{{ $home->banner_text }}</p>
                    <div class="hero__actions">
                        <a href="{{ route('quote') }}" wire:navigate class="btn">Get a Connection</a>
                        <a href="#pricing" class="btn hero__btn-ghost">View packages</a>
                    </div>
                    <div class="hero__price">
                        <span>Starting from</span>
                        <strong>৳{{ $home->banner_package_price }}</strong><small>/month</small>
                    </div>
                    <ul class="hero__stats">
                        @foreach([1, 2, 3] as $n)
                        @if($home->{'counter_'.$n.'_text'})
                        <li><strong>{{ $home->{'counter_'.$n} }}{{ $n === 1 ? 'K' : '+' }}</strong><span>{{ $home->{'counter_'.$n.'_text'} }}</span></li>
                        @endif
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero__visual reveal">
                    <div class="hero__photo">
                        <img src="{{ getFileUrl($home->banner_image) }}" alt="" loading="eager">
                    </div>
                    @if($topSpeed)
                    <div class="hero__speed" aria-label="Up to {{ $topSpeed }} Mbps">
                        <svg viewBox="0 0 120 70" class="hero__gauge" aria-hidden="true">
                            <path d="M10 62 A50 50 0 0 1 110 62" class="hero__gauge-track"/>
                            <path d="M10 62 A50 50 0 0 1 110 62" class="hero__gauge-fill" pathLength="100"/>
                        </svg>
                        <div class="hero__speed-num">{{ $topSpeed }}<small>Mbps</small></div>
                        <div class="hero__speed-label">Up to</div>
                    </div>
                    @endif
                    @if($setting?->phone)
                    <a href="tel:{{ $setting->phone }}" class="hero__call">
                        <span class="hero__call-icon"><i class="fas fa-headset"></i></span>
                        <span><small>Call us 24/7</small><strong>{{ $setting->phone }}</strong></span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
