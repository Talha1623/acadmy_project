@extends('layouts.dashboard')

@section('page-title', 'Student Detail')

@section('content')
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

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="m-0" style="color:#003778; font-weight:800;">FIXIT SKILLS CENTER</h3>
            <p class="mb-0 text-muted">Student Admission Detail</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('pos.add-student.print', $student) }}" target="_blank" class="btn btn-dark btn-sm">Print</a>
            <a href="{{ route('pos.add-student.edit', $student) }}" class="btn btn-primary btn-sm">Edit</a>
            <a href="{{ route('pos.add-student') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <h6 style="color:#003778;">Admission For</h6>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-2 mt-1">
                @foreach($courses as $course)
                    <div class="col">
                        <div class="border rounded px-2 py-1 {{ in_array($course, $student->admission_for ?? [], true) ? 'bg-success-subtle border-success' : 'bg-light' }}">
                            {{ $course }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <h6 style="color:#003778;">Personal Info</h6>
                    @if($student->photo_path)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $student->photo_path) }}" alt="Student Photo" style="width:90px; height:90px; object-fit:cover; border:1px solid #d1d5db; border-radius:8px;">
                        </div>
                    @endif
                    <p class="mb-1"><strong>S.No:</strong> {{ $student->serial_no ?? '-' }}</p>
                    <p class="mb-1"><strong>Code:</strong> {{ $student->student_code ?? '-' }}</p>
                    <p class="mb-1"><strong>Name:</strong> {{ $student->name ?: '-' }}</p>
                    <p class="mb-1"><strong>Father Name:</strong> {{ $student->father_name ?: '-' }}</p>
                    <p class="mb-1"><strong>CNIC:</strong> {{ $student->cnic ?: '-' }}</p>
                    <p class="mb-1"><strong>Source of Income:</strong> {{ $student->source_of_income ?: '-' }}</p>
                    <p class="mb-1"><strong>Date of Birth:</strong> {{ optional($student->date_of_birth)->format('d-m-Y') ?: '-' }}</p>
                    <p class="mb-1"><strong>Domicile:</strong> {{ $student->domicile ?: '-' }}</p>
                    <p class="mb-1"><strong>Religion:</strong> {{ $student->religion ?: '-' }}</p>
                    <p class="mb-1"><strong>Cell #:</strong> {{ $student->cell ?: '-' }}</p>
                    <p class="mb-1"><strong>Phone:</strong> {{ $student->phone ?: '-' }}</p>
                    <p class="mb-0"><strong>Current Address:</strong> {{ $student->current_address ?: '-' }}</p>
                </div>
                <div class="col-md-6">
                    <h6 style="color:#003778;">Fee Details</h6>
                    <p class="mb-1"><strong>Total Fee:</strong> PKR {{ number_format($student->total_fee) }}</p>
                    <p class="mb-1"><strong>Paid Fee:</strong> PKR {{ number_format($student->paid_fee) }}</p>
                    <p class="mb-0"><strong>Remaining Fee:</strong> PKR {{ number_format($student->remaining_fee) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <h6 style="color:#003778;">Academic Qualification</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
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
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h6 style="color:#003778;">Documents to Attachment</h6>
            <div class="d-flex gap-3 flex-wrap mb-3">
                @foreach($documents as $doc)
                    <span class="badge {{ in_array($doc, $student->documents ?? [], true) ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $doc }}</span>
                @endforeach
            </div>
            <p class="mb-2"><strong>Experience If Any:</strong> {{ $student->experience ?: '-' }}</p>
            <p class="mb-0"><strong>Any Suggestion for Fixit Skill Center:</strong> {{ $student->suggestion ?: '-' }}</p>
        </div>
    </div>
@endsection
