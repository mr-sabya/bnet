<div class="{{ $className }}">
    <a href="{{ route('home') }}" wire:navigate>
    @if($isWhiteLogo)    
    <img src="{{ getFileUrl($setting->white_logo) }}" alt="" style="max-height: 50px;"></a>
    @else
    <img src="{{ getFileUrl($setting->logo) }}" alt="" style="max-height: 50px;"></a>
    @endif
</div>