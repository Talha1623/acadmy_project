<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\PosPageController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::redirect('/', '/login');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/dashboard/admin', AdminDashboardController::class)
        ->middleware('role:admin')
        ->name('dashboard.admin');

    Route::get('/dashboard/manager', ManagerDashboardController::class)
        ->middleware('role:manager')
        ->name('dashboard.manager');

    Route::get('/dashboard/staff', StaffDashboardController::class)
        ->middleware('role:staff')
        ->name('dashboard.staff');

    Route::middleware('role:admin,manager,staff,admission')->group(function () {
        Route::get('/add-new-student', [PosPageController::class, 'addStudent'])->name('pos.add-student');
        Route::get('/add-new-student/export/excel', [PosPageController::class, 'exportStudentsExcel'])->name('pos.add-student.export.excel');
        Route::get('/add-new-student/export/pdf', [PosPageController::class, 'exportStudentsPdf'])->name('pos.add-student.export.pdf');
        Route::get('/add-new-student/create', [PosPageController::class, 'createStudent'])->name('pos.add-student.create');
        Route::post('/add-new-student', [PosPageController::class, 'storeStudent'])->name('pos.add-student.store');
        Route::get('/add-new-student/{student}', [PosPageController::class, 'showStudent'])->name('pos.add-student.show');
        Route::get('/add-new-student/{student}/print', [PosPageController::class, 'printStudent'])->name('pos.add-student.print');
        Route::get('/add-new-student/{student}/edit', [PosPageController::class, 'editStudent'])->name('pos.add-student.edit');
        Route::put('/add-new-student/{student}', [PosPageController::class, 'updateStudent'])->name('pos.add-student.update');
        Route::delete('/add-new-student/{student}', [PosPageController::class, 'destroyStudent'])->name('pos.add-student.destroy');
    });

    Route::middleware('role:admin,manager,staff')->group(function () {
        Route::get('/remaining-fee', [PosPageController::class, 'remainingFee'])->name('pos.remaining-fee');
        Route::post('/remaining-fee/{student}/settle', [PosPageController::class, 'settleFee'])->name('pos.remaining-fee.settle');
        Route::get('/paid-fee', [PosPageController::class, 'paidFee'])->name('pos.paid-fee');
        Route::post('/paid-fee/{student}/issue-certificate', [PosPageController::class, 'issueStudentCertificate'])->name('pos.paid-fee.issue-certificate');
    });

    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/salary/generate', [PosPageController::class, 'salaryGenerate'])->name('pos.salary.generate');
        Route::post('/salary/generate', [PosPageController::class, 'storeSalaryGenerate'])->name('pos.salary.generate.store');
        Route::get('/salary/paid', [PosPageController::class, 'salaryPaid'])->name('pos.salary.paid');
        Route::post('/salary/{salaryRecord}/mark-paid', [PosPageController::class, 'markSalaryPaid'])->name('pos.salary.mark-paid');
        Route::get('/salary/{salaryRecord}', [PosPageController::class, 'showSalaryRecord'])->name('pos.salary.show');
        Route::get('/salary/{salaryRecord}/print', [PosPageController::class, 'printSalaryRecord'])->name('pos.salary.print');
        Route::get('/all-staff', [PosPageController::class, 'allStaff'])->name('pos.all-staff');
        Route::get('/all-staff/export/excel', [PosPageController::class, 'exportStaffExcel'])->name('pos.all-staff.export.excel');
        Route::get('/all-staff/export/pdf', [PosPageController::class, 'exportStaffPdf'])->name('pos.all-staff.export.pdf');
        Route::get('/all-staff/create', [PosPageController::class, 'createStaff'])->name('pos.all-staff.create');
        Route::post('/all-staff', [PosPageController::class, 'storeStaff'])->name('pos.all-staff.store');
        Route::get('/all-staff/{staff}/edit', [PosPageController::class, 'editStaff'])->name('pos.all-staff.edit');
        Route::put('/all-staff/{staff}', [PosPageController::class, 'updateStaff'])->name('pos.all-staff.update');
        Route::delete('/all-staff/{staff}', [PosPageController::class, 'destroyStaff'])->name('pos.all-staff.destroy');
        Route::get('/total-income', [PosPageController::class, 'totalIncome'])->name('pos.total-income');
        Route::get('/expenses', [PosPageController::class, 'expenses'])->name('pos.expenses');
        Route::get('/expenses/export/excel', [PosPageController::class, 'exportExpensesExcel'])->name('pos.expenses.export.excel');
        Route::get('/expenses/export/pdf', [PosPageController::class, 'exportExpensesPdf'])->name('pos.expenses.export.pdf');
        Route::get('/expenses/create', [PosPageController::class, 'createExpense'])->name('pos.expenses.create');
        Route::post('/expenses', [PosPageController::class, 'storeExpense'])->name('pos.expenses.store');
        Route::get('/expenses/{expense}/edit', [PosPageController::class, 'editExpense'])->name('pos.expenses.edit');
        Route::put('/expenses/{expense}', [PosPageController::class, 'updateExpense'])->name('pos.expenses.update');
        Route::delete('/expenses/{expense}', [PosPageController::class, 'destroyExpense'])->name('pos.expenses.destroy');
        Route::get('/setting', [PosPageController::class, 'settings'])->name('pos.settings');
        Route::post('/setting', [PosPageController::class, 'updateSettings'])->name('pos.settings.update');
        Route::post('/setting/users', [PosPageController::class, 'storeUserFromSettings'])
            ->middleware('role:admin')
            ->name('pos.settings.users.store');
    });
});
