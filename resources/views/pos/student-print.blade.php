<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Print - {{ $student->name }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 24px;
            color: #111827;
        }
        .title {
            text-align: center;
            margin-bottom: 18px;
        }
        .title h1 {
            margin: 0 0 4px 0;
            color: #003778;
            font-size: 28px;
            text-transform: uppercase;
        }
        .title p {
            margin: 0;
            color: #4b5563;
        }
        .print-meta {
            text-align: center;
            margin-bottom: 12px;
            font-size: 13px;
            color: #334155;
        }
        .print-logo {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            margin: 0 auto 8px;
            display: block;
        }
        .box {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 12px;
        }
        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }
        .pill {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 6px;
            font-size: 12px;
            background: #f9fafb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 6px;
            font-size: 12px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #f3f4f6;
        }
        p {
            margin: 4px 0;
        }
        @media print {
            .no-print { display: none; }
            body { margin: 12px; }
        }
    </style>
</head>
<body>
    @php
        $courses = [
            'English Language Diploma',
            'Computer Courses',
            'Electrician',
            'Solar Installation',
            'CCTV Installation',
            'Mobile Repairing',
            'Graphic Designing',
            'Video Editing',
            'Forex Trading',
            'Crypto Trading',
            'Digital Marketing',
            'Amazon',
            'Shopify',
            'Facebook + Youtube Monetization',
            'Ladies Beautician',
            'Tailoring Cutting and Stitching',
            'Others',
        ];
        $documents = ['Academic Documents', 'Experience Certificate'];
        $qualification = $student->academic_qualification ?? [];
    @endphp

    <div class="no-print" style="margin-bottom: 10px;">
        <button onclick="window.print()">Print</button>
    </div>

    <div class="title">
        @if(!empty($printLogoUrl))
            <img src="{{ $printLogoUrl }}" alt="Print Logo" class="print-logo">
        @endif
        <h1>FIXIT SKILLS CENTER</h1>
        <p>Student Admission Detail</p>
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
        <p><strong>Admission For:</strong></p>
        <div class="grid-3">
            @foreach($courses as $course)
                <div class="pill">
                    {{ in_array($course, $student->admission_for ?? [], true) ? '[x]' : '[ ]' }}
                    {{ $course }}
                </div>
            @endforeach
        </div>
    </div>

    <div class="row">
        <div class="box">
            @if($student->photo_path)
                <p><img src="{{ asset('storage/' . $student->photo_path) }}" alt="Student Photo" style="width:80px; height:80px; object-fit:cover; border:1px solid #d1d5db; border-radius:6px;"></p>
            @endif
            <p><strong>S.No:</strong> {{ $student->serial_no ?? '-' }}</p>
            <p><strong>Code:</strong> {{ $student->student_code ?? '-' }}</p>
            <p><strong>Name:</strong> {{ $student->name }}</p>
            <p><strong>Father Name:</strong> {{ $student->father_name ?: '-' }}</p>
            <p><strong>CNIC:</strong> {{ $student->cnic ?: '-' }}</p>
            <p><strong>Source of Income:</strong> {{ $student->source_of_income ?: '-' }}</p>
            <p><strong>Date of Birth:</strong> {{ optional($student->date_of_birth)->format('d-m-Y') ?: '-' }}</p>
            <p><strong>Domicile:</strong> {{ $student->domicile ?: '-' }}</p>
            <p><strong>Religion:</strong> {{ $student->religion ?: '-' }}</p>
            <p><strong>Cell #:</strong> {{ $student->cell ?: '-' }}</p>
            <p><strong>Phone:</strong> {{ $student->phone ?: '-' }}</p>
        </div>
        <div class="box">
            <p><strong>Total Fee:</strong> PKR {{ number_format($student->total_fee) }}</p>
            <p><strong>Paid Fee:</strong> PKR {{ number_format($student->paid_fee) }}</p>
            <p><strong>Remaining Fee:</strong> PKR {{ number_format($student->remaining_fee) }}</p>
        </div>
    </div>

    <div class="box">
        <p><strong>Current Address:</strong> {{ $student->current_address ?: '-' }}</p>
    </div>

    <div class="box">
        <p><strong>Academic Qualification:</strong></p>
        <table>
            <thead>
            <tr>
                <th>Level</th>
                <th>Marks Obtained</th>
                <th>Total Marks</th>
                <th>Roll No</th>
                <th>Session</th>
                <th>Division / Grade</th>
                <th>Subjects</th>
                <th>School / College / Institute</th>
            </tr>
            </thead>
            <tbody>
            @foreach (['matric' => 'Matric', 'intermediate' => 'Intermediate', 'graduation' => 'Graduation'] as $key => $label)
                @php $row = $qualification[$key] ?? []; @endphp
                <tr>
                    <td>{{ $label }}</td>
                    <td>{{ $row['marks_obtained'] ?? '-' }}</td>
                    <td>{{ $row['total_marks'] ?? '-' }}</td>
                    <td>{{ $row['roll_no'] ?? '-' }}</td>
                    <td>{{ $row['session'] ?? '-' }}</td>
                    <td>{{ $row['division_grade'] ?? '-' }}</td>
                    <td>{{ $row['subjects'] ?? '-' }}</td>
                    <td>{{ $row['institute'] ?? '-' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="box">
        <p><strong>Documents to Attachment:</strong></p>
        <p>
            @foreach($documents as $document)
                {{ in_array($document, $student->documents ?? [], true) ? '[x]' : '[ ]' }} {{ $document }}@if(!$loop->last), @endif
            @endforeach
        </p>
        <p><strong>Experience:</strong> {{ $student->experience ?: '-' }}</p>
        <p><strong>Suggestion:</strong> {{ $student->suggestion ?: '-' }}</p>
    </div>
</body>
</html>
