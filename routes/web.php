<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ChecklistItemController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmergencyLightController;
use App\Http\Controllers\EmergencyLightInspectionController;
use App\Http\Controllers\ExtinguisherController;
use App\Http\Controllers\ExtinguisherTokenController;
use App\Http\Controllers\ExtinguisherTypeController;
use App\Http\Controllers\FloorLayoutController;
use App\Http\Controllers\HydrantController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->middleware('throttle:10,1');
});

Route::get('a/{token}', [ScanController::class, 'show'])
    ->where('token', '[A-Za-z0-9]+')
    ->name('scan.show');

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('scan', [ScanController::class, 'index'])->name('scan.index');
    Route::post('scan', [ScanController::class, 'lookup'])->name('scan.lookup');

    Route::get('apar', [ExtinguisherController::class, 'index'])->name('extinguishers.index');
    Route::get('apar/{extinguisher}', [ExtinguisherController::class, 'show'])
        ->whereNumber('extinguisher')
        ->name('extinguishers.show');
    Route::get('apar/{extinguisher}/qr.svg', [QrCodeController::class, 'show'])->name('extinguishers.qr');
    Route::get('qr/cetak', [QrCodeController::class, 'print'])->name('qr.print');
    Route::get('hydrant', [HydrantController::class, 'index'])->name('hydrants.index');

    // Lampu Emergency & Exit Sign: semua role bisa melihat.
    Route::get('lampu', [EmergencyLightController::class, 'index'])->name('lights.index');
    Route::get('lampu/{light}', [EmergencyLightController::class, 'show'])->whereNumber('light')->name('lights.show');

    // Denah layout APAR & Hydrant: semua role bisa melihat.
    Route::get('denah', [FloorLayoutController::class, 'index'])->name('layouts.index');
    Route::get('denah/{layout}', [FloorLayoutController::class, 'show'])->whereNumber('layout')->name('layouts.show');

    Route::get('inspeksi', [InspectionController::class, 'index'])->name('inspections.index');
    Route::get('inspeksi/export', [InspectionController::class, 'export'])->name('inspections.export');
    Route::get('inspeksi/{inspection}', [InspectionController::class, 'show'])->name('inspections.show');

    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('apar/{extinguisher}/inspeksi/baru', [InspectionController::class, 'create'])->name('inspections.create');
        Route::post('apar/{extinguisher}/inspeksi', [InspectionController::class, 'store'])->name('inspections.store');

        Route::get('lampu/{light}/inspeksi/baru', [EmergencyLightInspectionController::class, 'create'])->name('lights.inspections.create');
        Route::post('lampu/{light}/inspeksi', [EmergencyLightInspectionController::class, 'store'])->name('lights.inspections.store');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('apar/baru', [ExtinguisherController::class, 'create'])->name('extinguishers.create');
        Route::post('apar', [ExtinguisherController::class, 'store'])->name('extinguishers.store');
        Route::get('apar/{extinguisher}/ubah', [ExtinguisherController::class, 'edit'])->name('extinguishers.edit');
        Route::put('apar/{extinguisher}', [ExtinguisherController::class, 'update'])->name('extinguishers.update');
        Route::put('apar/{extinguisher}/token', [ExtinguisherTokenController::class, 'update'])->name('extinguishers.token');

        Route::get('hydrant/baru', [HydrantController::class, 'create'])->name('hydrants.create');
        Route::post('hydrant', [HydrantController::class, 'store'])->name('hydrants.store');
        Route::get('hydrant/{hydrant}/ubah', [HydrantController::class, 'edit'])->name('hydrants.edit');
        Route::put('hydrant/{hydrant}', [HydrantController::class, 'update'])->name('hydrants.update');

        Route::get('lampu/baru', [EmergencyLightController::class, 'create'])->name('lights.create');
        Route::post('lampu', [EmergencyLightController::class, 'store'])->name('lights.store');
        Route::get('lampu/{light}/ubah', [EmergencyLightController::class, 'edit'])->name('lights.edit');
        Route::put('lampu/{light}', [EmergencyLightController::class, 'update'])->name('lights.update');

        Route::get('denah/baru', [FloorLayoutController::class, 'create'])->name('layouts.create');
        Route::post('denah', [FloorLayoutController::class, 'store'])->name('layouts.store');
        Route::get('denah/{layout}/ubah', [FloorLayoutController::class, 'edit'])->name('layouts.edit');
        Route::put('denah/{layout}', [FloorLayoutController::class, 'update'])->name('layouts.update');
        Route::delete('denah/{layout}', [FloorLayoutController::class, 'destroy'])->name('layouts.destroy');

        Route::get('apar/{extinguisher}/perawatan/baru', [MaintenanceController::class, 'create'])->name('maintenances.create');
        Route::post('apar/{extinguisher}/perawatan', [MaintenanceController::class, 'store'])->name('maintenances.store');

        Route::resource('lokasi', LocationController::class)
            ->parameters(['lokasi' => 'location'])
            ->names('locations')
            ->except('show');
        Route::resource('jenis-apar', ExtinguisherTypeController::class)
            ->parameters(['jenis-apar' => 'type'])
            ->names('types')
            ->except('show');
        Route::resource('checklist', ChecklistItemController::class)
            ->parameters(['checklist' => 'item'])
            ->names('checklist')
            ->except('show');
        Route::resource('pengguna', UserController::class)
            ->parameters(['pengguna' => 'user'])
            ->names('users')
            ->except('show');
    });

    Route::get('profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profil/password', [ProfileController::class, 'password'])->name('profile.password');
});
