@extends('frontend.layouts.app')

@section('title', $post->title)
@section('meta_description', $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body), 160))
@if($post->image)
@section('meta_image', getFileUrl($post->image))
@endif

@section('content')
<livewire:frontend.component.breadcrumb :title="$post->title" />

<section class="blog-details-area section-space">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                @if($post->image)
                <img src="{{ getFileUrl($post->image) }}" alt="{{ $post->title }}" class="img-fluid mb-4">
                @endif
                <ul class="blog-post-meta mb-3">
                    @if($post->category)<li><i class="far fa-folder-open"></i> {{ $post->category }}</li>@endif
                    <li><i class="flaticon-calendar"></i> {{ optional($post->published_at ?? $post->created_at)->format('d F Y') }}</li>
                </ul>
                <h2 class="mb-4">{{ $post->title }}</h2>
                <div class="post-content">{!! $post->body !!}</div>
                <a href="{{ route('post.index') }}" wire:navigate class="btn transparent-btn mt-4">&larr; All news</a>
            </div>
        </div>
    </div>
</section>
@endsection
