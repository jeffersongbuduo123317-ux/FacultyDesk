<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\EmployeeAccountController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\StaffMemberController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\LeaveController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');

});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    // Dashboard
    Route::get('/', [InstructorController::class, 'dashboard'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Instructor Management
    |--------------------------------------------------------------------------
    */

    // Admin and Finance can view instructor records.
    Route::middleware('instructor.access')->group(function () {

        // Only Admin can create, edit, update, or delete instructors.
        Route::middleware('admin.access')->group(function () {

            Route::get('/instructors/create', [InstructorController::class, 'create'])
                ->name('instructors.create');

            Route::post('/instructors', [InstructorController::class, 'store'])
                ->name('instructors.store');

            Route::get('/instructors/{instructor}/edit', [InstructorController::class, 'edit'])
                ->name('instructors.edit');

            Route::match(['put', 'patch'], '/instructors/{instructor}', [
                InstructorController::class,
                'update',
            ])->name('instructors.update');

            Route::delete('/instructors/{instructor}', [
                InstructorController::class,
                'destroy',
            ])->name('instructors.destroy');

        });

        // Admin and Finance can view instructor records.
        Route::get('/instructors', [InstructorController::class, 'index'])
            ->name('instructors.index');

        Route::get('/instructors/{instructor}', [InstructorController::class, 'show'])
            ->name('instructors.show');

    });

    /*
    |--------------------------------------------------------------------------
    | Staff Management
    |--------------------------------------------------------------------------
    */

    Route::resource('staff', StaffMemberController::class);

    /*
    |--------------------------------------------------------------------------
    | Attendance Management
    |--------------------------------------------------------------------------
    */

    Route::resource('attendance', AttendanceController::class)
        ->except(['show']);

    /*
    |--------------------------------------------------------------------------
    | Holiday Management
    |--------------------------------------------------------------------------
    */

    Route::resource('holidays', HolidayController::class)
        ->except(['show']);

    /*
    |--------------------------------------------------------------------------
    | Leave Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('payroll.access')
        ->prefix('leaves')
        ->name('leaves.')
        ->group(function () {

            Route::get('/', [LeaveController::class, 'index'])
                ->name('index');

            Route::get('/create', [LeaveController::class, 'create'])
                ->name('create');

            Route::post('/', [LeaveController::class, 'store'])
                ->name('store');

            Route::patch('/{leave}/approve', [LeaveController::class, 'approve'])
                ->name('approve');

            Route::patch('/{leave}/reject', [LeaveController::class, 'reject'])
                ->name('reject');

        });

    /*
    |--------------------------------------------------------------------------
    | Employee Account Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('payroll.access')
        ->prefix('employee-accounts')
        ->name('employee-accounts.')
        ->group(function () {

            Route::get('/', [EmployeeAccountController::class, 'index'])
                ->name('index');

            Route::post('/', [EmployeeAccountController::class, 'store'])
                ->name('store');

            Route::post('/link', [EmployeeAccountController::class, 'link'])
                ->name('link');

        });

    /*
    |--------------------------------------------------------------------------
    | Payroll Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('payroll.access')
        ->prefix('payroll')
        ->name('payroll.')
        ->group(function () {

            // Payroll Dashboard
            Route::get('/', [PayrollController::class, 'index'])
                ->name('index');

            // Financial Reports
            Route::get('/reports', [PayrollController::class, 'financialReports'])
                ->name('reports');

            Route::get('/reports/excel', [
                PayrollController::class,
                'exportFinancialReportsExcel',
            ])->name('reports.excel');

            Route::get('/reports/pdf', [
                PayrollController::class,
                'exportFinancialReportsPdf',
            ])->name('reports.pdf');

            /*
            |--------------------------------------------------------------------------
            | Instructor Salaries
            |--------------------------------------------------------------------------
            */

            // Admin and Finance can view salary records.
            Route::get('/salaries', [PayrollController::class, 'salaries'])
                ->name('salaries');

            // Only Admin can create or modify salary records.
            Route::middleware('admin.access')->group(function () {

                Route::get('/salaries/create', [PayrollController::class, 'createSalary'])
                    ->name('salary.create');

                Route::post('/salaries', [PayrollController::class, 'storeSalary'])
                    ->name('salary.store');

                Route::get('/salaries/{instructorSalary}/edit', [
                    PayrollController::class,
                    'editSalary',
                ])->name('salary.edit');

                Route::put('/salaries/{instructorSalary}', [
                    PayrollController::class,
                    'updateSalary',
                ])->name('salary.update');

            });

            // Payroll Generation
            Route::get('/generate', [PayrollController::class, 'generateForm'])
                ->name('generate.form');

            Route::post('/generate', [PayrollController::class, 'generate'])
                ->name('generate');

            // Payroll Records
            Route::get('/records/{payrollRecord}', [PayrollController::class, 'show'])
                ->name('show');

            // Payment Management
            Route::get('/records/{payrollRecord}/payments/create', [
                PayrollController::class,
                'recordPaymentForm',
            ])->name('payment.create');

            Route::post('/records/{payrollRecord}/payments', [
                PayrollController::class,
                'storePayment',
            ])->name('payment.store');

            // Payment Receipts
            Route::get('/receipts/{paymentTransaction}', [
                PayrollController::class,
                'receipt',
            ])->name('receipt');

            Route::get('/receipts/{paymentTransaction}/download', [
                PayrollController::class,
                'downloadReceipt',
            ])->name('receipt.download');

        });

});
