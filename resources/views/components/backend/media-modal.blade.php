@props(['images', 'selectId' => null])
<div wire:ignore.self class="modal fade" id="mediaModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Select Media</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2">
                    @forelse($images as $media)
                    <div class="col-lg-3">
                        <a href="javascript:void(0)" wire:click="selectImage({{ $media->id }})" class="{{ $selectId == $media->id ? 'active' : '' }}" data-bs-dismiss="modal">
                            <div class="media-card">
                                <div class="media"><img src="{{ getFileUrl($media->image) }}" alt=""></div>
                                <div class="title"><h5>{{ $media->name }}</h5></div>
                            </div>
                        </a>
                    </div>
                    @empty
                    <div class="col-lg-12"><p>No Media Found!!</p></div>
                    @endforelse
                </div>
                {{ $images->links() }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('livewire:init', function() {
        Livewire.on('open-modal', () => { $('#mediaModal').modal('show'); });
    });
</script>
