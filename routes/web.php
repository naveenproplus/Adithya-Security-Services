<?php

use App\Http\Controllers\Admin\ActionLogController;
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\AdvanceController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeductionController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SalaryController;
use App\Http\Controllers\Admin\SecurityEmployeeController;
use App\Http\Controllers\Admin\AppUpdateController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SupportTicketController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\GeneralController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// User login (placeholder until user frontend is implemented)
Route::get('user/login', function () {
    if (Auth::check() && Auth::user()->user_type === 'user') {
        return redirect('/');
    }

    if (view()->exists('user.auth.login')) {
        return view('user.auth.login');
    }

    return response('User login page is not implemented yet.', 501);
})->name('user.login');

// Admin unauthorized page
Route::get('unauthorized', function () {
    return view('admin.unauthorized');
})->name('admin.unauthorized');

// Admin Auth and Dashboard routes
Route::get('/', function () {
    if (Auth::check() && Auth::user()->user_type === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('admin.login');
});

Route::get('login', function () {
    if (Auth::check() && Auth::user()->user_type === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return view('admin.auth.login');
})->name('admin.login');

Route::get('forget-password', function () {
    return view('admin.auth.login');
})->name('admin.forget-password');

Route::post('login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::get('refresh-csrf-token', [AdminAuthController::class, 'refreshCsrfToken'])->name('admin.refresh-csrf');

// Admin Routes (Protected by admin middleware)
Route::middleware(['admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Agents
    Route::resource('agents', AgentController::class, ['as' => 'admin']);
    Route::post('agents/{id}/restore', [AgentController::class, 'restore'])->name('admin.agents.restore');

    // Companies
    Route::resource('companies', CompanyController::class, ['as' => 'admin']);
    Route::post('companies/{id}/restore', [CompanyController::class, 'restore'])->name('admin.companies.restore');

    // Security Employees
    Route::resource('security-employees', SecurityEmployeeController::class, ['as' => 'admin']);
    Route::post('security-employees/{id}/restore', [SecurityEmployeeController::class, 'restore'])->name('admin.security-employees.restore');

    // Attendance
    Route::controller(AttendanceController::class)->prefix('attendance')->group(function () {
        Route::get('/', 'index')->name('admin.attendance.index');
        Route::put('/{attendance}', 'update')->name('admin.attendance.update');
    });

    // Support Tickets
    Route::controller(SupportTicketController::class)->prefix('support-tickets')->group(function () {
        Route::get('/', 'index')->name('admin.support-tickets.index');
        Route::get('/{supportTicket}', 'show')->name('admin.support-tickets.show');
        Route::post('/{supportTicket}/reply', 'reply')->name('admin.support-tickets.reply');
        Route::post('/{supportTicket}/close', 'close')->name('admin.support-tickets.close');
    });

    // Salary
    Route::controller(SalaryController::class)->prefix('salary')->group(function () {
        Route::get('/summaries', 'summaries')->name('admin.salary.summaries');
        Route::post('/summaries/generate', 'generate')->name('admin.salary.generate');
        Route::post('/summaries/{summary}/finalize', 'finalize')->name('admin.salary.finalize');
    });

    // Advances
    Route::resource('advances', AdvanceController::class, ['as' => 'admin'])->except(['show']);

    // Deductions
    Route::resource('deductions', DeductionController::class, ['as' => 'admin'])->except(['show']);

    // Finance
    Route::controller(FinanceController::class)->prefix('finance')->group(function () {
        Route::get('/revenue', 'revenueIndex')->name('admin.finance.revenue.index');
        Route::post('/revenue', 'revenueStore')->name('admin.finance.revenue.store');
        Route::put('/revenue/{revenue}', 'revenueUpdate')->name('admin.finance.revenue.update');
        Route::delete('/revenue/{revenue}', 'revenueDestroy')->name('admin.finance.revenue.destroy');
        Route::get('/expenses', 'expensesIndex')->name('admin.finance.expenses.index');
        Route::post('/expenses', 'expensesStore')->name('admin.finance.expenses.store');
        Route::put('/expenses/{expense}', 'expensesUpdate')->name('admin.finance.expenses.update');
        Route::delete('/expenses/{expense}', 'expensesDestroy')->name('admin.finance.expenses.destroy');
        Route::get('/pl', 'pl')->name('admin.finance.pl');
    });

    // Reports
    Route::controller(ReportController::class)->prefix('reports')->group(function () {
        Route::get('/', 'index')->name('admin.reports.index');
        Route::get('/attendance', 'attendance')->name('admin.reports.attendance');
        Route::get('/salary', 'salary')->name('admin.reports.salary');
        Route::get('/advances', 'advances')->name('admin.reports.advances');
        Route::get('/expenses', 'expenses')->name('admin.reports.expenses');
    });

    // Logout
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Backup (POST + iframe download, same flow as Maruthi-Wire-Netting)
    Route::post('/backups/download', [BackupController::class, 'download'])
        ->middleware('permission:View Backups')
        ->name('admin.backup.download');

    // Profile
    Route::controller(ProfileController::class)->prefix('profile')->group(function () {
        Route::get('/', 'index')->name('admin.profile.index');
        Route::get('/edit', 'edit')->name('admin.profile.edit');
        Route::put('/', 'update')->name('admin.profile.update');
        Route::put('/password', 'updatePassword')->name('admin.profile.password');
    });

    // Roles & Permissions
    Route::resource('roles', RoleController::class, ['as' => 'admin']);
    Route::post('roles/{id}/restore', [RoleController::class, 'restore'])->name('admin.roles.restore');

    // Admin Users
    Route::resource('users', UserController::class, ['as' => 'admin']);
    Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('admin.users.restore');

    // Settings
    Route::controller(SettingController::class)->prefix('settings')->group(function () {
        Route::get('/', 'index')->name('admin.settings.index');
        Route::put('/', 'update')->name('admin.settings.update');
    });

    // App Update
    Route::controller(AppUpdateController::class)->prefix('app-update')->group(function () {
        Route::get('/', 'index')->name('admin.app-update.index');
        Route::put('/', 'update')->name('admin.app-update.update');
    });

    // Action Logs
    Route::controller(ActionLogController::class)->prefix('action-logs')->group(function () {
        Route::get('/', 'index')->name('admin.action-logs.index');
        Route::get('{id}', 'show')->name('admin.action-logs.show');
    });
});

Route::get('/getStates', [GeneralController::class, 'getStates'])->name('getStates');
Route::get('/getDistricts', [GeneralController::class, 'getDistricts'])->name('getDistricts');
Route::get('/getCities', [GeneralController::class, 'getCities'])->name('getCities');
Route::get('/getPinCodes', [GeneralController::class, 'getPinCodes'])->name('getPinCodes');

