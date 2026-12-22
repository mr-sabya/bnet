<div class="row">
    <div class="col-lg-4 mb-5">
        <div class="card">
            <div class="card-header"><h4 class="mb-0">{{ $itemId ? 'Update' : 'Add' }} {{ $page }}</h4></div>
            <div class="card-body">
                <form wire:submit.prevent="store">
                    <div class="mb-3">
                        <label class="form-label">Text</label>
                        <input type="text" class="form-control" wire:model="name" placeholder="e.g. 24/7 quick support">
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="d-flex">
                        <button class="btn btn-primary" type="submit">{{ $itemId ? 'Update' : 'Save' }}</button>
                        @if($itemId)<button wire:click.prevent="resetFields" class="btn btn-secondary ms-2" type="button">Cancel</button>@endif
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8 mb-5">
        <div class="card">
            <div class="card-header"><h4 class="mb-0">{{ $page }} List (shown on About page)</h4></div>
            <div class="card-body">
                <table class="table mb-0 table-centered">
                    <thead class="table-light"><tr><th>#</th><th>Text</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr wire:key="al-{{ $item->id }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->name }}</td>
                            <td class="text-nowrap">
                                <button wire:click="edit({{ $item->id }})" class="btn btn-primary btn-sm"><i class="icon-edit feather"></i></button>
                                <button wire:click="getDeleteId({{ $item->id }})" data-bs-toggle="modal" data-bs-target="#deleteModal" class="btn btn-danger btn-sm"><i class="icon-trash-2 feather"></i></button>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center">No items found!!</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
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
</div>
