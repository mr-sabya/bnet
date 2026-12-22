<div class="row">
    <div class="col-lg-4 mb-5">
        <div class="card">
            <div class="card-header"><h4 class="mb-0">{{ $faqId ? 'Update' : 'Add' }} {{ $page }}</h4></div>
            <div class="card-body">
                <form wire:submit.prevent="store">
                    <div class="mb-3">
                        <label class="form-label">Question</label>
                        <input type="text" class="form-control" wire:model="question" placeholder="Question">
                        @error('question') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Answer</label>
                        <textarea class="form-control" rows="5" wire:model="answer" placeholder="Answer"></textarea>
                        @error('answer') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="d-flex">
                        <button class="btn btn-primary" type="submit">{{ $faqId ? 'Update' : 'Save' }}</button>
                        @if($faqId)
                        <button wire:click.prevent="resetFields" class="btn btn-secondary ms-2" type="button">Cancel</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8 mb-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">{{ $page }} List</h4>
                <input type="text" class="form-control w-50" placeholder="Search question" wire:model.live.debounce.300ms="search">
            </div>
            <div class="card-body">
                <div class="table-responsive table-card mt-0">
                    <table class="table mb-0 table-centered">
                        <thead class="table-light"><tr><th>#</th><th>Question</th><th>Answer</th><th>Action</th></tr></thead>
                        <tbody>
                            @forelse($faqs as $faq)
                            <tr wire:key="faq-{{ $faq->id }}">
                                <td>{{ $faq->id }}</td>
                                <td>{{ $faq->question }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($faq->answer, 60) }}</td>
                                <td class="text-nowrap">
                                    <button wire:click="edit({{ $faq->id }})" class="btn btn-primary btn-sm"><i class="icon-edit feather"></i></button>
                                    <button wire:click="getDeleteId({{ $faq->id }})" data-bs-toggle="modal" data-bs-target="#deleteModal" class="btn btn-danger btn-sm"><i class="icon-trash-2 feather"></i></button>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center">No {{ $page }} found!!</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">{{ $faqs->links() }}</div>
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
