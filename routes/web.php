<?php

use App\Http\Controllers\NexoraController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NexoraController::class, 'dashboard'])->name('dashboard');
Route::get('/crm', [NexoraController::class, 'crm'])->name('crm.index');
Route::get('/ai/approvals', [NexoraController::class, 'approvals'])->name('ai.approvals');
Route::post('/ai/approvals', [NexoraController::class, 'updateApproval'])->name('ai.approvals.update');

Route::get('/employees', [NexoraController::class, 'module'])->defaults('section', 'employees')->name('employees.index');
Route::get('/attendance', [NexoraController::class, 'module'])->defaults('section', 'attendance')->name('attendance.index');
Route::get('/leave', [NexoraController::class, 'module'])->defaults('section', 'leave')->name('leave.index');
Route::get('/reports', [NexoraController::class, 'module'])->defaults('section', 'reports')->name('reports.index');
