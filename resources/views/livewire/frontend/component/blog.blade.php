<div>
@if($posts->count())
<section class="blog-area section-space">
    <div class="container">
        <div class="row align-items-end justify-content-between mb-60">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="section-title">
                    <h2 class="title">Latest News &amp; Updates</h2>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-4">
                <div class="section-title-btn text-start text-md-end">
                    <a href="{{ route('post.index') }}" wire:navigate class="btn transparent-btn">Read all posts</a>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            @foreach($posts as $post)
            @include('livewire.frontend.post.card', ['post' => $post, 'delay' => ($loop->iteration * 2) / 10])
            @endforeach
        </div>
    </div>
</section>
@endif
</div>
