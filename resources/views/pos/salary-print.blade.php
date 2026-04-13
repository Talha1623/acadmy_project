<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Print - {{ $record->staff?->name }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; margin: 24px; color: #111827; }
        .title { text-align: center; margin-bottom: 14px; }
        .title h1 { margin: 0; color: #003778; font-size: 28px; text-transform: uppercase; }
        .title p { margin: 4px 0 0; color: #4b5563; }
        .print-meta { text-align: center; margin-bottom: 12px; font-size: 13px; color: #334155; }
        .print-logo { width: 70px; height: 70px; object-fit: cover; border-radius: 8px; border: 1px solid #d1d5db; margin: 0 auto 8px; display: block; }
        .box { border: 1px solid #d1d5db; border-radius: 8px; padding: 12px; margin-bottom: 12px; }
        p { margin: 5px 0; }
        @media print {
            .no-print { display: none; }
            body { margin: 10px; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 10px;">
        <button onclick="window.print()">Print</button>
    </div>

    <div class="title">
        @if(!empty($printLogoUrl))
            <img src="{{ $printLogoUrl }}" alt="Print Logo" class="print-logo">
        @endif
        <h1>FIXIT SKILLS CENTER</h1>
        <p>Salary Payment Record</p>
    </div>

    @if(!empty($printEmail) || !empty($printPhone) || !empty($printAddress))
        <div class="print-meta">
            @if(!empty($printEmail))
                <div><strong>Email:</strong> {{ $printEmail }}</div>
            @endif
            @if(!empty($printPhone))
                <div><strong>Phone:</strong> {{ $printPhone }}</div>
            @endif
            @if(!empty($printAddress))
                <div><strong>Address:</strong> {{ $printAddress }}</div>
            @endif
        </div>
    @endif

    <div class="box">
        <p><strong>Staff Name:</strong> {{ $record->staff?->name ?: '-' }}</p>
        <p><strong>Designation:</strong> {{ $record->staff?->designation ?: '-' }}</p>
        <p><strong>Phone:</strong> {{ $record->staff?->phone ?: '-' }}</p>
        <p><strong>Email:</strong> {{ $record->staff?->email ?: '-' }}</p>
    </div>

    <div class="box">
        <p><strong>Month / Year:</strong> {{ $record->month }}/{{ $record->year }}</p>
        <p><strong>Amount:</strong> PKR {{ number_format($record->amount) }}</p>
        <p><strong>Status:</strong> {{ ucfirst($record->status) }}</p>
        <p><strong>Generated At:</strong> {{ optional($record->generated_at)->format('d-m-Y H:i') ?: '-' }}</p>
        <p><strong>Paid At:</strong> {{ optional($record->paid_at)->format('d-m-Y H:i') ?: '-' }}</p>
        <p><strong>Notes:</strong> {{ $record->notes ?: '-' }}</p>
    </div>
</body>
</html>
