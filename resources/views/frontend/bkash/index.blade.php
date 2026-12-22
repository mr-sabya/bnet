@extends('frontend.layouts.app')

@section('title', 'Bkash Payment')

@section('content')

<!-- breadcrumb-area -->
<livewire:frontend.component.breadcrumb title="Bkash Payment" />
<!-- breadcrumb-area end -->


<section class="about-area section-space-top">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-4">
                <img src="{{ url('assets/frontend/imgs/bipul bkash.png') }}" alt="">
            </div>
            <div class="col-lg-8">
                <div class="section-title mb-30">
                    <h2 class="title"></h2>
                </div>
                <div class="about-content">
                    <p>বিকাশ পেমেন্ট করার ধাপগুলো নিচে দেওয়া হলো:</p>
                    <ul class="about-list">
                        <li> ১. মেনুতে যান: *247# ডায়াল করে বিকাশ মেনু খুলুন।</li>
                        <li>২. পেমেন্ট নির্বাচন করুন: "Payment" অপশনটি নির্বাচন করুন।</li>
                        <li>৩. মার্চেন্ট নম্বর দিন: যাকে টাকা পাঠাবেন, তার বিকাশ একাউন্ট নম্বরটি দিন।</li>
                        <li>৪. টাকার পরিমাণ লিখুন: যে পরিমাণ টাকা পাঠাতে চান, সেটি লিখুন।</li>
                        <li>৫. রেফারেন্স যোগ করুন: রেফারেন্স হিসেবে একটি শব্দ লিখুন (যেমন: আইডি)।</li>
                        <li>৬. কাউন্টার নম্বর দিন: (সেলসম্যান আপনাকে নম্বরটি জানিয়ে দেবেন)।</li>
                        <li>৭. পিন দিয়ে নিশ্চিত করুন: আপনার বিকাশ পিনটি দিয়ে লেনদেনটি নিশ্চিত করুন।</li>

                    </ul>
                    <p>এরপর, বিকাশ থেকে একটি নিশ্চিতকরণ মেসেজ পাবেন।</p>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="about-area section-space-top">
    <div class="container">
        <h3>বিকাশ পেমেন্ট করার ধাপগুলো নিচে দেওয়া হলো:</h3>
        <div class="row">
            <div class="col-lg-6">
                <img src="{{ url('assets/frontend/imgs/download.png') }}" alt="">
            </div>
            <div class="col-lg-6">
                <img src="{{ url('assets/frontend/imgs/download-1ww.png') }}" alt="">
            </div>
        </div>
    </div>
</section>

<section class="about-area section-space-top">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-12">
                <div class="section-title mb-30">
                    <h2 class="title"></h2>
                </div>
                <div class="about-content">
                    <p>বিকাশে টাকা পাঠানোর ধাপগুলো নিচে দেওয়া হলো:</p>
                    <ul class="about-list">
                        <li>১. মেনুতে যান: *247# ডায়াল করে বিকাশ মেনু খুলুন।</li>
                        <li>২. Send Money নির্বাচন করুন: "Send Money" অপশনটি নির্বাচন করুন।</li>
                        <li>৩. প্রাপকের নম্বর দিন: যাকে টাকা পাঠাবেন, তার বিকাশ নম্বরটি লিখুন।</li>
                        <li>৪. টাকার পরিমাণ লিখুন: যে পরিমাণ টাকা পাঠাতে চান, সেটি লিখুন।</li>
                        <li>৫. রেফারেন্স (যদি থাকে) যোগ করুন: প্রয়োজনে একটি রেফারেন্স লিখুন (যেমন: আইডি)।</li>
                        <li>৬. পিন দিয়ে নিশ্চিত করুন: আপনার বিকাশ পিনটি দিয়ে লেনদেনটি নিশ্চিত করুন।</li>
                    </ul>
                    <p class="mb-4">এরপর, বিকাশ থেকে একটি নিশ্চিতকরণ মেসেজ পাবেন।</p>
                    
                    @php $bkashNumber = \App\Models\Setting::where('id', 1)->value('bkash_number'); @endphp
                    @if($bkashNumber)
                    <h3>বিকাশ পারসোনাল নম্বর : {{ $bkashNumber }}</h3>
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</section>

<!-- faq-area -->
<livewire:frontend.component.faq />
<!-- faq-area-end -->

<!-- brand-area -->
<livewire:frontend.component.brands />
<!-- brand-area-end -->
@endsection