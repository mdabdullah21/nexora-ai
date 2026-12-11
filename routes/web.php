<?php

use App\Http\Controllers\NexoraController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NexoraController::class, 'dashboard'])->name('dashboard');
Route::get('/crm', [NexoraController::class, 'crm'])->name('crm.index');
Route::post('/crm', [NexoraController::class, 'storeDeal'])->name('crm.store');

Route::get('/ai/approvals', [NexoraController::class, 'approvals'])->name('ai.approvals');
Route::post('/ai/approvals/{approval}', [NexoraController::class, 'updateApproval'])->name('ai.approvals.update');

Route::get('/employees', [NexoraController::class, 'employees'])->name('employees.index');
Route::post('/employees', [NexoraController::class, 'storeEmployee'])->name('employees.store');

Route::get('/attendance', [NexoraController::class, 'attendance'])->name('attendance.index');
Route::get('/leave', [NexoraController::class, 'leave'])->name('leave.index');
Route::post('/leave/{leave}', [NexoraController::class, 'updateLeave'])->name('leave.update');
Route::get('/reports', [NexoraController::class, 'reports'])->name('reports.index');
