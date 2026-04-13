@extends('layouts.dashboard')

@section('page-title', 'Expenses')

@section('content')
    @if (! $showForm)
        @php
            $totalExpenses = $allExpenses->count();
            $totalAmount = (int) $allExpenses->sum('amount');
            $monthAmount = (int) $allExpenses->where('expense_date', '>=', now()->startOfMonth()->toDateString())->sum('amount');
            $todayAmount = (int) $allExpenses->where('expense_date', now()->toDateString())->sum('amount');
        @endphp

        @if (session('success'))
            <div class="alert alert-success" style="margin-bottom:12px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="background:#eaf3ff;">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Total Expense Entries</h6>
                        <h4 class="mb-0" style="color:#003778;">{{ $totalExpenses }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="background:#fef2f2;">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Total Expense</h6>
                        <h4 class="mb-0 text-danger">PKR {{ number_format($totalAmount) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="background:#fffbea;">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">This Month</h6>
                        <h4 class="mb-0" style="color:#003778;">PKR {{ number_format($monthAmount) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="background:#f3e8ff;">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Today</h6>
                        <h4 class="mb-0" style="color:#6d28d9;">PKR {{ number_format($todayAmount) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0" style="color:#003778;">Expense Table</h5>
            <a href="{{ route('pos.expenses.create') }}" class="btn btn-primary">Add Expense</a>
        </div>

        <form method="GET" action="{{ route('pos.expenses') }}" class="row g-2 mb-3">
            <div class="col-md-5">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Search by title or notes"
                >
            </div>
            <div class="col-md-2">
                <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary w-100">Search / Filter</button>
                <a href="{{ route('pos.expenses') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>

        <div class="d-flex gap-2 mb-3">
            <a
                href="{{ route('pos.expenses.export.excel', ['q' => $search, 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}"
                class="btn btn-success btn-sm"
            >
                Download Excel
            </a>
            <a
                href="{{ route('pos.expenses.export.pdf', ['q' => $search, 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}"
                class="btn btn-danger btn-sm"
            >
                Download PDF
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Notes</th>
                    <th style="width: 200px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($expenses as $expense)
                    <tr>
                        <td>{{ $expense->title }}</td>
                        <td><span class="badge text-bg-danger">PKR {{ number_format($expense->amount) }}</span></td>
                        <td>{{ optional($expense->expense_date)->format('d-m-Y') }}</td>
                        <td>{{ $expense->notes ?: '-' }}</td>
                        <td>
                            <a href="{{ route('pos.expenses.edit', $expense) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('pos.expenses.destroy', $expense) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No expense records found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    @else
        @php
            $isEdit = $editExpense !== null;
            $formAction = $isEdit ? route('pos.expenses.update', $editExpense) : route('pos.expenses.store');
        @endphp

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ $formAction }}" class="row g-3">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="col-md-6">
                <label class="form-label">Expense Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $editExpense?->title) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Amount</label>
                <input type="number" min="0" name="amount" class="form-control" value="{{ old('amount', $editExpense?->amount ?? 0) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Expense Date</label>
                <input type="date" name="expense_date" class="form-control" value="{{ old('expense_date', optional($editExpense?->expense_date)->format('Y-m-d') ?? now()->toDateString()) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $editExpense?->notes) }}</textarea>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update Expense' : 'Add Expense' }}</button>
                <a href="{{ route('pos.expenses') }}" class="btn btn-secondary">Back to Expense Table</a>
            </div>
        </form>
    @endif
@endsection
