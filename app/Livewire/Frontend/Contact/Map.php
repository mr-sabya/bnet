<?php

namespace App\Livewire\Frontend\Contact;

use App\Models\Setting;
use Livewire\Component;

class Map extends Component
{
    public function render()
    {
        $raw = Setting::where('id', 1)->value('map_embed');
        $embed = null;

        // Accept either a full <iframe> snippet or a plain Google Maps embed URL; render only a sanitized iframe.
        if ($raw) {
            if (preg_match('/src=["\']([^"\']+)["\']/i', $raw, $m)) {
                $raw = $m[1];
            }
            $raw = trim($raw);
            if (preg_match('#^https://(www\.)?google\.com/maps/embed#i', $raw) || preg_match('#^https://maps\.google\.com/#i', $raw)) {
                $embed = '<iframe src="' . e($raw) . '" width="100%" height="450" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
            }
        }

        return view('livewire.frontend.contact.map', ['embed' => $embed]);
    }
}
