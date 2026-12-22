<div class="row">
    <div class="col-lg-4 mb-5">
        <div class="card">
            <div class="card-header"><h4 class="mb-0">{{ $brandId ? 'Update' : 'Add' }} {{ $page }}</h4></div>
            <div class="card-body">
                <form wire:submit.prevent="store">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" wire:model="name" placeholder="Brand / partner name">
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Link (optional)</label>
                        <input type="text" class="form-control" wire:model="link" placeholder="https://">
                        @error('link') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Logo</label>
                        <label class="image-label">
                            <button type="button" class="btn btn-light rounded-0" wire:click="resetImage"><i class="icon-refresh-ccw feather me-2"></i>Reset</button>
                            <a href="javascript:void(0)" wire:click="openImageModal">
                                @if($image)<img src="{{ getFileUrl($image) }}" />@else<h4>Upload Image</h4>@endif
                            </a>
                        </label>
                        @error('image') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="d-flex">
                        <button class="btn btn-primary" type="submit">{{ $brandId ? 'Update' : 'Save' }}</button>
                        @if($brandId)
                        <button wire:click.prevent="resetFields" class="btn btn-secondary ms-2" type="button">Cancel</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8 mb-5">
        <div class="card">
            <div class="card-header"><h4 class="mb-0">{{ $page }} List</h4></div>
            <div class="card-body">
                <div class="table-responsive table-card mt-0">
                    <table class="table mb-0 table-centered">
                        <thead class="table-light"><tr><th>#</th><th>Logo</th><th>Name</th><th>Link</th><th>Action</th></tr></thead>
                        <tbody>
                            @forelse($brands as $brand)
                            <tr wire:key="brand-{{ $brand->id }}">
                                <td>{{ $brand->id }}</td>
                                <td><img src="{{ getFileUrl($brand->image) }}" style="max-height:40px" alt=""></td>
                                <td>{{ $brand->name }}</td>
                                <td>{{ $brand->link }}</td>
                                <td class="text-nowrap">
                                    <button wire:click="edit({{ $brand->id }})" class="btn btn-primary btn-sm"><i class="icon-edit feather"></i></button>
                                    <button wire:click="getDeleteId({{ $brand->id }})" data-bs-toggle="modal" data-bs-target="#deleteModal" class="btn btn-danger btn-sm"><i class="icon-trash-2 feather"></i></button>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center">No {{ $page }} found!!</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">{{ $brands->links() }}</div>
        </div>

    <div wire:ignore.self class="modal fade" id="deleteModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Confirm</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"><h4 class="text-center">Are you sure want to delete?</h4></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close-btn" data-bs-dismiss="modal">Close</button>
                    <button type="button" wire:click.prevent="delete()" class="btn btn-danger close-modal" data-bs-dismiss="modal">Yes, Delete</button>
                </div>
            </div>
        </div>
    </div>
    </div>
    <x-backend.media-modal :images="$images" :selectId="$selectId" />
</div>
