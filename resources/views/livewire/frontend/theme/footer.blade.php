<footer>
    <div class="footer-wrap">
        <div class="container">
            <div class="row g-0">
                <div class="col-3">
                    <div class="footer-widget">
                        <div class="footer-contact">
                            <div class="footer-call">
                                <div class="icon">
                                    <i class="flaticon-support"></i>
                                </div>
                                <div class="content">
                                    <span>Call us 24/7</span>
                                    <h6 class="title"><a href="tel:{{ $setting->phone }}">{{ $setting->phone }}</a></h6>
                                </div>
                            </div>
                            <h6 class="title">Contact info</h6>
                            <p>{{ $setting->address }}</p>
                            <div class="footer-social">
                                <a href="{{ $setting->facebook }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <a href="{{ $setting->twitter }}" target="_blank"><i class="fab fa-twitter"></i></a>
                                <a href="{{ $setting->instagram }}" target="_blank"><i class="fab fa-instagram"></i></a>
                                <a href="{{ $setting->linkedin }}" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-2">
                    <div class="footer-widget">
                        <div class="fw-title">
                            <h4 class="title">Our Services</h4>
                        </div>
                        <ul class="fw-list">
                            @foreach($services as $service)
                            <li><a href="{{ route('service.show', $service->slug) }}" wire:navigate>{{ $service->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-2">
                    <div class="footer-widget">
                        <div class="fw-title">
                            <h4 class="title">About Company</h4>
                        </div>
                        <ul class="fw-list">
                            <li><a href="{{ route('about') }}" wire:navigate>About Company</a></li>
                            <li><a href="{{ route('contact') }}" wire:navigate>Contact Us</a></li>
                            <li><a href="{{ route('quote') }}" wire:navigate>Get a Quote</a></li>
                            <li><a href="{{ route('payment') }}" wire:navigate>Bkash Payment</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-1">
                    <div class="footer-widget">
                        <div class="fw-title">
                            <h4 class="title">Service Schedule</h4>
                        </div>
                        <ul class="fw-schedule-list">
                            <li>Saturday - Sunday - Mon <span>8:30 AM - 10 PM</span></li>
                            <li>Tuesday - Wed - Thurs <span>9:30 AM - 12 PM</span></li>
                            <li>Friday : <span class="close">Closed</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright-wrap">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <livewire:frontend.theme.logo className="footer-logo" whiteLogo="true" />
                </div>
                <div class="col-md-8">
                    <div class="copyright-text text-center text-md-end">
                        <p> All Copyright Reserved | Developed by <a href="https://www.facebook.com/sabya.info/" target="_blank">Sabya Roy</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>