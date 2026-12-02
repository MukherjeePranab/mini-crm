@extends('layouts.crm')
@section('title', 'Leads')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Leads</h1>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('leads.create') }}" class="btn btn-primary">Add lead</a>
    @endif
</div>

<form method="GET" class="card card-body mb-3">
    <div class="row g-2">
        <div class="col-md-3">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach (\App\Models\Lead::STATUSES as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        @if (auth()->user()->isAdmin())
            <div class="col-md-2">
                <select name="user_id" class="form-select">
                    <option value="">All sales users</option>
                    @foreach ($salesUsers as $u)
                        <option value="{{ $u->id }}" @selected((string) request('user_id') === (string) $u->id)>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="col-md-2">
            <select name="source" class="form-select">
                <option value="">All sources</option>
                @foreach (\App\Models\Lead::SOURCES as $s)
                    <option value="{{ $s }}" @selected(request('source') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <input type="date" name="from" value="{{ request('from') }}" class="form-control" title="Created from">
            <input type="date" name="to" value="{{ request('to') }}" class="form-control" title="Created to">
        </div>
    </div>
    <div class="mt-2 d-flex gap-2">
        <button class="btn btn-dark btn-sm">Apply filters</button>
        <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr><th>Name</th><th>Contact</th><th>Source</th><th>Status</th><th>Expected value</th><th>Assigned to</th><th>Created</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            @forelse ($leads as $lead)
                <tr>
                    <td>
                        <a href="{{ route('leads.show', $lead) }}" class="fw-semibold">{{ $lead->name }}</a>
                        <div class="small text-muted">{{ $lead->company }}</div>
                    </td>
                    <td class="small">{{ $lead->email }}<br>{{ $lead->phone }}</td>
                    <td>{{ ucfirst($lead->source) }}</td>
                    <td><span class="badge {{ $lead->statusBadgeClass() }}">{{ ucfirst($lead->status) }}</span></td>
                    <td>{{ number_format($lead->expected_value, 2) }}</td>
                    <td>{{ $lead->user->name ?? 'Unassigned' }}</td>
                    <td>{{ $lead->created_at->format('d M Y') }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('leads.show', $lead) }}" class="btn btn-sm btn-outline-primary">View</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('leads.edit', $lead) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('leads.destroy', $lead) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this lead and its follow-ups?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No leads match your filters.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $leads->links('pagination::bootstrap-5') }}</div>
@endsection
