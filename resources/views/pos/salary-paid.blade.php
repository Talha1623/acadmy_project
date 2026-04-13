@extends('layouts.dashboard')

@section('page-title', 'Paid Salary')

@section('content')
    @php
        $totalPaidRecords = $records->count();
        $totalPaidAmount = (int) $records->sum('amount');
        $currentMonthPaid = (int) $records
            ->where('month', now()->month)
            ->where('year', now()->year)
            ->sum('amount');
        $averagePaid = $totalPaidRecords > 0 ? (int) round($totalPaidAmount / $totalPaidRecords) : 0;
    @endphp

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="background:#eaf3ff;">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Paid Records</h6>
                    <h4 class="mb-0" style="color:#003778;">{{ $totalPaidRecords }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="background:#f0fdf4;">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Total Paid Amount</h6>
                    <h4 class="mb-0 text-success">PKR {{ number_format($totalPaidAmount) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="background:#fffbea;">
                <div class="card-body">
                    <h6 class="text-muted mb-1">This Month Paid</h6>
                    <h4 class="mb-0" style="color:#003778;">PKR {{ number_format($currentMonthPaid) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="background:#f8fafc;">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Avg Per Payment</h6>
                    <h4 class="mb-0" style="color:#334155;">PKR {{ number_format($averagePaid) }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="m-0" style="color:#003778;">Paid Salary Records</h5>
        <span class="badge text-bg-success">Count: {{ $records->count() }}</span>
    </div>

    <form method="GET" action="{{ route('pos.salary.paid') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="q" class="form-control" value="{{ $search }}" placeholder="Search staff name or designation">
        </div>
        <div class="col-md-2">
            <input type="number" name="month" class="form-control" value="{{ $month ?: '' }}" min="1" max="12" placeholder="Month (all = blank)">
        </div>
        <div class="col-md-2">
            <input type="number" name="year" class="form-control" value="{{ $year ?: '' }}" min="2020" max="2100" placeholder="Year (all = blank)">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
            <a href="{{ route('pos.salary.paid') }}" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-light">
            <tr>
                <th>Staff</th>
                <th>Month / Year</th>
                <th>Amount</th>
                <th>Paid At</th>
                <th>Status</th>
                <th style="width: 180px;">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($records as $record)
                <tr>
                    <td>{{ $record->staff?->name }}</td>
                    <td>{{ $record->month }}/{{ $record->year }}</td>
                    <td>PKR {{ number_format($record->amount) }}</td>
                    <td>{{ optional($record->paid_at)->format('d-m-Y H:i') ?: '-' }}</td>
                    <td><span class="badge text-bg-success">Paid</span></td>
                    <td>
                        <a href="{{ route('pos.salary.show', $record) }}" class="btn btn-sm btn-outline-secondary">View</a>
                        <a href="{{ route('pos.salary.print', $record) }}" target="_blank" class="btn btn-sm btn-outline-dark">Print</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No paid salary records found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
