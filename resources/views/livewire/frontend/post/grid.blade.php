<section class="blog-grid-area section-space">
    <div class="container">
        <div class="row justify-content-center">
            @forelse($posts as $post)
            @include('livewire.frontend.post.card', ['post' => $post, 'delay' => (($loop->index % 3) + 1) / 5])
            @empty
            <div class="col-12 text-center"><p>No news yet. Please check back soon.</p></div>
            @endforelse
        </div>
        <div class="d-flex justify-content-center">{{ $posts->links() }}</div>
    </div>
</section>
