<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;

class AboutController extends Controller
{
    public function index()
    {
        return view('backend.setting.about');
    }

    public function list()
    {
        return view('backend.about-list.index');
    }
}
