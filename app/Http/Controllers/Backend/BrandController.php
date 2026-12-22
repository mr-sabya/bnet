<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;

class BrandController extends Controller
{
    public function index()
    {
        return view('backend.brand.index');
    }
}
