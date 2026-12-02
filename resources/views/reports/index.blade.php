@extends('layouts.crm')
@section('title', 'Sales report')

@section('content')
<h1 class="h3 mb-4">Sales report</h1>

<div class="row g-3 mb-4">
    @foreach ([
        ['Total Leads', $summary['total']],
        ['Converted Leads', $summary['converted']],
        ['Lost Leads', $summary['lost']],
        ['Total Expected Revenue', number_format($summary['expected_revenue'], 2)],
        ['Total Converted Revenue', number_format($summary['converted_revenue'], 2)],
    ] as [$label, $value])
        <div class="col-6 col-lg">
            <div class="card h-100"><div class="card-body">
                <div class="text-muted small">{{ $label }}</div>
                <div class="fs-4 fw-semibold">{{ $value }}</div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header">Sales user wise report</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Sales User</th><th class="text-end">Leads</th><th class="text-end">Converted</th><th class="text-end">Revenue</th></tr></thead>
            <tbody>
            @forelse ($byUser as $row)
                <tr>
                    <td>{{ $row->user->name ?? 'Unassigned' }}</td>
                    <td class="text-end">{{ $row->total_leads }}</td>
                    <td class="text-end">{{ $row->converted_leads }}</td>
                    <td class="text-end">{{ number_format($row->revenue, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No data yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
