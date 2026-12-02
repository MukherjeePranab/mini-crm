@extends('layouts.crm')
@section('title', $lead->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ $lead->name }} <span class="badge {{ $lead->statusBadgeClass() }} fs-6">{{ ucfirst($lead->status) }}</span></h1>
    <div class="d-flex gap-2">
        @if (auth()->user()->isAdmin())
            <a href="{{ route('leads.edit', $lead) }}" class="btn btn-outline-secondary">Edit</a>
        @endif
        <a href="{{ route('leads.index') }}" class="btn btn-outline-dark">Back to leads</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header">Lead details</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Email:</strong> {{ $lead->email }}</li>
                <li class="list-group-item"><strong>Phone:</strong> {{ $lead->phone }}</li>
                <li class="list-group-item"><strong>Company:</strong> {{ $lead->company ?? '—' }}</li>
                <li class="list-group-item"><strong>Source:</strong> {{ ucfirst($lead->source) }}</li>
                <li class="list-group-item"><strong>Expected value:</strong> {{ number_format($lead->expected_value, 2) }}</li>
                <li class="list-group-item"><strong>Assigned to:</strong> {{ $lead->user->name ?? 'Unassigned' }}</li>
                <li class="list-group-item"><strong>Created:</strong> {{ $lead->created_at->format('d M Y, h:i A') }}</li>
            </ul>
        </div>

        <div class="card">
            <div class="card-header">Change status</div>
            <div class="card-body">
                @php $next = $lead->allowedNextStatuses(); @endphp
                @if ($next)
                    <form method="POST" action="{{ route('leads.status', $lead) }}" class="d-flex gap-2">
                        @csrf @method('PATCH')
                        <select name="status" class="form-select">
                            @foreach ($next as $s)
                                <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-primary">Update</button>
                    </form>
                    <div class="form-text mt-2">Flow: new → contacted → qualified → converted / lost</div>
                @else
                    <p class="mb-0 text-muted">This lead is {{ $lead->status }}. No further status changes.
                        @if ($lead->status === 'converted') It counts in the sales report. @endif
                    </p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header">Add follow-up</div>
            <div class="card-body">
                <form method="POST" action="{{ route('followups.store', $lead) }}">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-4">
                            <input type="date" name="follow_up_date" value="{{ old('follow_up_date', today()->toDateString()) }}" class="form-control">
                        </div>
                        <div class="col-md-8">
                            <input type="text" name="notes" value="{{ old('notes') }}" class="form-control" placeholder="Notes (e.g. Call about pricing)">
                        </div>
                    </div>
                    <button class="btn btn-primary btn-sm mt-2">Add follow-up</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Follow-up history</div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead><tr><th>Date</th><th>Notes</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($followUps as $f)
                        <tr>
                            <td class="text-nowrap">{{ $f->follow_up_date->format('d M Y') }}</td>
                            <td>{{ $f->notes ?? '—' }}</td>
                            <td>
                                @if ($f->status === 'completed')
                                    <span class="badge text-bg-success">Completed</span>
                                @elseif ($f->isOverdue())
                                    <span class="badge text-bg-danger">Overdue</span>
                                @else
                                    <span class="badge text-bg-warning">Pending</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ($f->status === 'pending')
                                    <form method="POST" action="{{ route('followups.complete', $f) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-success">Mark completed</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No follow-ups yet. Add the first one above.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
