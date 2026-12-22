<?php

namespace App\Livewire\Frontend\Component;

use App\Models\Post;
use Livewire\Component;

class Blog extends Component
{
    public function render()
    {
        return view('livewire.frontend.component.blog', [
            'posts' => Post::published()->orderByDesc('published_at')->take(3)->get(),
        ]);
    }
}
