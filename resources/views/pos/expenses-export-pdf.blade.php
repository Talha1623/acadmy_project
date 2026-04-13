<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expenses Export</title>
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
    <h2>Expenses Export</h2>
    <p>Generated: {{ $generatedAt->format('d-m-Y h:i A') }}</p>

    <table>
        <thead>
        <tr>
            <th>Title</th>
            <th>Amount</th>
            <th>Expense Date</th>
            <th>Notes</th>
            <th>Created Date</th>
        </tr>
        </thead>
        <tbody>
        @forelse($expenses as $expense)
            <tr>
                <td>{{ $expense->title }}</td>
                <td>{{ number_format((int) $expense->amount) }}</td>
                <td>{{ optional($expense->expense_date)->format('d-m-Y') }}</td>
                <td>{{ $expense->notes }}</td>
                <td>{{ optional($expense->created_at)->format('d-m-Y') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #6b7280;">No expense records found for selected filters.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
