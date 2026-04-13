<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students Export</title>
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
    <h2>Students Table Export</h2>
    <p>Generated: {{ $generatedAt->format('d-m-Y h:i A') }}</p>

    <table>
        <thead>
        <tr>
            <th>S.No</th>
            <th>Code</th>
            <th>Name</th>
            <th>Father Name</th>
            <th>CNIC</th>
            <th>Cell</th>
            <th>Phone</th>
            <th>Paid Fee</th>
            <th>Remaining</th>
            <th>Date</th>
        </tr>
        </thead>
        <tbody>
        @forelse($students as $student)
            <tr>
                <td>{{ $student->serial_no }}</td>
                <td>{{ $student->student_code }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->father_name }}</td>
                <td>{{ $student->cnic }}</td>
                <td>{{ $student->cell }}</td>
                <td>{{ $student->phone }}</td>
                <td>{{ number_format((int) $student->paid_fee) }}</td>
                <td>{{ number_format((int) $student->remaining_fee) }}</td>
                <td>{{ optional($student->created_at)->format('d-m-Y') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="10" style="text-align: center; color: #6b7280;">No students found for selected filters.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
