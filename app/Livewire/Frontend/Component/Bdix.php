<?php

namespace App\Livewire\Frontend\Component;

use App\Models\FtpServer;
use App\Models\LiveTv;
use Livewire\Component;

class Bdix extends Component
{
    public function render()
    {
        return view('livewire.frontend.component.bdix', [
            'servers' => FtpServer::orderBy('id')->get(),
            'livetvs' => LiveTv::orderBy('id')->get(),
        ]);
    }
}
