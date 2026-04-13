@extends('layouts.dashboard')

@section('page-title', 'Generate Salary')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-3">
        <h5 style="color:#003778;">Generate Staff Salary</h5>
        <form method="POST" action="{{ route('pos.salary.generate.store') }}" class="row g-2 mt-1">
            @csrf
            <div class="col-md-3">
                <select name="staff_id" class="form-select" required>
                    <option value="">Select Staff</option>
                    @foreach($staffMembers as $staff)
                        <option value="{{ $staff->id }}">{{ $staff->name }} ({{ $staff->designation ?: 'Staff' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="month" class="form-control" min="1" max="12" value="{{ old('month', now()->month) }}" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="year" class="form-control" min="2020" max="2100" value="{{ old('year', now()->year) }}" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="amount" class="form-control" min="0" placeholder="Amount" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Generate Salary</button>
            </div>
            <div class="col-12">
                <input type="text" name="notes" class="form-control" placeholder="Notes (optional)">
            </div>
        </form>
    </div>

    <form method="GET" action="{{ route('pos.salary.generate') }}" class="row g-2 mb-3">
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
            <a href="{{ route('pos.salary.generate') }}" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-light">
            <tr>
                <th>Staff</th>
                <th>Month / Year</th>
                <th>Amount</th>
                <th>Generated At</th>
                <th>Status</th>
                <th style="width: 140px;">Action</th>
            </tr>
            </thead>
            <tbody>
            @forelse($records as $record)
                <tr>
                    <td>{{ $record->staff?->name }}</td>
                    <td>{{ $record->month }}/{{ $record->year }}</td>
                    <td>PKR {{ number_format($record->amount) }}</td>
                    <td>{{ optional($record->generated_at)->format('d-m-Y H:i') ?: '-' }}</td>
                    <td><span class="badge text-bg-warning">Generated</span></td>
                    <td>
                        <form method="POST" action="{{ route('pos.salary.mark-paid', $record) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">Mark Paid</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No generated salaries found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
