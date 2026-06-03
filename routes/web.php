<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\LecturerSubjectController as AdminLecturerSubjectController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\AttendanceReportController as AdminAttendanceReportController;
use App\Http\Controllers\Dosen\ScheduleController as DosenScheduleController;
use App\Http\Controllers\Dosen\PermissionRequestController as DosenPermissionRequestController;
use App\Http\Controllers\Dosen\RescheduleController as DosenRescheduleController;
use App\Http\Controllers\Mahasiswa\AttendanceController as MahasiswaAttendanceController;
use App\Http\Controllers\Mahasiswa\AttendanceReportController as MahasiswaAttendanceReportController;
use App\Http\Controllers\Mahasiswa\PermissionRequestController as MahasiswaPermissionRequestController;
use App\Http\Controllers\OrangTua\ChildAttendanceController as OrangTuaChildAttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/favicon.ico', function () {
    return response()->file(public_path('favicon.svg'), [
        'Content-Type' => 'image/svg+xml',
    ]);
});

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
Route::put('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');

Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
Route::get('/admin/users/create', [AdminUserController::class, 'create'])->name('admin.users.create');
Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
Route::delete('/admin/users/{id}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

Route::get('/admin/lecturer-subjects', [AdminLecturerSubjectController::class, 'index'])->name('admin.lecturer-subjects.index');
Route::post('/admin/lecturer-subjects', [AdminLecturerSubjectController::class, 'store'])->name('admin.lecturer-subjects.store');
Route::delete('/admin/lecturer-subjects/{id}', [AdminLecturerSubjectController::class, 'destroy'])->name('admin.lecturer-subjects.destroy');

Route::get('/admin/schedules', [AdminScheduleController::class, 'index'])->name('admin.schedules.index');
Route::get('/admin/schedules/create', [AdminScheduleController::class, 'create'])->name('admin.schedules.create');
Route::post('/admin/schedules', [AdminScheduleController::class, 'store'])->name('admin.schedules.store');
Route::get('/admin/schedules/{id}/edit', [AdminScheduleController::class, 'edit'])->name('admin.schedules.edit');
Route::put('/admin/schedules/{id}', [AdminScheduleController::class, 'update'])->name('admin.schedules.update');
Route::delete('/admin/schedules/{id}', [AdminScheduleController::class, 'destroy'])->name('admin.schedules.destroy');

Route::get('/admin/attendance-reports', [AdminAttendanceReportController::class, 'index'])->name('admin.attendance-reports.index');
Route::get('/admin/attendance-reports/export-csv', [AdminAttendanceReportController::class, 'exportCsv'])->name('admin.attendance-reports.export-csv');

Route::get('/dosen/schedules', [DosenScheduleController::class, 'index'])->name('dosen.schedules.index');
Route::post('/dosen/schedules/{scheduleId}/attendance-sessions', [DosenScheduleController::class, 'storeAttendanceSession'])->name('dosen.attendance-sessions.store');
Route::get('/dosen/attendance-sessions/{attendanceSessionId}', [DosenScheduleController::class, 'showAttendanceSession'])->name('dosen.attendance-sessions.show');

Route::get('/dosen/permissions', [DosenPermissionRequestController::class, 'index'])->name('dosen.permissions.index');
Route::put('/dosen/permissions/{id}/approve', [DosenPermissionRequestController::class, 'approve'])->name('dosen.permissions.approve');
Route::put('/dosen/permissions/{id}/reject', [DosenPermissionRequestController::class, 'reject'])->name('dosen.permissions.reject');

Route::get('/dosen/reschedules', [DosenRescheduleController::class, 'index'])->name('dosen.reschedules.index');
Route::get('/dosen/reschedules/{id}/edit', [DosenRescheduleController::class, 'edit'])->name('dosen.reschedules.edit');
Route::put('/dosen/reschedules/{id}', [DosenRescheduleController::class, 'update'])->name('dosen.reschedules.update');

Route::get('/mahasiswa/attendance/scan', [MahasiswaAttendanceController::class, 'scanPage'])->name('mahasiswa.attendance.scan-page');
Route::post('/mahasiswa/attendance/scan', [MahasiswaAttendanceController::class, 'processScanInput'])->name('mahasiswa.attendance.scan-input');
Route::get('/attendance/scan/{qrCode}', [MahasiswaAttendanceController::class, 'scan'])->name('mahasiswa.attendance.scan');

Route::get('/mahasiswa/attendance/percentages', [MahasiswaAttendanceReportController::class, 'index'])->name('mahasiswa.attendance.percentages');

Route::get('/mahasiswa/permissions', [MahasiswaPermissionRequestController::class, 'index'])->name('mahasiswa.permissions.index');
Route::post('/mahasiswa/permissions', [MahasiswaPermissionRequestController::class, 'store'])->name('mahasiswa.permissions.store');

Route::get('/orang-tua/attendance', [OrangTuaChildAttendanceController::class, 'index'])->name('orang-tua.attendance.index');
Route::get('/orang-tua/attendance/subjects/{subjectId}', [OrangTuaChildAttendanceController::class, 'showSubject'])->name('orang-tua.attendance.show');