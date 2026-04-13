<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Export</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #111827; font-size: 12px; }
        h2 { margin: 0 0 6px 0; color: #003778; }
        p { margin: 0 0 10px 0; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; vertical-align: top; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h2>All Staff Export</h2>
    <p>Generated: {{ $generatedAt->format('d-m-Y h:i A') }}</p>

    <table>
        <thead>
        <tr>
            <th>Name</th>
            <th>Father Name</th>
            <th>CNIC</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Designation</th>
            <th>Salary</th>
            <th>Status</th>
            <th>Join Date</th>
        </tr>
        </thead>
        <tbody>
        @forelse($staffMembers as $staff)
            <tr>
                <td>{{ $staff->name }}</td>
                <td>{{ $staff->father_name }}</td>
                <td>{{ $staff->cnic }}</td>
                <td>{{ $staff->phone }}</td>
                <td>{{ $staff->email }}</td>
                <td>{{ $staff->designation }}</td>
                <td>{{ number_format((int) $staff->salary) }}</td>
                <td>{{ ucfirst((string) $staff->status) }}</td>
                <td>{{ optional($staff->join_date)->format('d-m-Y') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align: center; color: #6b7280;">No staff found for selected filters.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
