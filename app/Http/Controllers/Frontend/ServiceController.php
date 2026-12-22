<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    //
    public function index()
    {
        return view('frontend.service.index');
    }

    public function show(string $slug)
    {
        $service = \App\Models\Service::where('slug', $slug)->firstOrFail();

        return view('frontend.service.show', compact('service'));
    }
}
