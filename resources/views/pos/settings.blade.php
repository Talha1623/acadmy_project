@extends('layouts.dashboard')

@section('page-title', 'Setting')

@section('content')
    <p style="margin-top: 0; color: #6b7280;">Update sidebar and print settings from here.</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('pos.settings.update') }}" enctype="multipart/form-data" class="row g-3" style="max-width: 760px;">
        @csrf

        <div class="col-md-6">
            <label class="form-label">Sidebar Title</label>
            <input type="text" name="sidebar_title" class="form-control" value="{{ old('sidebar_title', $sidebarTitle) }}" placeholder="Fixit POS" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Panel Label</label>
            <input type="text" name="sidebar_panel" class="form-control" value="{{ old('sidebar_panel', $sidebarPanel) }}" placeholder="ADMIN PANEL" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Sidebar Logo (jpg/png/webp)</label>
            <input type="file" name="sidebar_logo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            <small class="text-muted">Recommended square logo, max 2MB.</small>
        </div>

        <div class="col-md-6">
            <label class="form-label d-block">Current Logo</label>
            @if(!empty($sidebarLogo))
                <img src="{{ asset('storage/' . $sidebarLogo) }}" alt="Sidebar Logo" style="width:72px;height:72px;object-fit:cover;border-radius:10px;border:1px solid #d1d5db;padding:4px;">
            @else
                <div class="text-muted">No logo uploaded yet.</div>
            @endif
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </div>

        <div class="col-12"><hr></div>

        <div class="col-12">
            <h5 style="color:#003778; margin:0;">Print Setting</h5>
            <small class="text-muted">These fields appear at the top of Paid Salary print.</small>
        </div>

        <div class="col-md-6">
            <label class="form-label">Print Logo (jpg/png/webp)</label>
            <input type="file" name="print_logo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        </div>

        <div class="col-md-6">
            <label class="form-label d-block">Current Print Logo</label>
            @if(!empty($printLogo))
                <img src="{{ asset('storage/' . $printLogo) }}" alt="Print Logo" style="width:72px;height:72px;object-fit:cover;border-radius:10px;border:1px solid #d1d5db;padding:4px;">
            @else
                <div class="text-muted">No print logo uploaded yet.</div>
            @endif
        </div>

        <div class="col-md-4">
            <label class="form-label">Print Email</label>
            <input type="email" name="print_email" class="form-control" value="{{ old('print_email', $printEmail) }}" placeholder="support@example.com">
        </div>

        <div class="col-md-4">
            <label class="form-label">Print Phone</label>
            <input type="text" name="print_phone" class="form-control" value="{{ old('print_phone', $printPhone) }}" placeholder="+92 300 0000000">
        </div>

        <div class="col-md-4">
            <label class="form-label">Print Address</label>
            <input type="text" name="print_address" class="form-control" value="{{ old('print_address', $printAddress) }}" placeholder="Center address">
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Save Print Setting</button>
        </div>
    </form>

    @if($canManageUsers ?? false)
        <hr style="margin: 20px 0;">
        <h5 style="color:#003778; margin-bottom:10px;">Add New User / Admin</h5>
        <p class="text-muted" style="margin-top:0;">Admin can create users and assign their role access from here.</p>

        <form method="POST" action="{{ route('pos.settings.users.store') }}" class="row g-3" style="max-width: 760px;">
            @csrf
            <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>Manager</option>
                    <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="admission" {{ old('role') === 'admission' ? 'selected' : '' }}>Admission (Only Student Record)</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-success">Create User</button>
            </div>
        </form>
    @endif
@endsection
