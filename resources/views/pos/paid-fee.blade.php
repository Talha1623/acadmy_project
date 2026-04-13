@extends('layouts.dashboard')

@section('page-title', 'Paid Fee')

@section('content')
    @if (session('success'))
        <div class="alert alert-success" style="margin-bottom:12px;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger" style="margin-bottom:12px;">
            {{ session('error') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="m-0" style="color:#003778;">Fully Paid Students</h5>
        <span class="badge text-bg-success">Count: {{ $students->count() }}</span>
    </div>

    <form method="GET" action="{{ route('pos.paid-fee') }}" class="row g-2 mb-3">
        <div class="col-md-9">
            <input
                type="text"
                name="q"
                class="form-control"
                value="{{ $search }}"
                placeholder="Search by name, father name, cell, phone"
            >
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary w-100">Search</button>
            <a href="{{ route('pos.paid-fee') }}" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-light">
            <tr>
                <th>Name</th>
                <th>Total Fee</th>
                <th>Paid Fee</th>
                <th>Remaining Fee</th>
                <th>Status</th>
                <th style="width: 280px;">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>PKR {{ number_format($student->total_fee) }}</td>
                    <td><span class="badge text-bg-success">PKR {{ number_format($student->paid_fee) }}</span></td>
                    <td><span class="badge text-bg-secondary">PKR {{ number_format($student->remaining_fee) }}</span></td>
                    <td>
                        @if($student->certificate_issued_at)
                            <span class="badge text-bg-success">Issued</span>
                        @else
                            <span class="badge text-bg-warning">Pending</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('pos.add-student.show', $student) }}" class="btn btn-sm btn-outline-secondary">View</a>
                        <a href="{{ route('pos.add-student.print', $student) }}" target="_blank" class="btn btn-sm btn-outline-dark">Print</a>
                        @if(!$student->certificate_issued_at)
                            <form method="POST" action="{{ route('pos.paid-fee.issue-certificate', $student) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success">Issue Certificate</button>
                            </form>
                        @else
                            <button type="button" class="btn btn-sm btn-success" disabled>Certificate Issued</button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No paid fee records.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
