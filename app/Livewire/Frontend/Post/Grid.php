<?php

namespace App\Livewire\Frontend\Post;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

class Grid extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.frontend.post.grid', [
            'posts' => Post::published()->orderByDesc('published_at')->paginate(9),
        ]);
    }
}
