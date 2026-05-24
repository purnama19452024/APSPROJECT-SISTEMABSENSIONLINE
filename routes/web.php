<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LeaveController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\ProfileController;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('employees', EmployeeController::class);
    Route::resource('attendances', AttendanceController::class)->except(['show']);
    Route::get('/attendances/quick', [AttendanceController::class, 'quickForm'])->name('attendances.quick');
    Route::post('/attendances/quick', [AttendanceController::class, 'quickStore']);
    Route::resource('users', UserController::class);
    Route::resource('leaves', LeaveController::class)->parameters(['leaves' => 'leave']);
    Route::resource('schedules', ScheduleController::class)->except(['show']);
    Route::post('schedules/{schedule}/attend', [ScheduleController::class, 'attend'])->name('schedules.attend');

    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
});

Route::prefix('karyawan')->name('karyawan.')->middleware(['auth', 'role:supervisor'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::resource('attendances', AttendanceController::class)->except(['show']);
    Route::get('/attendances/quick', [AttendanceController::class, 'quickForm'])->name('attendances.quick');
    Route::post('/attendances/quick', [AttendanceController::class, 'quickStore']);
    Route::resource('leaves', LeaveController::class)->parameters(['leaves' => 'leave']);

    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::post('schedules/{schedule}/attend', [ScheduleController::class, 'attend'])->name('schedules.attend');

    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::prefix('user')->name('user.')->middleware(['auth', 'role:user'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::get('/attendances/create', [AttendanceController::class, 'create'])->name('attendances.create');
    Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
    Route::get('/attendances/quick', [AttendanceController::class, 'quickForm'])->name('attendances.quick');
    Route::post('/attendances/quick', [AttendanceController::class, 'quickStore']);
    Route::get('/attendances/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendances.edit');
    Route::put('/attendances/{attendance}', [AttendanceController::class, 'update'])->name('attendances.update');

    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');
    Route::get('/leaves/create', [LeaveController::class, 'create'])->name('leaves.create');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');

    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::post('schedules/{schedule}/attend', [ScheduleController::class, 'attend'])->name('schedules.attend');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
