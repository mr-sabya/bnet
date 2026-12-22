<div class="col-lg-4 col-md-6 col-sm-9">
    <div class="blog-post-item mb-50 wow fadeInUp" data-wow-delay="{{ $delay ?? .2 }}s">
        @if($post->image)
        <div class="blog-post-thumb">
            <a href="{{ route('post.show', $post->slug) }}" wire:navigate><img src="{{ getFileUrl($post->image) }}" alt="{{ $post->title }}"></a>
        </div>
        @endif
        <div class="blog-post-content">
            <ul class="blog-post-meta">
                @if($post->category)<li><i class="far fa-folder-open"></i> {{ $post->category }}</li>@endif
                <li><i class="flaticon-calendar"></i> {{ optional($post->published_at ?? $post->created_at)->format('d F Y') }}</li>
            </ul>
            <h3 class="title"><a href="{{ route('post.show', $post->slug) }}" wire:navigate>{{ $post->title }}</a></h3>
            <a href="{{ route('post.show', $post->slug) }}" wire:navigate class="btn transparent-btn">Read More</a>
        </div>
    </div>
</div>
