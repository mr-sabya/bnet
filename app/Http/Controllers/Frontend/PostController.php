<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostController extends Controller
{
    //
    public function index()
    {
        return view('frontend.post.index');
    }

    public function show(string $slug)
    {
        $post = \App\Models\Post::published()->where('slug', $slug)->firstOrFail();

        return view('frontend.post.show', compact('post'));
    }
}
