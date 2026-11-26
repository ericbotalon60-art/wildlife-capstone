<?php

use App\Http\Controllers\Admin\AnimalController as AdminAnimalController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeviceAssignmentController;
use App\Http\Controllers\Admin\DeviceEmulatorController;
use App\Http\Controllers\Admin\EnclosureController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RouteEditorController;
use App\Http\Controllers\Admin\SimulationController;
use App\Http\Controllers\Admin\TestAnomalyController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/visit');
Route::get('/visit', [VisitController::class, 'landing'])->name('visit.landing');
Route::get('/animals', [VisitController::class, 'directory'])->name('animals.index');
Route::get('/animals/{animal}', [VisitController::class, 'show'])->name('animals.show');
Route::get('/map/{animal?}', [VisitController::class, 'map'])->name('visit.map');
Route::middleware('guest')->group(function (): void {
    Route::get('/staff/login', [AdminAuthController::class, 'create'])->name('admin.login');
    Route::post('/staff/login', [AdminAuthController::class, 'store'])->name('admin.login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/admin', DashboardController::class)->name('admin.dashboard');
    Route::get('/admin/animals', [AdminAnimalController::class, 'index'])->name('admin.animals.index');
    Route::post('/admin/animals', [AdminAnimalController::class, 'store'])->name('admin.animals.store');
    Route::get('/admin/enclosures', [EnclosureController::class, 'index'])->name('admin.enclosures.index');
    Route::post('/admin/enclosures', [EnclosureController::class, 'store'])->name('admin.enclosures.store');
    Route::put('/admin/enclosures/{enclosure}/device', [DeviceAssignmentController::class, 'update'])->name('admin.enclosures.device.update');
    Route::post('/admin/simulations', [SimulationController::class, 'store'])->name('admin.simulations.store');
    Route::post('/admin/test-anomaly', [TestAnomalyController::class, 'store'])->name('admin.test-anomaly.store');
    Route::get('/admin/emulator', [DeviceEmulatorController::class, 'index'])->name('admin.emulator.index');
    Route::post('/admin/emulator', [DeviceEmulatorController::class, 'store'])->name('admin.emulator.store');
    Route::get('/admin/reports', [ReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/admin/routes', [RouteEditorController::class, 'index'])->name('admin.routes.index');
    Route::post('/admin/routes/nodes', [RouteEditorController::class, 'storeNode'])->name('admin.routes.nodes.store');
    Route::post('/admin/routes/segments', [RouteEditorController::class, 'storeSegment'])->name('admin.routes.segments.store');
    Route::put('/admin/routes/enclosures/{enclosure}', [RouteEditorController::class, 'attachEnclosure'])->name('admin.routes.enclosures.update');
    Route::post('/staff/logout', [AdminAuthController::class, 'destroy'])->name('admin.logout');
});
