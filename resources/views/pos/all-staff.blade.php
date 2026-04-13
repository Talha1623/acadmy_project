@extends('layouts.dashboard')

@section('page-title', 'All Staff')

@section('content')
    @if (! $showForm)
        @php
            $totalStaff = $allStaff->count();
            $activeStaff = $allStaff->where('status', 'active')->count();
            $inactiveStaff = $allStaff->where('status', 'inactive')->count();
            $salaryBudget = (int) $allStaff->sum('salary');
        @endphp

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="background:#eaf3ff;">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Total Staff</h6>
                        <h4 class="mb-0" style="color:#003778;">{{ $totalStaff }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="background:#f0fdf4;">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Active</h6>
                        <h4 class="mb-0 text-success">{{ $activeStaff }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="background:#fef2f2;">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Inactive</h6>
                        <h4 class="mb-0 text-danger">{{ $inactiveStaff }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="background:#fffbea;">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Salary Budget</h6>
                        <h4 class="mb-0" style="color:#003778;">PKR {{ number_format($salaryBudget) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0" style="color:#003778;">Staff Table</h5>
            <a href="{{ route('pos.all-staff.create') }}" class="btn btn-primary">Add Staff</a>
        </div>

        <form method="GET" action="{{ route('pos.all-staff') }}" class="row g-2 mb-3">
            <div class="col-md-7">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Search by name, designation, phone, email"
                >
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary w-100">Search / Filter</button>
                <a href="{{ route('pos.all-staff') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>

        <div class="d-flex gap-2 mb-3">
            <a
                href="{{ route('pos.all-staff.export.excel', ['q' => $search, 'status' => $status]) }}"
                class="btn btn-success btn-sm"
            >
                Download Excel
            </a>
            <a
                href="{{ route('pos.all-staff.export.pdf', ['q' => $search, 'status' => $status]) }}"
                class="btn btn-danger btn-sm"
            >
                Download PDF
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Salary</th>
                    <th style="width: 200px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($staffMembers as $member)
                    <tr>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->designation ?: '-' }}</td>
                        <td>{{ $member->phone ?: '-' }}</td>
                        <td>{{ $member->email ?: '-' }}</td>
                        <td>
                            <span class="badge {{ $member->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ ucfirst($member->status) }}
                            </span>
                        </td>
                        <td>PKR {{ number_format($member->salary) }}</td>
                        <td>
                            <a href="{{ route('pos.all-staff.edit', $member) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('pos.all-staff.destroy', $member) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No staff found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    @else
        @php
            $isEdit = $editStaff !== null;
            $formAction = $isEdit ? route('pos.all-staff.update', $editStaff) : route('pos.all-staff.store');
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
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $editStaff?->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Father Name</label>
                <input type="text" name="father_name" class="form-control" value="{{ old('father_name', $editStaff?->father_name) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">CNIC</label>
                <input type="text" name="cnic" class="form-control" value="{{ old('cnic', $editStaff?->cnic) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $editStaff?->phone) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $editStaff?->email) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Designation</label>
                <input type="text" name="designation" class="form-control" value="{{ old('designation', $editStaff?->designation) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Salary</label>
                <input type="number" min="0" name="salary" class="form-control" value="{{ old('salary', $editStaff?->salary ?? 0) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="active" {{ old('status', $editStaff?->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $editStaff?->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Join Date</label>
                <input type="date" name="join_date" class="form-control" value="{{ old('join_date', optional($editStaff?->join_date)->format('Y-m-d')) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $editStaff?->address) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $editStaff?->notes) }}</textarea>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update Staff' : 'Add Staff' }}</button>
                <a href="{{ route('pos.all-staff') }}" class="btn btn-secondary">Back to Staff Table</a>
            </div>
        </form>
    @endif
@endsection
