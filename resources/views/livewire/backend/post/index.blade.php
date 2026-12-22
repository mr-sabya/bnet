<div>
    @if($showForm)
    <div class="row">
        <div class="col-lg-9">
            <div class="card">
                <div class="card-header"><h4 class="mb-0">{{ $postId ? 'Update' : 'Add' }} {{ $page }}</h4></div>
                <div class="card-body">
                    <form wire:submit.prevent="store">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" wire:model.live.debounce.400ms="title">
                            @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Slug</label>
                                <input type="text" class="form-control" wire:model="slug">
                                @error('slug') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <input type="text" class="form-control" wire:model="category" placeholder="Notice, Offer, Tips...">
                                @error('category') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Featured Image</label>
                            <label class="image-label">
                                <button type="button" class="btn btn-light rounded-0" wire:click="resetImage"><i class="icon-refresh-ccw feather me-2"></i>Reset</button>
                                <a href="javascript:void(0)" wire:click="openImageModal">
                                    @if($image)<img src="{{ getFileUrl($image) }}" />@else<h4>Upload Image</h4>@endif
                                </a>
                            </label>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Short excerpt</label>
                            <textarea class="form-control" rows="2" wire:model="excerpt"></textarea>
                            @error('excerpt') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <livewire:quill-text-editor wire:key="post-body-{{ $postId ?? 'new' }}" id="body" wire:model.live="body" theme="snow" />
                            @error('body') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Publish date</label>
                                <input type="datetime-local" class="form-control" wire:model="published_at">
                            </div>
                            <div class="col-md-6 mb-3 d-flex align-items-end">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="is_published" wire:model="is_published">
                                    <label class="form-check-label" for="is_published">Published</label>
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-primary" type="submit">{{ $postId ? 'Update' : 'Create' }}</button>
                        <button wire:click.prevent="cancel" class="btn btn-secondary ms-2" type="button">Cancel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">{{ $page }} List</h4>
            <div class="d-flex gap-3">
                <input type="text" class="form-control" placeholder="Search title" wire:model.live.debounce.300ms="search">
                <button class="btn btn-primary text-nowrap" wire:click="create">Add {{ $page }}</button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive table-card mt-0">
                <table class="table mb-0 table-centered">
                    <thead class="table-light"><tr><th>#</th><th>Title</th><th>Category</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse($posts as $post)
                        <tr wire:key="post-{{ $post->id }}">
                            <td>{{ $post->id }}</td>
                            <td>{{ $post->title }}</td>
                            <td>{{ $post->category ?: '-' }}</td>
                            <td><span class="badge bg-{{ $post->is_published ? 'success' : 'secondary' }}">{{ $post->is_published ? 'Published' : 'Draft' }}</span></td>
                            <td>{{ optional($post->published_at)->format('d M Y') }}</td>
                            <td class="text-nowrap">
                                <button wire:click="edit({{ $post->id }})" class="btn btn-primary btn-sm"><i class="icon-edit feather"></i></button>
                                <button wire:click="getDeleteId({{ $post->id }})" data-bs-toggle="modal" data-bs-target="#deleteModal" class="btn btn-danger btn-sm"><i class="icon-trash-2 feather"></i></button>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center">No {{ $page }} found!!</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">{{ $posts->links() }}</div>
    </div>
    @endif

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
    <x-backend.media-modal :images="$images" :selectId="$selectId" />
</div>
