@extends('layouts.crm')
@section('title', 'Follow-ups')

@section('content')
<h1 class="h3 mb-3">Follow-ups due today and overdue</h1>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Due</th><th>Lead</th><th>Notes</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($followUps as $f)
                <tr>
                    <td class="text-nowrap">{{ $f->follow_up_date->format('d M Y') }}</td>
                    <td><a href="{{ route('leads.show', $f->lead) }}">{{ $f->lead->name }}</a></td>
                    <td>{{ $f->notes ?? '—' }}</td>
                    <td>
                        @if ($f->isOverdue())
                            <span class="badge text-bg-danger">Overdue</span>
                        @else
                            <span class="badge text-bg-warning">Today</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('followups.complete', $f) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-success">Mark completed</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Nothing due. You're all caught up.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $followUps->links('pagination::bootstrap-5') }}</div>
@endsection
