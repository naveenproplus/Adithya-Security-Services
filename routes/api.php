<?php

use App\Http\Controllers\Api\Agent\AgentAuthController;
use App\Http\Controllers\Api\Agent\AttendanceController as AgentAttendanceController;
use App\Http\Controllers\Api\Agent\DashboardController as AgentDashboardController;
use App\Http\Controllers\Api\Agent\EmployeeController as AgentEmployeeController;
use App\Http\Controllers\Api\Agent\OvertimeController as AgentOvertimeController;
use App\Http\Controllers\Api\Agent\TicketController as AgentTicketController;
use Illuminate\Support\Facades\Route;

// Agent Mobile API — v1
Route::prefix('v1/agent')->group(function () {

    // Public (unauthenticated)
    Route::post('/login', [AgentAuthController::class, 'login'])->name('api.agent.login');

    // Protected by Sanctum token + active-agent middleware
    Route::middleware(['auth:sanctum', 'agent.active'])->group(function () {

        Route::post('/logout', [AgentAuthController::class, 'logout'])->name('api.agent.logout');

        // Dashboard
        Route::get('/dashboard', [AgentDashboardController::class, 'index'])->name('api.agent.dashboard');

        // Assigned employees
        Route::get('/employees', [AgentEmployeeController::class, 'index'])->name('api.agent.employees.index');
        Route::get('/employees/{employee}', [AgentEmployeeController::class, 'show'])->name('api.agent.employees.show');

        // Attendance
        Route::post('/employees/{employee}/attendance', [AgentAttendanceController::class, 'store'])->name('api.agent.attendance.store');
        Route::put('/employees/{employee}/attendance/{date}', [AgentAttendanceController::class, 'update'])->name('api.agent.attendance.update');

        // Overtime / extra hours
        Route::post('/employees/{employee}/overtime', [AgentOvertimeController::class, 'store'])->name('api.agent.overtime.store');
        Route::put('/employees/{employee}/overtime/{date}', [AgentOvertimeController::class, 'update'])->name('api.agent.overtime.update');

        // Support tickets
        Route::get('/tickets', [AgentTicketController::class, 'index'])->name('api.agent.tickets.index');
        Route::post('/tickets', [AgentTicketController::class, 'store'])->name('api.agent.tickets.store');
        Route::get('/tickets/{ticket}', [AgentTicketController::class, 'show'])->name('api.agent.tickets.show');
        Route::post('/tickets/{ticket}/messages', [AgentTicketController::class, 'reply'])->name('api.agent.tickets.reply');
    });
});
