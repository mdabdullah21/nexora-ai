<?php

use App\Http\Controllers\NexoraController;
use App\Http\Controllers\WorkspaceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NexoraController::class, 'dashboard'])->name('dashboard');

Route::get('/projects', [WorkspaceController::class, 'projects'])->name('projects.index');
Route::get('/tasks', [WorkspaceController::class, 'tasks'])->name('tasks.index');
Route::get('/calendar', [WorkspaceController::class, 'calendar'])->name('calendar.index');
Route::get('/meetings', [WorkspaceController::class, 'meetings'])->name('meetings.index');

Route::get('/teams', [WorkspaceController::class, 'teams'])->name('teams.index');
Route::get('/attendance', [NexoraController::class, 'attendance'])->name('attendance.index');
Route::get('/leave', [NexoraController::class, 'leave'])->name('leave.index');
Route::post('/leave/{leave}', [NexoraController::class, 'updateLeave'])->name('leave.update');
Route::get('/employees', [NexoraController::class, 'employees'])->name('employees.index');
Route::post('/employees', [NexoraController::class, 'storeEmployee'])->name('employees.store');

Route::get('/crm', [NexoraController::class, 'crm'])->name('crm.index');
Route::post('/crm', [NexoraController::class, 'storeDeal'])->name('crm.store');
Route::get('/kpi', [WorkspaceController::class, 'kpi'])->name('kpi.index');
Route::get('/reports', [NexoraController::class, 'reports'])->name('reports.index');

Route::get('/ai/assistant', [WorkspaceController::class, 'assistant'])->name('ai.assistant');
Route::get('/ai/approvals', [NexoraController::class, 'approvals'])->name('ai.approvals');
Route::post('/ai/approvals/{approval}', [NexoraController::class, 'updateApproval'])->name('ai.approvals.update');

Route::get('/announcements', [WorkspaceController::class, 'announcements'])->name('announcements.index');
Route::get('/notifications', [WorkspaceController::class, 'notifications'])->name('notifications.index');
