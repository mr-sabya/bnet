<div>
@if($brands->count())
<div class="brand-area {{ $extraClass }} section-meadium-bottom">
    <div class="container">
        <div class="row brand-active">
            @foreach($brands as $brand)
            <div class="col">
                <div class="brand-item">
                    <a href="{{ $brand->link ?: 'javascript:void(0)' }}" @if($brand->link) target="_blank" rel="noopener" @endif><img src="{{ getFileUrl($brand->image) }}" alt="{{ $brand->name }}"></a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
</div>
