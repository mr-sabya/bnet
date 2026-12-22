<section id="pricing" class="plans section-space">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <div class="section-title text-center mb-55">
                    <h2 class="title">{{ $home->package_section_heading }}</h2>
                    <p>{{ $home->package_section_text }}</p>
                </div>
            </div>
        </div>
        @php $maxSpeed = max(1, (int) $packages->max('bandwidth')); @endphp
        <div class="row justify-content-center gy-4">
            @foreach($packages as $package)
            <div class="col-xl-4 col-lg-4 col-md-6">
                <article class="plan reveal {{ $package->is_popular ? 'plan--popular' : '' }}">
                    @if($package->is_popular)<span class="plan__badge"><i class="fas fa-star"></i> Most popular</span>@endif
                    <h3 class="plan__name">{{ $package->name }}</h3>
                    <div class="plan__speed"><strong>{{ $package->bandwidth }}</strong><span>Mbps</span></div>
                    <div class="plan__bar" role="presentation"><i style="width: {{ max(8, round($package->bandwidth / $maxSpeed * 100)) }}%"></i></div>
                    <ul class="plan__features">
                        @foreach(range(1, 7) as $n)
                        @if(filled($package->{'feature_'.$n}))
                        <li><i class="fas fa-check"></i> {{ $package->{'feature_'.$n} }}</li>
                        @endif
                        @endforeach
                    </ul>
                    <div class="plan__price"><span>৳</span>{{ $package->price }}<small>/month</small></div>
                    <a href="{{ route('quote') }}?package={{ $package->id }}" wire:navigate class="btn {{ $package->is_popular ? '' : 'transparent-btn' }} plan__cta">Get this plan</a>
                </article>
            </div>
            @endforeach
        </div>
    </div>
</section>
