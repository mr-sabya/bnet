<?php

namespace App\Livewire\Frontend\Component;

use App\Models\HomePage;
use App\Models\Package;
use App\Models\Setting;
use Livewire\Component;

class Banner extends Component
{
    public function render()
    {
        return view('livewire.frontend.component.banner', [
            'home' => HomePage::where('id', 1)->first(),
            'setting' => Setting::current(),
            'topSpeed' => Package::max('bandwidth'),
        ]);
    }
}
