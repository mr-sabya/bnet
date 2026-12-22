<div>
    <div class="row mb-4">
        @foreach(\App\Models\Quote::STATUSES as $key => $label)
        <div class="col-6 col-lg-3">
            <div class="card mb-3" role="button" wire:click="$set('statusFilter', '{{ $statusFilter === $key ? '' : $key }}')">
                <div class="card-body d-flex justify-content-between align-items-center {{ $statusFilter === $key ? 'border border-' . \App\Models\Quote::STATUS_COLORS[$key] : '' }}">
                    <span class="text-muted fw-semibold">{{ $label }}</span>
                    <h3 class="mb-0 text-{{ \App\Models\Quote::STATUS_COLORS[$key] }}">{{ $counts[$key] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">{{ $page }} List</h4>
        </div>
        <div class="card-body">
            <div class="mb-4 d-lg-flex justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <select class="form-control" wire:model.live="shortby">
                        <option value="id">ID</option>
                        <option value="name">Name</option>
                        <option value="created_at">Date</option>
                        <option value="status">Status</option>
                    </select>
                    <select class="form-control" wire:model.live="short">
                        <option value="ASC">Ascending</option>
                        <option value="DESC">Descending</option>
                    </select>
                    <button wire:click="clearShort" class="btn btn-primary">Clear</button>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <p class="m-0">Search</p>
                    <input type="text" class="form-control" placeholder="Name, phone, address" wire:model.live.debounce.300ms="search">
                </div>
            </div>

            <div class="table-responsive table-card mt-0">
                <table class="table mb-0 text-nowrap table-centered">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Package</th>
                            <th>Area</th><th>Address</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($quotes as $item)
                        <tr wire:key="quote-{{ $item->id }}">
                            <td>{{ $item->id }}</td>
                            <td>
                                <h6 class="mb-0">{{ $item->name }}</h6>
                                @if($item->email)<small class="text-muted">{{ $item->email }}</small>@endif
                            </td>
                            <td><a href="tel:{{ $item->phone }}">{{ $item->phone }}</a></td>
                            <td>{{ $item->package->name ?? '-' }}</td>
                            <td>{{ collect([$item->city->name ?? null, $item->district->name ?? null])->filter()->implode(', ') ?: '-' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($item->address, 30) }}</td>
                            <td>
                                <select class="form-select form-select-sm w-auto" wire:change="quickStatus({{ $item->id }}, $event.target.value)">
                                    @foreach(\App\Models\Quote::STATUSES as $key => $label)
                                    <option value="{{ $key }}" @selected($item->status === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>{{ $item->created_at->format('d M Y, h:i A') }}</td>
                            <td>
                                <button wire:click="view({{ $item->id }})" class="btn btn-primary btn-sm" title="Details">
                                    <i class="icon-eye feather"></i>
                                </button>
                                <button wire:click="getDeleteId({{ $item->id }})" data-bs-toggle="modal" data-bs-target="#deleteModal" class="btn btn-danger btn-sm">
                                    <i class="icon-trash-2 feather"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">No {{ $page }} found!!</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $quotes->links() }}
        </div>
    </div>

    @if($quote)
    <div class="card mt-4 border border-primary">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Request #{{ $quote->id }} — {{ $quote->name }}</h4>
            <button class="btn btn-secondary btn-sm" wire:click="closeView">Close</button>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Phone:</strong> <a href="tel:{{ $quote->phone }}">{{ $quote->phone }}</a></p>
                    <p><strong>Email:</strong> {{ $quote->email ?: '-' }}</p>
                    <p><strong>Package:</strong> {{ $quote->package->name ?? '-' }} @if($quote->package)({{ $quote->package->bandwidth }}, ৳{{ $quote->package->price }})@endif</p>
                    <p><strong>Area:</strong> {{ collect([$quote->city->name ?? null, $quote->district->name ?? null])->filter()->implode(', ') ?: '-' }}</p>
                    <p><strong>Address:</strong> {{ $quote->address }}</p>
                    <p><strong>Submitted:</strong> {{ $quote->created_at->format('d M Y, h:i A') }}</p>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-control" wire:model="status">
                            @foreach(\App\Models\Quote::STATUSES as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Internal note</label>
                        <textarea class="form-control" rows="3" wire:model="note"></textarea>
                        @error('note') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <button class="btn btn-primary" wire:click="update">Save</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div wire:ignore.self class="modal fade" id="deleteModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Confirm</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h4 class="text-center">Are you sure want to delete?</h4>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close-btn" data-bs-dismiss="modal">Close</button>
                    <button type="button" wire:click.prevent="delete()" class="btn btn-danger close-modal" data-bs-dismiss="modal">Yes, Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>
