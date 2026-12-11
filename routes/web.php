<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\NexoraController;
use App\Http\Controllers\WorkspaceController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
Route::get('/users', [AuthController::class, 'users'])->name('users.index');
Route::post('/users', [AuthController::class, 'storeUser'])->name('users.store');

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
Route::get('/employees/{employee}', [NexoraController::class, 'showEmployee'])->name('employees.show');
Route::post('/employees/{employee}/documents', [NexoraController::class, 'updateEmployeeDocuments'])->name('employees.documents');
Route::post('/employees/{employee}/documents/{docKey}/upload', [NexoraController::class, 'uploadEmployeeDocument'])->name('employees.documents.upload');
Route::get('/employees/{employee}/documents/{docKey}/view', [NexoraController::class, 'viewEmployeeDocument'])->name('employees.documents.view');

Route::get('/crm', [NexoraController::class, 'crm'])->name('crm.index');
Route::post('/crm', [NexoraController::class, 'storeDeal'])->name('crm.store');
Route::get('/kpi', [WorkspaceController::class, 'kpi'])->name('kpi.index');
Route::get('/reports', [NexoraController::class, 'reports'])->name('reports.index');

Route::get('/ai/assistant', [WorkspaceController::class, 'assistant'])->name('ai.assistant');
Route::post('/ai/assistant/send', [WorkspaceController::class, 'sendAssistantMessage'])->name('ai.assistant.send');
Route::post('/ai/assistant/clear', [WorkspaceController::class, 'clearAssistant'])->name('ai.assistant.clear');
Route::get('/ai/report', [WorkspaceController::class, 'printReport'])->name('ai.report');
Route::get('/ai/approvals', [NexoraController::class, 'approvals'])->name('ai.approvals');
Route::post('/ai/approvals/{approval}', [NexoraController::class, 'updateApproval'])->name('ai.approvals.update');

Route::get('/announcements', [WorkspaceController::class, 'announcements'])->name('announcements.index');
Route::get('/notifications', [WorkspaceController::class, 'notifications'])->name('notifications.index');
Route::get('/departments', [WorkspaceController::class, 'departments'])->name('departments.index');
Route::get('/audit-log', [WorkspaceController::class, 'auditLog'])->name('audit.index');
Route::get('/settings', [WorkspaceController::class, 'settings'])->name('settings.index');
Route::get('/ai/insights', [WorkspaceController::class, 'aiInsights'])->name('ai.insights');
Route::get('/projects/{id}', [WorkspaceController::class, 'projectDetail'])->name('projects.show');
Route::get('/landing', [WorkspaceController::class, 'landing'])->name('landing');
