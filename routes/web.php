<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientRegistrationController;
use App\Http\Controllers\RegistrationSlipController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ReportHistoryController;
use App\Http\Controllers\TestResultController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\HomePageSettingController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    $tests = \App\Models\Test::where('is_active', true)
        ->orderBy('name')
        ->get();

    $settings = \App\Models\Setting::pluck('value', 'key')->toArray();

    return view('welcome', compact('tests', 'settings'));
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.submit');
});

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Admin Profile
    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Patient Registration
    Route::get('/registration', [PatientRegistrationController::class, 'index'])
        ->name('registration.index');

    Route::post('/registration', [PatientRegistrationController::class, 'store'])
        ->name('registration.store');

    Route::get('/registration/{id}/slip', [RegistrationSlipController::class, 'show'])
        ->name('registration.slip');

    // Patients
    Route::get('/patients', [PatientController::class, 'index'])
        ->name('patients.index');

    Route::get('/patients/{id}/edit', [PatientController::class, 'edit'])
        ->name('patients.edit');

    Route::put('/patients/{id}', [PatientController::class, 'update'])
        ->name('patients.update');

    Route::delete('/patients/{id}', [PatientController::class, 'destroy'])
        ->name('patients.destroy');

    Route::get('/patients/{id}/history', [PatientController::class, 'history'])
        ->name('patients.history');

    // Test Management
    Route::get('/tests', [TestController::class, 'index'])
        ->name('tests.index');

    Route::post('/tests', [TestController::class, 'store'])
        ->name('tests.store');

    Route::get('/tests/{id}/edit', [TestController::class, 'edit'])
        ->name('tests.edit');

    Route::put('/tests/{id}', [TestController::class, 'update'])
        ->name('tests.update');

    Route::delete('/tests/{id}', [TestController::class, 'destroy'])
        ->name('tests.destroy');

    // Doctor Management
    Route::get('/doctors', [DoctorController::class, 'index'])
        ->name('doctors.index');

    Route::post('/doctors', [DoctorController::class, 'store'])
        ->name('doctors.store');

    Route::get('/doctors/{id}/edit', [DoctorController::class, 'edit'])
        ->name('doctors.edit');

    Route::put('/doctors/{id}', [DoctorController::class, 'update'])
        ->name('doctors.update');

    Route::delete('/doctors/{id}', [DoctorController::class, 'destroy'])
        ->name('doctors.destroy');

    // Report History
    Route::get('/reports/history', [ReportHistoryController::class, 'index'])
        ->name('reports.history');

    Route::get('/reports/{visitId}/view', [ReportHistoryController::class, 'show'])
        ->name('reports.show');

    Route::get('/reports/{visitId}/download', [ReportHistoryController::class, 'download'])
        ->name('reports.download');

    // Test Results
    Route::get('/results', [TestResultController::class, 'index'])
        ->name('results.index');

    Route::get('/results/{visitTestId}/create', [TestResultController::class, 'create'])
        ->name('results.create');

    Route::post('/results/{visitTestId}', [TestResultController::class, 'store'])
        ->name('results.store');

    Route::post('/results/{visitTestId}/store-all', [TestResultController::class, 'storeAll'])
        ->name('results.storeAll');

    Route::get('/results/entry/{id}/edit', [TestResultController::class, 'edit'])
        ->name('results.edit');

    Route::put('/results/entry/{id}', [TestResultController::class, 'update'])
        ->name('results.update');

    Route::post('/results/entry/{id}/verify', [TestResultController::class, 'verify'])
        ->name('results.verify');

    Route::post('/results/{visitTestId}/verify-all', [TestResultController::class, 'verifyAll'])
        ->name('results.verifyAll');

    Route::delete('/results/{visitTestId}', [TestResultController::class, 'destroy'])
        ->name('results.destroy');

    // Laboratory Settings
    Route::get('/settings', [SettingController::class, 'index'])
        ->name('settings.index');

    Route::put('/settings', [SettingController::class, 'update'])
        ->name('settings.update');

    // Home Page Settings
    Route::get('/home-page-settings', [HomePageSettingController::class, 'index'])
        ->name('home-page-settings.index');

    Route::put('/home-page-settings', [HomePageSettingController::class, 'update'])
        ->name('home-page-settings.update');

    // Payment Management
    Route::get('/payments', [PaymentController::class, 'index'])
        ->name('payments.index');

    Route::post('/payments/{visitId}', [PaymentController::class, 'store'])
        ->name('payments.store');

    Route::get('/payments/{paymentId}/receipt', [PaymentController::class, 'receipt'])
        ->name('payments.receipt');

    // Activity Logs
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->name('activity-logs.index');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');
});
