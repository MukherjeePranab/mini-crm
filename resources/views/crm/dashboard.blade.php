@extends('layouts.crm')
@section('title', 'Dashboard')

@section('content')
<h1 class="h3 mb-4">Dashboard</h1>

<div class="row g-3 mb-4">
    @foreach ([
        ['Total Leads', $stats['total'], 'primary'],
        ['New Leads', $stats['new'], 'info'],
        ['Follow-ups Today', $stats['followToday'], 'warning'],
        ['Converted Leads', $stats['converted'], 'success'],
    ] as [$label, $value, $color])
        <div class="col-6 col-lg-3">
            <div class="card border-{{ $color }} h-100">
                <div class="card-body">
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="display-6 text-{{ $color }}">{{ $value }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Recent leads</span>
        <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary">View all leads</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Name</th><th>Company</th><th>Status</th><th>Assigned to</th><th>Created</th></tr></thead>
            <tbody>
            @forelse ($recentLeads as $lead)
                <tr>
                    <td><a href="{{ route('leads.show', $lead) }}">{{ $lead->name }}</a></td>
                    <td>{{ $lead->company ?? '—' }}</td>
                    <td><span class="badge {{ $lead->statusBadgeClass() }}">{{ ucfirst($lead->status) }}</span></td>
                    <td>{{ $lead->user->name ?? 'Unassigned' }}</td>
                    <td>{{ $lead->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No leads yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
