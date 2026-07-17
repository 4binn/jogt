<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobOrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (dari Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Job Orders
    Route::prefix('job-orders')->name('job-orders.')->group(function () {
        Route::get('/',                       [JobOrderController::class, 'index'])->name('index');
        Route::get('/terbuka',               [JobOrderController::class, 'indexTerbuka'])->name('terbuka');
        Route::get('/diproses',              [JobOrderController::class, 'indexDiproses'])->name('diproses');
        Route::get('/pending',               [JobOrderController::class, 'indexPending'])->name('pending');
        Route::get('/selesai',               [JobOrderController::class, 'indexSelesai'])->name('selesai');
        Route::get('/bulk-download',         [JobOrderController::class, 'bulkDownload'])->name('bulk-download');
        Route::get('/ditolak',               [JobOrderController::class, 'indexDitolak'])->name('ditolak');
        Route::get('/my-tasks',              [JobOrderController::class, 'myTasks'])->name('my-tasks');
        Route::get('/my-tasks/diproses',     [JobOrderController::class, 'myTasksDiproses'])->name('my-tasks.diproses');
        Route::get('/my-tasks/pending',      [JobOrderController::class, 'myTasksPending'])->name('my-tasks.pending');
        Route::get('/my-tasks/riwayat',      [JobOrderController::class, 'myTasksRiwayat'])->name('my-tasks.riwayat');
        Route::get('/my-orders',             [JobOrderController::class, 'myOrders'])->name('my-orders');
        Route::get('/create',                 [JobOrderController::class, 'create'])->name('create');
        Route::post('/',                      [JobOrderController::class, 'store'])->name('store');
        Route::get('/priority-queue',         [JobOrderController::class, 'priorityQueue'])->name('priority-queue');
        Route::get('/{jobOrder}',             [JobOrderController::class, 'show'])->name('show');
        Route::get('/{jobOrder}/export-pdf',  [JobOrderController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/{jobOrder}/preview-pdf', [JobOrderController::class, 'previewPdf'])->name('preview-pdf');
        Route::post('/{jobOrder}/approve',    [JobOrderController::class, 'approve'])->name('approve');
        Route::post('/{jobOrder}/accept',     [JobOrderController::class, 'acceptJobOrder'])->name('accept');
        Route::post('/{jobOrder}/assign',     [JobOrderController::class, 'assignTeamLeader'])->name('assign');
        Route::patch('/{jobOrder}/status',    [JobOrderController::class, 'updateStatus'])->name('update-status');
    });
});

require __DIR__.'/auth.php';
