@extends('backend.layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $quoteCounts = \App\Models\Quote::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
    $stats = [
        ['label' => 'New Requests', 'value' => $quoteCounts['new'] ?? 0, 'color' => 'danger'],
        ['label' => 'Today', 'value' => \App\Models\Quote::whereDate('created_at', today())->count(), 'color' => 'primary'],
        ['label' => 'This Month', 'value' => \App\Models\Quote::whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->count(), 'color' => 'info'],
        ['label' => 'Connected', 'value' => $quoteCounts['connected'] ?? 0, 'color' => 'success'],
    ];
    $latest = \App\Models\Quote::with('package')->latest()->take(8)->get();
@endphp
<div class="main">
    <div class="row">
        @foreach($stats as $stat)
        <div class="col-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted fw-semibold">{{ $stat['label'] }}</span>
                    <h2 class="mb-0 mt-2 text-{{ $stat['color'] }}">{{ $stat['value'] }}</h2>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Latest Connection Requests</h4>
                    <a href="{{ route('admin.quote.index') }}" wire:navigate class="btn btn-primary btn-sm">View all</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0 text-nowrap table-centered">
                            <thead class="table-light">
                                <tr><th>Name</th><th>Phone</th><th>Package</th><th>Status</th><th>Date</th></tr>
                            </thead>
                            <tbody>
                                @forelse($latest as $q)
                                <tr>
                                    <td>{{ $q->name }}</td>
                                    <td>{{ $q->phone }}</td>
                                    <td>{{ $q->package->name ?? '-' }}</td>
                                    <td><span class="badge bg-{{ \App\Models\Quote::STATUS_COLORS[$q->status] ?? 'secondary' }}">{{ \App\Models\Quote::STATUSES[$q->status] ?? $q->status }}</span></td>
                                    <td>{{ $q->created_at->diffForHumans() }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center">No requests yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h4 class="mb-0">Overview</h4></div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex justify-content-between py-2 border-bottom"><span>Packages</span><strong>{{ \App\Models\Package::count() }}</strong></li>
                        <li class="d-flex justify-content-between py-2 border-bottom"><span>Services</span><strong>{{ \App\Models\Service::count() }}</strong></li>
                        <li class="d-flex justify-content-between py-2 border-bottom"><span>FTP Servers</span><strong>{{ \App\Models\FtpServer::count() }}</strong></li>
                        <li class="d-flex justify-content-between py-2 border-bottom"><span>Live TV links</span><strong>{{ \App\Models\LiveTv::count() }}</strong></li>
                        <li class="d-flex justify-content-between py-2"><span>Total requests</span><strong>{{ $quoteCounts->sum() }}</strong></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
