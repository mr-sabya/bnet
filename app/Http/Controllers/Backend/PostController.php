<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;

class PostController extends Controller
{
    public function index()
    {
        return view('backend.post.index');
    }
}
