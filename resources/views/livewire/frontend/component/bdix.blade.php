<div>
@if($servers->count() || $livetvs->count())
<section class="bdix section-space">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <div class="bdix__head text-center reveal">
                    <span class="bdix__eyebrow">Only for BNET subscribers</span>
                    <h2 class="title">Local BDIX servers: movies, shows &amp; downloads at full speed</h2>
                    <p>Browse our FTP and movie servers without eating into your internet speed. Open any link below from your BNET connection.</p>
                </div>
            </div>
        </div>
        <div class="row gy-4">
            @if($servers->count())
            <div class="col-lg-6">
                <div class="bdix__panel reveal">
                    <h3><i class="fas fa-server"></i> FTP servers</h3>
                    <ul>
                        @foreach($servers as $server)
                        <li><a href="{{ $server->link }}" target="_blank" rel="noopener"><span>{{ $server->title }}</span><i class="fas fa-arrow-up-right-from-square"></i></a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif
            @if($livetvs->count())
            <div class="col-lg-6">
                <div class="bdix__panel reveal">
                    <h3><i class="fas fa-film"></i> Movies &amp; Live TV</h3>
                    <ul>
                        @foreach($livetvs as $tv)
                        <li><a href="{{ $tv->link }}" target="_blank" rel="noopener"><span>{{ $tv->title }}</span><i class="fas fa-arrow-up-right-from-square"></i></a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif
</div>
