@extends('frontend.layouts.app')

@section('title', $service->name)
@section('meta_description', \Illuminate\Support\Str::limit($service->text, 160))
@if($service->image)
@section('meta_image', getFileUrl($service->image))
@endif

@section('content')
<livewire:frontend.component.breadcrumb :title="$service->name" />

<section class="services-details-area section-space">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                @if($service->image)
                <img src="{{ getFileUrl($service->image) }}" alt="{{ $service->name }}" class="img-fluid mb-4">
                @endif
                <h2 class="mb-3">{{ $service->name }}</h2>
                <p class="lead">{{ $service->text }}</p>
                <div class="service-details-content">
                    {!! $service->details !!}
                </div>
                <a href="{{ route('quote') }}" wire:navigate class="btn mt-4">Get a Connection</a>
            </div>
        </div>
    </div>
</section>

<livewire:frontend.component.services />
@endsection
