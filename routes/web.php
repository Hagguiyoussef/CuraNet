<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CnamController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ClinicSettingsController;
use App\Http\Controllers\Platform\ClinicController as PlatformClinicController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('patients', PatientController::class);
    Route::resource('doctors', DoctorController::class);
    Route::resource('appointments', AppointmentController::class);
    Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.status');
    Route::resource('medical-records', MedicalRecordController::class);
    Route::resource('medicines', MedicineController::class);
    Route::patch('/medicines/{medicine}/restock', [MedicineController::class, 'restock'])->name('medicines.restock');
    Route::resource('invoices', InvoiceController::class);
    Route::patch('/invoices/{invoice}/paid', [InvoiceController::class, 'markPaid'])->name('invoices.paid');

    // CNAM
    Route::prefix('cnam')->name('cnam.')->group(function () {
        Route::get('/',                         [CnamController::class, 'index'])->name('index');
        Route::post('/bordereau',               [CnamController::class, 'bordereau'])->name('bordereau');
        Route::post('/generate',                [CnamController::class, 'generateTxt'])->name('generate');
        Route::get('/actes',                    [CnamController::class, 'actes'])->name('actes');
        Route::post('/actes',                   [CnamController::class, 'storeActe'])->name('actes.store');
        Route::delete('/actes/{acte}',          [CnamController::class, 'destroyActe'])->name('actes.destroy');
        Route::get('/historique',               [CnamController::class, 'historique'])->name('historique');
        Route::patch('/bordereaux/{bordereau}', [CnamController::class, 'updateStatut'])->name('bordereaux.statut');
        Route::get('/acte',                     [CnamController::class, 'getActe'])->name('acte.get');
    });

    // Admin only
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserManagementController::class);
        Route::get('clinic', [ClinicSettingsController::class, 'edit'])->name('clinic.edit');
        Route::patch('clinic', [ClinicSettingsController::class, 'update'])->name('clinic.update');
        Route::get('reports',                   [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export',            [ReportController::class, 'export'])->name('reports.export');
    });

    Route::middleware('role:super_admin')->prefix('platform')->name('platform.')->group(function () {
        Route::get('/', fn() => redirect()->route('platform.clinics.index'))->name('dashboard');
        Route::get('clinics', [PlatformClinicController::class, 'index'])->name('clinics.index');
        Route::get('clinics/create', [PlatformClinicController::class, 'create'])->name('clinics.create');
        Route::post('clinics', [PlatformClinicController::class, 'store'])->name('clinics.store');
        Route::get('clinics/{clinic}', [PlatformClinicController::class, 'show'])->name('clinics.show');
        Route::patch('clinics/{clinic}', [PlatformClinicController::class, 'update'])->name('clinics.update');
    });
});

require __DIR__.'/auth.php';
