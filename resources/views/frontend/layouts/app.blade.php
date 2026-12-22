<!doctype html>
<html class="no-js" lang="en">
<script>document.documentElement.classList.add('js');</script>

<head>
    @php
    $setting = \App\Models\Setting::current();
    @endphp

    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    @if(Route::is('home'))
    <title>{{ $setting->site_title }} - {{ $setting->tagline }}</title>
    @else
    <title>@yield('title') | {{ $setting->site_title }} - {{ $setting->tagline }}</title>
    @endif

    @php
        $metaTitle = Route::is('home') ? ($setting->site_title . ' - ' . $setting->tagline) : (trim($__env->yieldContent('title')) . ' | ' . $setting->site_title);
        $metaDesc = trim($__env->yieldContent('meta_description')) ?: ($setting->site_title . ' - ' . $setting->tagline . '. ' . \Illuminate\Support\Str::limit(strip_tags($setting->address), 80));
        $metaImage = trim($__env->yieldContent('meta_image')) ?: ($setting->logo ? getFileUrl($setting->logo) : null);
    @endphp
    <meta name="description" content="{{ $metaDesc }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $setting->site_title }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($metaImage)
    <meta property="og:image" content="{{ url($metaImage) }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="{{ getFileUrl($setting->favicon) }}">
    <!-- Place favicon.ico in the root directory -->

    <!-- CSS here -->
    <link rel="preload" href="{{ asset('assets/frontend/fonts/brand/hind-siliguri-400-bengali.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/frontend/fonts/brand/plus-jakarta-sans-700-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/vendor/fontawesome/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/jquery.flipster.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/odometer.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/swiper.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/default.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/brand.css') }}?v={{ @filemtime(public_path('assets/frontend/css/brand.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/home.css') }}?v={{ @filemtime(public_path('assets/frontend/css/home.css')) }}">
    @livewireStyles
</head>

<body>


    <!-- Preloader -->
    <div id="preloader">
        <span class="brand-loader" role="status" aria-label="Loading"></span>
    </div>
    <!-- Preloader-end -->


    <!-- Scroll-top -->
    <button class="scroll-top scroll-to-target" data-target="html">
        <i class="fas fa-angle-up"></i>
    </button>
    <!-- Scroll-top-end-->

    <!-- header-area -->
    <livewire:frontend.theme.header />
    <!-- header-area-end -->


    <!-- main-area -->
    <main>
        @yield('content')

    </main>
    <!-- main-area-end -->


    <!-- footer-area -->
    <livewire:frontend.theme.footer />
    <!-- footer-area-end -->



    <!-- JS here -->
    <script data-navigate-once="true" src="{{ asset('assets/frontend/js/vendor/jquery-3.7.1.min.js') }}"></script>
    <script data-navigate-once="true" src="{{ asset('assets/frontend/js/bootstrap.min.js') }}"></script>
    <script data-navigate-once="true" src="{{ asset('assets/frontend/js/jquery.magnific-popup.min.js') }}"></script>
    <script data-navigate-once="true" src="{{ asset('assets/frontend/js/owl.carousel.min.js') }}"></script>
    <script data-navigate-once="true" src="{{ asset('assets/frontend/js/jquery.odometer.min.js') }}"></script>
    <script data-navigate-once="true" src="{{ asset('assets/frontend/js/jquery.appear.js') }}"></script>
    <script data-navigate-once="true" src="{{ asset('assets/frontend/js/jquery.flipster.min.js') }}"></script>
    <script data-navigate-once="true" src="{{ asset('assets/frontend/js/jquery-ui.min.js') }}"></script>
    <script data-navigate-once="true" src="{{ asset('assets/frontend/js/jquery.nice-select.min.js') }}"></script>
    <script data-navigate-once="true" src="{{ asset('assets/frontend/js/jarallax.min.js') }}"></script>
    <script data-navigate-once="true" src="{{ asset('assets/frontend/js/slick.min.js') }}"></script>
    <script data-navigate-once="true" src="{{ asset('assets/frontend/js/wow.min.js') }}"></script>
    <script data-navigate-once="true" src="{{ asset('assets/frontend/js/main.js') }}"></script>

    <script>
        // Fail-safe: never leave the splash screen stuck if a later script errors out
        (function () {
            function hidePreloader() {
                var el = document.getElementById('preloader');
                if (el) el.style.display = 'none';
            }
            window.addEventListener('load', function () { setTimeout(hidePreloader, 500); });
            document.addEventListener('livewire:navigated', function () { setTimeout(hidePreloader, 500); });
            setTimeout(hidePreloader, 4000);
        })();
    </script>

    <script data-navigate-once="true">
        // Scroll-reveal for .reveal blocks; re-armed after every wire:navigate page swap.
        (function () {
            function arm() {
                var items = document.querySelectorAll('.reveal:not(.is-visible)');
                if (!('IntersectionObserver' in window)) { items.forEach(function (e) { e.classList.add('is-visible'); }); return; }
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (en) {
                        if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
                    });
                }, { threshold: 0.12 });
                items.forEach(function (e) { io.observe(e); });
            }
            document.addEventListener('DOMContentLoaded', arm);
            document.addEventListener('livewire:navigated', arm);
            // components that render after load (Livewire updates)
            document.addEventListener('livewire:initialized', function () {
                if (window.Livewire && Livewire.hook) Livewire.hook('morph.added', function () { setTimeout(arm, 30); });
            });
        })();
    </script>

    @yield('scripts')
    @livewireScripts
</body>


</html>