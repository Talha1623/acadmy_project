@extends('layouts.dashboard')

@section('page-title', 'Remaining Fee')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="m-0" style="color:#003778;">Remaining Fee Students</h5>
        <span class="badge text-bg-warning">Count: {{ $students->count() }}</span>
    </div>

    <form method="GET" action="{{ route('pos.remaining-fee') }}" class="row g-2 mb-3">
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
            <a href="{{ route('pos.remaining-fee') }}" class="btn btn-outline-secondary w-100">Reset</a>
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
                <th style="width: 280px;">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>PKR {{ number_format($student->total_fee) }}</td>
                    <td><span class="badge text-bg-success">PKR {{ number_format($student->paid_fee) }}</span></td>
                    <td><span class="badge text-bg-danger">PKR {{ number_format($student->remaining_fee) }}</span></td>
                    <td>
                        <a href="{{ route('pos.add-student.show', $student) }}" class="btn btn-sm btn-outline-secondary">View</a>
                        <a href="{{ route('pos.add-student.edit', $student) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <button
                            type="button"
                            class="btn btn-sm btn-success"
                            data-bs-toggle="modal"
                            data-bs-target="#payFeeModal{{ $student->id }}"
                        >
                            Add Payment
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">No remaining fee records.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @foreach($students as $student)
        <div class="modal fade" id="payFeeModal{{ $student->id }}" tabindex="-1" aria-labelledby="payFeeModalLabel{{ $student->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="payFeeModalLabel{{ $student->id }}">Add Fee Payment</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" action="{{ route('pos.remaining-fee.settle', $student) }}">
                        @csrf
                        <div class="modal-body">
                            <p class="mb-2"><strong>Student:</strong> {{ $student->name }}</p>
                            <p class="mb-3"><strong>Remaining:</strong> PKR {{ number_format($student->remaining_fee) }}</p>
                            <label class="form-label">How much fee to collect?</label>
                            <input
                                type="number"
                                name="pay_amount"
                                min="1"
                                max="{{ $student->remaining_fee }}"
                                class="form-control"
                                placeholder="Enter amount"
                                required
                            >
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">Save Payment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
