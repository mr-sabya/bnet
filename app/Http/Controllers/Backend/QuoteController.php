<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;

class QuoteController extends Controller
{
    public function index()
    {
        return view('backend.quote.index');
    }
}
