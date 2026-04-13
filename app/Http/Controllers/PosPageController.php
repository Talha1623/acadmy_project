<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Expense;
use App\Models\Staff;
use App\Models\SalaryRecord;
use App\Models\Setting;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PosPageController extends Controller
{
    private const COURSES = [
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

    private const DOCUMENT_OPTIONS = [
        'Academic Documents',
        'Experience Certificate',
    ];

    public function addStudent(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $feeStatus = (string) $request->query('fee_status', 'all');
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');
        $students = $this->buildStudentsFilterQuery($request)->latest()->get();
        $allStudents = Student::query()->get();

        return view('pos.add-student', [
            'user' => $request->user(),
            'students' => $students,
            'allStudents' => $allStudents,
            'search' => $search,
            'feeStatus' => $feeStatus,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'showForm' => false,
            'editStudent' => null,
            'courseOptions' => self::COURSES,
            'documentOptions' => self::DOCUMENT_OPTIONS,
        ]);
    }

    public function exportStudentsExcel(Request $request)
    {
        $students = $this->buildStudentsFilterQuery($request)
            ->latest()
            ->get();

        $fileName = 'students_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($students): void {
            $handle = fopen('php://output', 'wb');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['S.No', 'Code', 'Name', 'Father Name', 'CNIC', 'Cell', 'Phone', 'Paid Fee', 'Remaining Fee', 'Created Date']);

            foreach ($students as $student) {
                fputcsv($handle, [
                    $student->serial_no,
                    $student->student_code,
                    $student->name,
                    $student->father_name,
                    $student->cnic,
                    $student->cell,
                    $student->phone,
                    $student->paid_fee,
                    $student->remaining_fee,
                    optional($student->created_at)->format('Y-m-d'),
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportStudentsPdf(Request $request)
    {
        $students = $this->buildStudentsFilterQuery($request)
            ->latest()
            ->get();

        $pdf = Pdf::loadView('pos.students-export-pdf', [
            'students' => $students,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('students_' . now()->format('Ymd_His') . '.pdf');
    }

    public function createStudent(Request $request): View
    {
        $nextSerial = $this->getNextStudentSerialNumber();

        return view('pos.add-student', [
            'user' => $request->user(),
            'students' => collect(),
            'showForm' => true,
            'editStudent' => null,
            'nextSerial' => $nextSerial,
            'nextCode' => $this->formatStudentCode($nextSerial),
            'courseOptions' => self::COURSES,
            'documentOptions' => self::DOCUMENT_OPTIONS,
        ]);
    }

    public function storeStudent(Request $request): RedirectResponse
    {
        $data = $this->validateStudent($request, null, true);
        $nextSerial = $this->getNextStudentSerialNumber();
        $data['serial_no'] = $nextSerial;
        $data['student_code'] = $this->formatStudentCode($nextSerial);
        Student::query()->create($data);

        return redirect()
            ->route('pos.add-student')
            ->with('success', 'Student created successfully.');
    }

    public function editStudent(Request $request, Student $student): View
    {
        $students = Student::query()->latest()->get();

        return view('pos.add-student', [
            'user' => $request->user(),
            'students' => $students,
            'showForm' => true,
            'editStudent' => $student,
            'nextSerial' => null,
            'nextCode' => null,
            'courseOptions' => self::COURSES,
            'documentOptions' => self::DOCUMENT_OPTIONS,
        ]);
    }

    public function updateStudent(Request $request, Student $student): RedirectResponse
    {
        $data = $this->validateStudent($request, $student, false);
        $student->update($data);

        return redirect()
            ->route('pos.add-student')
            ->with('success', 'Student updated successfully.');
    }

    public function showStudent(Request $request, Student $student): View
    {
        return view('pos.student-view', [
            'user' => $request->user(),
            'student' => $student,
        ]);
    }

    public function printStudent(Student $student): View
    {
        $settings = Setting::query()
            ->whereIn('key', ['print_logo', 'print_email', 'print_phone', 'print_address'])
            ->pluck('value', 'key');

        return view('pos.student-print', [
            'student' => $student,
            'printLogoUrl' => $settings->get('print_logo') ? asset('storage/' . $settings->get('print_logo')) : null,
            'printEmail' => $settings->get('print_email'),
            'printPhone' => $settings->get('print_phone'),
            'printAddress' => $settings->get('print_address'),
        ]);
    }

    public function destroyStudent(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()
            ->route('pos.add-student')
            ->with('success', 'Student deleted successfully.');
    }

    public function remainingFee(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $studentsQuery = Student::query()
            ->where('remaining_fee', '>', 0);

        if ($search !== '') {
            $studentsQuery->where(function ($query) use ($search): void {
                $query
                    ->where('name', 'like', '%' . $search . '%')
                    ->orWhere('father_name', 'like', '%' . $search . '%')
                    ->orWhere('cell', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        $students = $studentsQuery
            ->orderByDesc('updated_at')
            ->get();

        return view('pos.remaining-fee', [
            'user' => $request->user(),
            'students' => $students,
            'search' => $search,
        ]);
    }

    public function paidFee(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $studentsQuery = Student::query()
            ->where('remaining_fee', '=', 0)
            ->where('paid_fee', '>', 0);

        if ($search !== '') {
            $studentsQuery->where(function ($query) use ($search): void {
                $query
                    ->where('name', 'like', '%' . $search . '%')
                    ->orWhere('father_name', 'like', '%' . $search . '%')
                    ->orWhere('cell', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        $students = $studentsQuery
            ->orderByDesc('updated_at')
            ->get();

        return view('pos.paid-fee', [
            'user' => $request->user(),
            'students' => $students,
            'search' => $search,
        ]);
    }

    public function issueStudentCertificate(Student $student): RedirectResponse
    {
        if ((int) $student->remaining_fee > 0) {
            return redirect()
                ->route('pos.paid-fee')
                ->with('error', 'Certificate can only be issued for fully paid students.');
        }

        if ($student->certificate_issued_at !== null) {
            return redirect()
                ->route('pos.paid-fee')
                ->with('success', 'Certificate already issued for this student.');
        }

        $student->update([
            'certificate_issued_at' => now(),
        ]);

        return redirect()
            ->route('pos.paid-fee')
            ->with('success', 'Certificate issued successfully.');
    }

    public function settleFee(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'pay_amount' => ['required', 'integer', 'min:1'],
        ]);

        $amount = (int) $validated['pay_amount'];
        $remaining = (int) $student->remaining_fee;

        if ($amount > $remaining) {
            return redirect()
                ->route('pos.remaining-fee')
                ->with('error', 'Payment amount cannot be greater than remaining fee.');
        }

        $newPaid = (int) $student->paid_fee + $amount;
        $newRemaining = max((int) $student->total_fee - $newPaid, 0);

        $student->update([
            'paid_fee' => $newPaid,
            'remaining_fee' => $newRemaining,
        ]);

        return redirect()
            ->route('pos.remaining-fee')
            ->with('success', 'Fee payment updated successfully.');
    }

    public function allStaff(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');
        $staffMembers = $this->buildStaffFilterQuery($request)->latest()->get();
        $allStaff = Staff::query()->get();

        return view('pos.all-staff', [
            'user' => $request->user(),
            'showForm' => false,
            'editStaff' => null,
            'staffMembers' => $staffMembers,
            'allStaff' => $allStaff,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function exportStaffExcel(Request $request)
    {
        $staffMembers = $this->buildStaffFilterQuery($request)
            ->latest()
            ->get();

        $fileName = 'staff_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($staffMembers): void {
            $handle = fopen('php://output', 'wb');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['Name', 'Father Name', 'CNIC', 'Phone', 'Email', 'Designation', 'Salary', 'Status', 'Join Date']);

            foreach ($staffMembers as $staff) {
                fputcsv($handle, [
                    $staff->name,
                    $staff->father_name,
                    $staff->cnic,
                    $staff->phone,
                    $staff->email,
                    $staff->designation,
                    $staff->salary,
                    $staff->status,
                    optional($staff->join_date)->format('Y-m-d'),
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportStaffPdf(Request $request)
    {
        $staffMembers = $this->buildStaffFilterQuery($request)
            ->latest()
            ->get();

        $pdf = Pdf::loadView('pos.staff-export-pdf', [
            'staffMembers' => $staffMembers,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('staff_' . now()->format('Ymd_His') . '.pdf');
    }

    public function createStaff(Request $request): View
    {
        return view('pos.all-staff', [
            'user' => $request->user(),
            'showForm' => true,
            'editStaff' => null,
            'staffMembers' => collect(),
            'allStaff' => collect(),
            'search' => '',
            'status' => 'all',
        ]);
    }

    public function storeStaff(Request $request): RedirectResponse
    {
        $data = $this->validateStaff($request);
        Staff::query()->create($data);

        return redirect()
            ->route('pos.all-staff')
            ->with('success', 'Staff created successfully.');
    }

    public function editStaff(Request $request, Staff $staff): View
    {
        return view('pos.all-staff', [
            'user' => $request->user(),
            'showForm' => true,
            'editStaff' => $staff,
            'staffMembers' => collect(),
            'allStaff' => collect(),
            'search' => '',
            'status' => 'all',
        ]);
    }

    public function updateStaff(Request $request, Staff $staff): RedirectResponse
    {
        $data = $this->validateStaff($request);
        $staff->update($data);

        return redirect()
            ->route('pos.all-staff')
            ->with('success', 'Staff updated successfully.');
    }

    public function destroyStaff(Staff $staff): RedirectResponse
    {
        $staff->delete();

        return redirect()
            ->route('pos.all-staff')
            ->with('success', 'Staff deleted successfully.');
    }

    public function salaryGenerate(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $month = (int) $request->query('month', 0);
        $year = (int) $request->query('year', 0);

        $staffMembers = Staff::query()->where('status', 'active')->orderBy('name')->get();

        $recordsQuery = SalaryRecord::query()
            ->with('staff')
            ->where('status', 'generated');

        if ($search !== '') {
            $recordsQuery->whereHas('staff', function ($query) use ($search): void {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('designation', 'like', '%' . $search . '%');
            });
        }

        if ($month > 0) {
            $recordsQuery->where('month', $month);
        }
        if ($year > 0) {
            $recordsQuery->where('year', $year);
        }

        $records = $recordsQuery->latest()->get();

        return view('pos.salary-generate', [
            'user' => $request->user(),
            'staffMembers' => $staffMembers,
            'records' => $records,
            'search' => $search,
            'month' => $month,
            'year' => $year,
        ]);
    }

    public function storeSalaryGenerate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'staff_id' => ['required', 'exists:staff,id'],
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'amount' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        SalaryRecord::query()->updateOrCreate(
            [
                'staff_id' => $data['staff_id'],
                'month' => $data['month'],
                'year' => $data['year'],
            ],
            [
                'amount' => $data['amount'],
                'status' => 'generated',
                'generated_at' => now(),
                'paid_at' => null,
                'notes' => $data['notes'] ?? null,
            ]
        );

        return redirect()
            ->route('pos.salary.generate', [
                'month' => $data['month'],
                'year' => $data['year'],
            ])
            ->with('success', 'Salary generated successfully.');
    }

    public function markSalaryPaid(SalaryRecord $salaryRecord): RedirectResponse
    {
        $salaryRecord->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return redirect()
            ->route('pos.salary.generate')
            ->with('success', 'Salary marked as paid.');
    }

    public function salaryPaid(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $month = (int) $request->query('month', 0);
        $year = (int) $request->query('year', 0);

        $recordsQuery = SalaryRecord::query()
            ->with('staff')
            ->where('status', 'paid');

        if ($search !== '') {
            $recordsQuery->whereHas('staff', function ($query) use ($search): void {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('designation', 'like', '%' . $search . '%');
            });
        }

        if ($month > 0) {
            $recordsQuery->where('month', $month);
        }
        if ($year > 0) {
            $recordsQuery->where('year', $year);
        }

        $records = $recordsQuery->latest('paid_at')->get();

        return view('pos.salary-paid', [
            'user' => $request->user(),
            'records' => $records,
            'search' => $search,
            'month' => $month,
            'year' => $year,
        ]);
    }

    public function showSalaryRecord(Request $request, SalaryRecord $salaryRecord): View
    {
        $salaryRecord->load('staff');

        return view('pos.salary-view', [
            'user' => $request->user(),
            'record' => $salaryRecord,
        ]);
    }

    public function printSalaryRecord(SalaryRecord $salaryRecord): View
    {
        $salaryRecord->load('staff');
        $settings = Setting::query()
            ->whereIn('key', ['print_logo', 'print_email', 'print_phone', 'print_address'])
            ->pluck('value', 'key');

        return view('pos.salary-print', [
            'record' => $salaryRecord,
            'printLogoUrl' => $settings->get('print_logo') ? asset('storage/' . $settings->get('print_logo')) : null,
            'printEmail' => $settings->get('print_email'),
            'printPhone' => $settings->get('print_phone'),
            'printAddress' => $settings->get('print_address'),
        ]);
    }

    public function totalIncome(Request $request): View
    {
        $todayIncome = (int) Student::query()
            ->whereDate('created_at', now()->toDateString())
            ->sum('paid_fee');

        $todaySalaryPaid = (int) SalaryRecord::query()
            ->where('status', 'paid')
            ->whereDate('paid_at', now()->toDateString())
            ->sum('amount');

        $weekIncome = (int) Student::query()
            ->whereDate('created_at', '>=', now()->startOfWeek()->toDateString())
            ->sum('paid_fee');

        $monthIncome = (int) Student::query()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('paid_fee');

        $todayExpense = (int) Expense::query()
            ->whereDate('expense_date', now()->toDateString())
            ->sum('amount');

        $weekExpense = (int) Expense::query()
            ->whereDate('expense_date', '>=', now()->startOfWeek()->toDateString())
            ->sum('amount');

        $monthExpense = (int) Expense::query()
            ->whereYear('expense_date', now()->year)
            ->whereMonth('expense_date', now()->month)
            ->sum('amount');

        $totalCollected = (int) Student::query()->sum('paid_fee');
        $totalPending = (int) Student::query()->sum('remaining_fee');
        $totalSalaryPaid = (int) SalaryRecord::query()
            ->where('status', 'paid')
            ->sum('amount');
        $totalExpense = (int) Expense::query()->sum('amount');
        $netIncome = $totalCollected - $totalSalaryPaid - $totalExpense;

        $months = collect(range(5, 0))->map(fn (int $offset): Carbon => now()->subMonths($offset));
        $monthlyCollected = $months->map(function (Carbon $month): int {
            return (int) Student::query()
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('paid_fee');
        })->values();

        $monthlySalaryPaid = $months->map(function (Carbon $month): int {
            return (int) SalaryRecord::query()
                ->where('status', 'paid')
                ->whereYear('paid_at', $month->year)
                ->whereMonth('paid_at', $month->month)
                ->sum('amount');
        })->values();

        $monthlyExpense = $months->map(function (Carbon $month): int {
            return (int) Expense::query()
                ->whereYear('expense_date', $month->year)
                ->whereMonth('expense_date', $month->month)
                ->sum('amount');
        })->values();

        return view('pos.total-income', [
            'user' => $request->user(),
            'todayIncome' => $todayIncome,
            'todaySalaryPaid' => $todaySalaryPaid,
            'todayExpense' => $todayExpense,
            'weekIncome' => $weekIncome,
            'weekExpense' => $weekExpense,
            'monthIncome' => $monthIncome,
            'monthExpense' => $monthExpense,
            'totalCollected' => $totalCollected,
            'totalPending' => $totalPending,
            'totalSalaryPaid' => $totalSalaryPaid,
            'totalExpense' => $totalExpense,
            'netIncome' => $netIncome,
            'monthsLabels' => $months->map(fn (Carbon $month): string => $month->format('M'))->values(),
            'monthlyCollected' => $monthlyCollected,
            'monthlySalaryPaid' => $monthlySalaryPaid,
            'monthlyExpense' => $monthlyExpense,
        ]);
    }

    public function expenses(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');
        $expenses = $this->buildExpensesFilterQuery($request)->orderByDesc('expense_date')->orderByDesc('id')->get();
        $allExpenses = Expense::query()->get();

        return view('pos.expenses', [
            'user' => $request->user(),
            'showForm' => false,
            'editExpense' => null,
            'expenses' => $expenses,
            'allExpenses' => $allExpenses,
            'search' => $search,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    public function exportExpensesExcel(Request $request)
    {
        $expenses = $this->buildExpensesFilterQuery($request)
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->get();

        $fileName = 'expenses_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($expenses): void {
            $handle = fopen('php://output', 'wb');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['Title', 'Amount', 'Expense Date', 'Notes', 'Created Date']);

            foreach ($expenses as $expense) {
                fputcsv($handle, [
                    $expense->title,
                    $expense->amount,
                    optional($expense->expense_date)->format('Y-m-d'),
                    $expense->notes,
                    optional($expense->created_at)->format('Y-m-d'),
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportExpensesPdf(Request $request)
    {
        $expenses = $this->buildExpensesFilterQuery($request)
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->get();

        $pdf = Pdf::loadView('pos.expenses-export-pdf', [
            'expenses' => $expenses,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('expenses_' . now()->format('Ymd_His') . '.pdf');
    }

    public function createExpense(Request $request): View
    {
        return view('pos.expenses', [
            'user' => $request->user(),
            'showForm' => true,
            'editExpense' => null,
            'expenses' => collect(),
            'allExpenses' => collect(),
            'search' => '',
            'dateFrom' => '',
            'dateTo' => '',
        ]);
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        $data = $this->validateExpense($request);
        Expense::query()->create($data);

        return redirect()
            ->route('pos.expenses')
            ->with('success', 'Expense created successfully.');
    }

    public function editExpense(Request $request, Expense $expense): View
    {
        return view('pos.expenses', [
            'user' => $request->user(),
            'showForm' => true,
            'editExpense' => $expense,
            'expenses' => collect(),
            'allExpenses' => collect(),
            'search' => '',
            'dateFrom' => '',
            'dateTo' => '',
        ]);
    }

    public function updateExpense(Request $request, Expense $expense): RedirectResponse
    {
        $data = $this->validateExpense($request);
        $expense->update($data);

        return redirect()
            ->route('pos.expenses')
            ->with('success', 'Expense updated successfully.');
    }

    public function destroyExpense(Expense $expense): RedirectResponse
    {
        $expense->delete();

        return redirect()
            ->route('pos.expenses')
            ->with('success', 'Expense deleted successfully.');
    }

    public function settings(Request $request): View
    {
        $settings = Setting::query()
            ->whereIn('key', [
                'sidebar_title',
                'sidebar_panel',
                'sidebar_logo',
                'print_logo',
                'print_email',
                'print_phone',
                'print_address',
            ])
            ->pluck('value', 'key');

        return view('pos.settings', [
            'user' => $request->user(),
            'sidebarTitle' => $settings->get('sidebar_title', 'Fixit POS'),
            'sidebarPanel' => $settings->get('sidebar_panel', 'ADMIN PANEL'),
            'sidebarLogo' => $settings->get('sidebar_logo'),
            'printLogo' => $settings->get('print_logo'),
            'printEmail' => $settings->get('print_email'),
            'printPhone' => $settings->get('print_phone'),
            'printAddress' => $settings->get('print_address'),
            'canManageUsers' => $request->user()?->role === 'admin',
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sidebar_title' => ['required', 'string', 'max:255'],
            'sidebar_panel' => ['required', 'string', 'max:255'],
            'sidebar_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'print_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'print_email' => ['nullable', 'email', 'max:255'],
            'print_phone' => ['nullable', 'string', 'max:100'],
            'print_address' => ['nullable', 'string', 'max:500'],
        ]);

        Setting::query()->updateOrCreate(
            ['key' => 'sidebar_title'],
            ['value' => $validated['sidebar_title']]
        );

        Setting::query()->updateOrCreate(
            ['key' => 'sidebar_panel'],
            ['value' => $validated['sidebar_panel']]
        );

        if ($request->hasFile('sidebar_logo')) {
            $logoPath = $request->file('sidebar_logo')->store('settings', 'public');

            Setting::query()->updateOrCreate(
                ['key' => 'sidebar_logo'],
                ['value' => $logoPath]
            );
        }

        if ($request->hasFile('print_logo')) {
            $logoPath = $request->file('print_logo')->store('settings', 'public');

            Setting::query()->updateOrCreate(
                ['key' => 'print_logo'],
                ['value' => $logoPath]
            );
        }

        Setting::query()->updateOrCreate(
            ['key' => 'print_email'],
            ['value' => $validated['print_email'] ?? null]
        );

        Setting::query()->updateOrCreate(
            ['key' => 'print_phone'],
            ['value' => $validated['print_phone'] ?? null]
        );

        Setting::query()->updateOrCreate(
            ['key' => 'print_address'],
            ['value' => $validated['print_address'] ?? null]
        );

        return redirect()
            ->route('pos.settings')
            ->with('success', 'Settings updated successfully.');
    }

    public function storeUserFromSettings(Request $request): RedirectResponse
    {
        if ($request->user()?->role !== 'admin') {
            abort(403, 'Only admin can create users from settings.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:admin,manager,staff,admission'],
        ]);

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('pos.settings')
            ->with('success', 'New user created successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateStudent(Request $request, ?Student $student = null, bool $isCreate = false): array
    {
        $validated = $request->validate([
            'admission_for' => ['nullable', 'array'],
            'admission_for.*' => ['string'],
            'name' => ['required', 'string', 'max:255'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'cnic' => ['nullable', 'string', 'max:50'],
            'student_image_data' => [$isCreate ? 'required' : 'nullable', 'string'],
            'date_of_birth' => ['nullable', 'date'],
            'domicile' => ['nullable', 'string', 'max:255'],
            'religion' => ['nullable', 'string', 'max:255'],
            'cell' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:50'],
            'current_address' => ['nullable', 'string'],
            'source_of_income' => ['nullable', 'string', 'max:255'],
            'total_fee' => ['nullable', 'integer', 'min:0'],
            'paid_fee' => ['nullable', 'integer', 'min:0'],
            'experience' => ['nullable', 'string'],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['string'],
            'suggestion' => ['nullable', 'string'],
            'academic_qualification' => ['nullable', 'array'],
            'academic_qualification.matric.marks_obtained' => ['nullable', 'string', 'max:255'],
            'academic_qualification.matric.total_marks' => ['nullable', 'string', 'max:255'],
            'academic_qualification.matric.roll_no' => ['nullable', 'string', 'max:255'],
            'academic_qualification.matric.session' => ['nullable', 'string', 'max:255'],
            'academic_qualification.matric.division_grade' => ['nullable', 'string', 'max:255'],
            'academic_qualification.matric.subjects' => ['nullable', 'string', 'max:255'],
            'academic_qualification.matric.institute' => ['nullable', 'string', 'max:255'],
            'academic_qualification.intermediate.marks_obtained' => ['nullable', 'string', 'max:255'],
            'academic_qualification.intermediate.total_marks' => ['nullable', 'string', 'max:255'],
            'academic_qualification.intermediate.roll_no' => ['nullable', 'string', 'max:255'],
            'academic_qualification.intermediate.session' => ['nullable', 'string', 'max:255'],
            'academic_qualification.intermediate.division_grade' => ['nullable', 'string', 'max:255'],
            'academic_qualification.intermediate.subjects' => ['nullable', 'string', 'max:255'],
            'academic_qualification.intermediate.institute' => ['nullable', 'string', 'max:255'],
            'academic_qualification.graduation.marks_obtained' => ['nullable', 'string', 'max:255'],
            'academic_qualification.graduation.total_marks' => ['nullable', 'string', 'max:255'],
            'academic_qualification.graduation.roll_no' => ['nullable', 'string', 'max:255'],
            'academic_qualification.graduation.session' => ['nullable', 'string', 'max:255'],
            'academic_qualification.graduation.division_grade' => ['nullable', 'string', 'max:255'],
            'academic_qualification.graduation.subjects' => ['nullable', 'string', 'max:255'],
            'academic_qualification.graduation.institute' => ['nullable', 'string', 'max:255'],
        ]);

        $totalFee = (int) ($validated['total_fee'] ?? 0);
        $paidFee = (int) ($validated['paid_fee'] ?? 0);
        $validated['remaining_fee'] = max($totalFee - $paidFee, 0);
        $validated['total_fee'] = $totalFee;
        $validated['paid_fee'] = $paidFee;
        $validated['admission_for'] = $validated['admission_for'] ?? [];
        $validated['documents'] = $validated['documents'] ?? [];
        $validated['academic_qualification'] = $validated['academic_qualification'] ?? [];
        $validated['photo_path'] = $student?->photo_path;

        if (!empty($validated['student_image_data'])) {
            $newPhotoPath = $this->storeStudentImageFromCamera((string) $validated['student_image_data']);

            if (!empty($student?->photo_path) && Storage::disk('public')->exists($student->photo_path)) {
                Storage::disk('public')->delete($student->photo_path);
            }

            $validated['photo_path'] = $newPhotoPath;
        }

        unset($validated['student_image_data']);

        return $validated;
    }

    private function getNextStudentSerialNumber(): int
    {
        $currentMax = (int) Student::query()->max('serial_no');

        if ($currentMax <= 0) {
            $currentMax = (int) Student::query()->count();
        }

        return $currentMax + 1;
    }

    private function formatStudentCode(int $serialNo): string
    {
        return 'STD-' . str_pad((string) $serialNo, 4, '0', STR_PAD_LEFT);
    }

    private function storeStudentImageFromCamera(string $imageData): string
    {
        if (!str_starts_with($imageData, 'data:image/')) {
            throw ValidationException::withMessages([
                'student_image_data' => 'Invalid student image format.',
            ]);
        }

        [$meta, $encodedData] = explode(',', $imageData, 2) + [null, null];

        if ($meta === null || $encodedData === null) {
            throw ValidationException::withMessages([
                'student_image_data' => 'Invalid student image payload.',
            ]);
        }

        if (!str_contains($meta, ';base64')) {
            throw ValidationException::withMessages([
                'student_image_data' => 'Student image must be base64 encoded.',
            ]);
        }

        $extension = Str::of($meta)
            ->after('data:image/')
            ->before(';')
            ->toString();

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($extension, $allowedExtensions, true)) {
            throw ValidationException::withMessages([
                'student_image_data' => 'Unsupported student image type.',
            ]);
        }

        $binaryImage = base64_decode($encodedData, true);
        if ($binaryImage === false) {
            throw ValidationException::withMessages([
                'student_image_data' => 'Student image could not be decoded.',
            ]);
        }

        $fileName = 'students/' . now()->format('YmdHis') . '_' . Str::random(10) . '.' . $extension;
        Storage::disk('public')->put($fileName, $binaryImage);

        return $fileName;
    }

    /**
     * @return array<string, mixed>
     */
    private function validateStaff(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'cnic' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'designation' => ['nullable', 'string', 'max:255'],
            'salary' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'join_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['salary'] = (int) ($validated['salary'] ?? 0);

        return $validated;
    }

    /**
     * @return array<string, mixed>
     */
    private function validateExpense(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:0'],
            'expense_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['amount'] = (int) $validated['amount'];

        return $validated;
    }

    private function buildStudentsFilterQuery(Request $request): Builder
    {
        $search = trim((string) $request->query('q', ''));
        $feeStatus = (string) $request->query('fee_status', 'all');
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');

        $studentsQuery = Student::query();

        if ($search !== '') {
            $studentsQuery->where(function ($query) use ($search): void {
                $query
                    ->where('name', 'like', '%' . $search . '%')
                    ->orWhere('father_name', 'like', '%' . $search . '%')
                    ->orWhere('cnic', 'like', '%' . $search . '%')
                    ->orWhere('student_code', 'like', '%' . $search . '%')
                    ->orWhere('cell', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        if ($feeStatus === 'remaining') {
            $studentsQuery->where('remaining_fee', '>', 0);
        } elseif ($feeStatus === 'paid') {
            $studentsQuery
                ->where('remaining_fee', '=', 0)
                ->where('paid_fee', '>', 0);
        }

        if ($dateFrom !== '') {
            $studentsQuery->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $studentsQuery->whereDate('created_at', '<=', $dateTo);
        }

        return $studentsQuery;
    }

    private function buildStaffFilterQuery(Request $request): Builder
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        $staffQuery = Staff::query();

        if ($search !== '') {
            $staffQuery->where(function ($query) use ($search): void {
                $query
                    ->where('name', 'like', '%' . $search . '%')
                    ->orWhere('designation', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($status !== 'all') {
            $staffQuery->where('status', $status);
        }

        return $staffQuery;
    }

    private function buildExpensesFilterQuery(Request $request): Builder
    {
        $search = trim((string) $request->query('q', ''));
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');

        $query = Expense::query();

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder
                    ->where('title', 'like', '%' . $search . '%')
                    ->orWhere('notes', 'like', '%' . $search . '%');
            });
        }

        if ($dateFrom !== '') {
            $query->whereDate('expense_date', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $query->whereDate('expense_date', '<=', $dateTo);
        }

        return $query;
    }
}
