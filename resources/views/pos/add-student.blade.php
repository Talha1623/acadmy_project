@extends('layouts.dashboard')

@section('page-title', 'Add New Student')

@section('content')
    @if (! $showForm)
        @php
            $studentCount = $allStudents->count();
            $totalPaid = (int) $allStudents->sum('paid_fee');
            $totalRemaining = (int) $allStudents->sum('remaining_fee');
            $totalFee = (int) $allStudents->sum('total_fee');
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
                        <h6 class="text-muted mb-1">Total Students</h6>
                        <h4 class="mb-0" style="color:#003778;">{{ $studentCount }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="background:#f0fdf4;">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Total Fee</h6>
                        <h4 class="mb-0 text-success">PKR {{ number_format($totalFee) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="background:#fffbea;">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Received Fee</h6>
                        <h4 class="mb-0" style="color:#003778;">PKR {{ number_format($totalPaid) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="background:#fef2f2;">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Remaining Fee</h6>
                        <h4 class="mb-0 text-danger">PKR {{ number_format($totalRemaining) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0" style="color:#003778;">Students Table</h5>
            <a href="{{ route('pos.add-student.create') }}" class="btn btn-primary">Add New Student</a>
        </div>

        <form method="GET" action="{{ route('pos.add-student') }}" class="row g-2 mb-3">
            <div class="col-md-4">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Search by name, father name, CNIC, code, cell, phone"
                >
            </div>
            <div class="col-md-3">
                <select name="fee_status" class="form-select">
                    <option value="all" {{ $feeStatus === 'all' ? 'selected' : '' }}>All Fee Status</option>
                    <option value="remaining" {{ $feeStatus === 'remaining' ? 'selected' : '' }}>Remaining Fee</option>
                    <option value="paid" {{ $feeStatus === 'paid' ? 'selected' : '' }}>Paid Fee</option>
                </select>
            </div>
            <div class="col-md-2">
                <input
                    type="date"
                    name="date_from"
                    class="form-control"
                    value="{{ $dateFrom ?? '' }}"
                    title="From Date"
                >
            </div>
            <div class="col-md-2">
                <input
                    type="date"
                    name="date_to"
                    class="form-control"
                    value="{{ $dateTo ?? '' }}"
                    title="To Date"
                >
            </div>
            <div class="col-md-12 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Search / Filter</button>
                <a href="{{ route('pos.add-student') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <p class="text-muted mb-2">Showing {{ $students->count() }} result(s).</p>
        <div class="d-flex gap-2 mb-3">
            <a
                href="{{ route('pos.add-student.export.excel', ['q' => $search, 'fee_status' => $feeStatus, 'date_from' => $dateFrom ?? '', 'date_to' => $dateTo ?? '']) }}"
                class="btn btn-success btn-sm"
            >
                Download Excel
            </a>
            <a
                href="{{ route('pos.add-student.export.pdf', ['q' => $search, 'fee_status' => $feeStatus, 'date_from' => $dateFrom ?? '', 'date_to' => $dateTo ?? '']) }}"
                class="btn btn-danger btn-sm"
            >
                Download PDF
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-light">
                <tr>
                    <th>S.No</th>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Father Name</th>
                    <th>CNIC</th>
                    <th>Cell</th>
                    <th>Paid Fee</th>
                    <th>Remaining</th>
                    <th style="width: 260px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($students as $student)
                    <tr>
                        <td>{{ $student->serial_no ?? '-' }}</td>
                        <td>{{ $student->student_code ?? '-' }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->father_name }}</td>
                        <td>{{ $student->cnic ?: '-' }}</td>
                        <td>{{ $student->cell }}</td>
                        <td>
                            <span class="badge text-bg-success">
                                PKR {{ number_format($student->paid_fee) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge text-bg-danger">
                                PKR {{ number_format($student->remaining_fee) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('pos.add-student.show', $student) }}" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="{{ route('pos.add-student.print', $student) }}" target="_blank" class="btn btn-sm btn-outline-dark">Print</a>
                            <a href="{{ route('pos.add-student.edit', $student) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('pos.add-student.destroy', $student) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-muted text-center">No students added yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    @else
    @php
        $isEdit = $editStudent !== null;
        $formAction = $isEdit ? route('pos.add-student.update', $editStudent) : route('pos.add-student.store');
        $selectedCourses = old('admission_for', $editStudent?->admission_for ?? []);
        $selectedDocuments = old('documents', $editStudent?->documents ?? []);
        $qualification = old('academic_qualification', $editStudent?->academic_qualification ?? []);
    @endphp

    @if (session('success'))
        <div style="margin-bottom: 12px; border:1px solid #86efac; background:#f0fdf4; color:#166534; border-radius:8px; padding:10px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="margin-bottom: 12px; border:1px solid #fecaca; background:#fef2f2; color:#991b1b; border-radius:8px; padding:10px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ $formAction }}" style="display: grid; gap: 10px;">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div style="border: 1px solid #e5e7eb; border-radius: 10px; padding: 10px; background: #fff;">
            <h3 style="margin: 0 0 8px 0; color: #003778; font-size: 18px;">Student Image (Live Camera)</h3>
            <div style="display:grid; grid-template-columns: minmax(160px, 200px) minmax(180px, 220px) minmax(420px, 1fr); gap: 10px; align-items: start;">
                <div>
                    <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">S.No</label>
                    <input
                        type="text"
                        value="{{ $isEdit ? ($editStudent?->serial_no ?? '-') : ($nextSerial ?? '-') }}"
                        readonly
                        style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px; background:#eef2f7;"
                    >
                </div>
                <div>
                    <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Code</label>
                    <input
                        type="text"
                        value="{{ $isEdit ? ($editStudent?->student_code ?? '-') : ($nextCode ?? '-') }}"
                        readonly
                        style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px; background:#eef2f7;"
                    >
                </div>
                <div style="display:grid; grid-template-columns: minmax(220px, 320px) minmax(120px, 160px); gap: 10px;">
                    <div>
                        <video id="student-camera-video" autoplay playsinline muted style="width:100%; max-width:320px; border:1px solid #d1d5db; border-radius:8px; background:#000;"></video>
                        <div style="display:flex; gap:8px; margin-top:8px; flex-wrap:wrap;">
                            <button type="button" id="student-camera-start" class="btn btn-sm btn-outline-primary">Start Camera</button>
                            <button type="button" id="student-camera-capture" class="btn btn-sm btn-outline-success">Capture Photo</button>
                        </div>
                        <small style="color:#6b7280;">Upload disabled. Photo sirf live camera se capture hogi.</small>
                    </div>
                    <div>
                        <img
                            id="student-camera-preview"
                            src="{{ old('student_image_data', $editStudent?->photo_path ? asset('storage/' . $editStudent->photo_path) : '') }}"
                            alt="Student photo preview"
                            style="width:100%; max-width:150px; border:1px solid #d1d5db; border-radius:8px; {{ old('student_image_data', $editStudent?->photo_path) ? '' : 'display:none;' }}"
                        >
                        <canvas id="student-camera-canvas" style="display:none;"></canvas>
                        <input type="hidden" id="student-image-data" name="student_image_data" value="{{ old('student_image_data') }}">
                    </div>
                </div>
            </div>
        </div>

        <div style="border: 1px solid #e5e7eb; border-radius: 10px; padding: 10px; background: #f8fafc;">
            <h3 style="margin: 0 0 8px 0; color: #003778; font-size: 18px;">Admission For</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 6px 10px;">
                @foreach($courseOptions as $course)
                    <label>
                        <input type="checkbox" name="admission_for[]" value="{{ $course }}" {{ in_array($course, $selectedCourses, true) ? 'checked' : '' }}>
                        {{ $course }}
                    </label>
                @endforeach
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, minmax(180px, 1fr)); gap: 8px;">
            <div>
                <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Name (Block Letter)</label>
                <input type="text" name="name" value="{{ old('name', $editStudent?->name) }}" style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;" required>
            </div>
            <div>
                <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Father Name (Block Letter)</label>
                <input type="text" name="father_name" value="{{ old('father_name', $editStudent?->father_name) }}" style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', optional($editStudent?->date_of_birth)->format('Y-m-d')) }}" style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Domicile</label>
                <input type="text" name="domicile" value="{{ old('domicile', $editStudent?->domicile) }}" style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Religion</label>
                <input type="text" name="religion" value="{{ old('religion', $editStudent?->religion) }}" style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Cell #</label>
                <input type="text" name="cell" value="{{ old('cell', $editStudent?->cell) }}" style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">CNIC</label>
                <input
                    type="text"
                    name="cnic"
                    value="{{ old('cnic', $editStudent?->cnic) }}"
                    placeholder="35202-1234567-1"
                    style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;"
                >
            </div>
            <div>
                <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $editStudent?->phone) }}" style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Source of Income</label>
                <input type="text" name="source_of_income" value="{{ old('source_of_income', $editStudent?->source_of_income) }}" style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;">
            </div>
        </div>

        <div>
            <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Current Address</label>
            <textarea name="current_address" rows="2" style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;">{{ old('current_address', $editStudent?->current_address) }}</textarea>
        </div>

        <div style="border: 1px solid #e5e7eb; border-radius: 10px; padding: 10px; background: #f8fafc;">
            <h3 style="margin: 0 0 8px 0; color: #003778; font-size: 18px;">Fee Details</h3>
            <div style="display:grid; grid-template-columns: repeat(3, minmax(180px, 1fr)); gap: 8px;">
                <div>
                    <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Total Fee</label>
                    <input id="total-fee" name="total_fee" type="number" min="0" value="{{ old('total_fee', $editStudent?->total_fee ?? 0) }}" style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Paid Fee</label>
                    <input id="paid-fee" name="paid_fee" type="number" min="0" value="{{ old('paid_fee', $editStudent?->paid_fee ?? 0) }}" style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Remaining Fee</label>
                    <input id="remaining-fee" type="number" min="0" value="{{ old('remaining_fee', $editStudent?->remaining_fee ?? 0) }}" readonly style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px; background:#eef2f7;">
                </div>
            </div>
        </div>

        <div style="border: 1px solid #e5e7eb; border-radius: 10px; padding: 10px; background: #ffffff;">
            <h3 style="margin: 0 0 8px 0; color: #003778; font-size: 18px;">Academic Qualification</h3>
            <div style="overflow:auto;">
                <table style="width:100%; border-collapse: collapse; min-width: 900px;">
                    <thead>
                    <tr>
                        <th style="border:1px solid #d1d5db; padding:8px;">Level</th>
                        <th style="border:1px solid #d1d5db; padding:8px;">Marks Obtained</th>
                        <th style="border:1px solid #d1d5db; padding:8px;">Total Marks</th>
                        <th style="border:1px solid #d1d5db; padding:8px;">Roll No</th>
                        <th style="border:1px solid #d1d5db; padding:8px;">Session</th>
                        <th style="border:1px solid #d1d5db; padding:8px;">Division / Grade</th>
                        <th style="border:1px solid #d1d5db; padding:8px;">Subjects</th>
                        <th style="border:1px solid #d1d5db; padding:8px;">School / College / Institute</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach (['matric' => 'Matric', 'intermediate' => 'Intermediate', 'graduation' => 'Graduation'] as $key => $label)
                        <tr>
                            <td style="border:1px solid #d1d5db; padding:8px;">{{ $label }}</td>
                            <td style="border:1px solid #d1d5db; padding:8px;"><input name="academic_qualification[{{ $key }}][marks_obtained]" value="{{ $qualification[$key]['marks_obtained'] ?? '' }}" style="width:100%; border:0; outline:none;"></td>
                            <td style="border:1px solid #d1d5db; padding:8px;"><input name="academic_qualification[{{ $key }}][total_marks]" value="{{ $qualification[$key]['total_marks'] ?? '' }}" style="width:100%; border:0; outline:none;"></td>
                            <td style="border:1px solid #d1d5db; padding:8px;"><input name="academic_qualification[{{ $key }}][roll_no]" value="{{ $qualification[$key]['roll_no'] ?? '' }}" style="width:100%; border:0; outline:none;"></td>
                            <td style="border:1px solid #d1d5db; padding:8px;"><input name="academic_qualification[{{ $key }}][session]" value="{{ $qualification[$key]['session'] ?? '' }}" style="width:100%; border:0; outline:none;"></td>
                            <td style="border:1px solid #d1d5db; padding:8px;"><input name="academic_qualification[{{ $key }}][division_grade]" value="{{ $qualification[$key]['division_grade'] ?? '' }}" style="width:100%; border:0; outline:none;"></td>
                            <td style="border:1px solid #d1d5db; padding:8px;"><input name="academic_qualification[{{ $key }}][subjects]" value="{{ $qualification[$key]['subjects'] ?? '' }}" style="width:100%; border:0; outline:none;"></td>
                            <td style="border:1px solid #d1d5db; padding:8px;"><input name="academic_qualification[{{ $key }}][institute]" value="{{ $qualification[$key]['institute'] ?? '' }}" style="width:100%; border:0; outline:none;"></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Experience If Any</label>
            <textarea name="experience" rows="2" style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;">{{ old('experience', $editStudent?->experience) }}</textarea>
        </div>

        <div>
            <h3 style="margin: 0 0 8px 0; color: #003778;">Documents to Attachment</h3>
            <div style="display:flex; gap:24px; flex-wrap:wrap; padding: 6px 0;">
                @foreach($documentOptions as $document)
                    <label>
                        <input type="checkbox" name="documents[]" value="{{ $document }}" {{ in_array($document, $selectedDocuments, true) ? 'checked' : '' }}>
                        {{ $document }}
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label style="display:block; font-size:13px; color:#6b7280; margin-bottom:4px;">Any Suggestion for Fixit Skill Center</label>
            <textarea name="suggestion" rows="2" style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;">{{ old('suggestion', $editStudent?->suggestion) }}</textarea>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <button type="submit" style="padding: 11px 14px; background: #003778; color: #fff; border: 0; border-radius: 8px; font-weight: 600;">
                {{ $isEdit ? 'Update Student' : 'Add New Student' }}
            </button>
            @if($isEdit)
                <a href="{{ route('pos.add-student') }}" style="display:inline-block; padding: 11px 14px; background: #e5e7eb; color: #111827; text-decoration:none; border-radius:8px; font-weight:600;">
                    Cancel Edit
                </a>
            @endif
        </div>
    </form>

    <div style="margin-top: 12px;">
        <a href="{{ route('pos.add-student') }}" class="btn btn-secondary">Back to Students Table</a>
    </div>

    <script>
        (function () {
            const totalFeeInput = document.getElementById('total-fee');
            const paidFeeInput = document.getElementById('paid-fee');
            const remainingFeeInput = document.getElementById('remaining-fee');
            const cameraVideo = document.getElementById('student-camera-video');
            const cameraCanvas = document.getElementById('student-camera-canvas');
            const startCameraButton = document.getElementById('student-camera-start');
            const capturePhotoButton = document.getElementById('student-camera-capture');
            const previewImage = document.getElementById('student-camera-preview');
            const imageDataInput = document.getElementById('student-image-data');
            let cameraStream = null;

            const calculateRemainingFee = () => {
                const total = Number(totalFeeInput?.value || 0);
                const paid = Number(paidFeeInput?.value || 0);
                const remaining = Math.max(total - paid, 0);
                remainingFeeInput.value = remaining;
            };

            totalFeeInput?.addEventListener('input', calculateRemainingFee);
            paidFeeInput?.addEventListener('input', calculateRemainingFee);
            calculateRemainingFee();

            const startCamera = async () => {
                try {
                    cameraStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                    cameraVideo.srcObject = cameraStream;
                } catch (error) {
                    alert('Camera access deny ho gaya ya camera available nahi hai.');
                }
            };

            const capturePhoto = () => {
                if (!cameraVideo.srcObject) {
                    alert('Pehle camera start karein.');
                    return;
                }

                const width = cameraVideo.videoWidth || 640;
                const height = cameraVideo.videoHeight || 480;
                cameraCanvas.width = width;
                cameraCanvas.height = height;
                const context = cameraCanvas.getContext('2d');

                if (!context) {
                    alert('Photo capture failed.');
                    return;
                }

                context.drawImage(cameraVideo, 0, 0, width, height);
                const dataUrl = cameraCanvas.toDataURL('image/jpeg', 0.9);
                imageDataInput.value = dataUrl;
                previewImage.src = dataUrl;
                previewImage.style.display = 'block';
            };

            startCameraButton?.addEventListener('click', startCamera);
            capturePhotoButton?.addEventListener('click', capturePhoto);
        })();
    </script>
    @endif
@endsection
