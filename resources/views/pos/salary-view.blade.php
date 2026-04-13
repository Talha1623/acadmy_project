@extends('layouts.dashboard')

@section('page-title', 'Salary Record Detail')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="m-0" style="color:#003778;">Salary Record</h4>
            <small class="text-muted">Staff salary detail view</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('pos.salary.print', $record) }}" target="_blank" class="btn btn-dark btn-sm">Print</a>
            <a href="{{ route('pos.salary.paid') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 style="color:#003778;">Staff Info</h6>
                    <p class="mb-1"><strong>Name:</strong> {{ $record->staff?->name ?: '-' }}</p>
                    <p class="mb-1"><strong>Designation:</strong> {{ $record->staff?->designation ?: '-' }}</p>
                    <p class="mb-1"><strong>Phone:</strong> {{ $record->staff?->phone ?: '-' }}</p>
                    <p class="mb-0"><strong>Email:</strong> {{ $record->staff?->email ?: '-' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 style="color:#003778;">Salary Info</h6>
                    <p class="mb-1"><strong>Month / Year:</strong> {{ $record->month }}/{{ $record->year }}</p>
                    <p class="mb-1"><strong>Amount:</strong> PKR {{ number_format($record->amount) }}</p>
                    <p class="mb-1"><strong>Status:</strong> <span class="badge text-bg-success">{{ ucfirst($record->status) }}</span></p>
                    <p class="mb-1"><strong>Generated At:</strong> {{ optional($record->generated_at)->format('d-m-Y H:i') ?: '-' }}</p>
                    <p class="mb-0"><strong>Paid At:</strong> {{ optional($record->paid_at)->format('d-m-Y H:i') ?: '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-3">
        <div class="card-body">
            <h6 style="color:#003778;">Notes</h6>
            <p class="mb-0">{{ $record->notes ?: '-' }}</p>
        </div>
    </div>
@endsection
