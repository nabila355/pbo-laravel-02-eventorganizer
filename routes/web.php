<?php

use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RundownController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    // Khusus admin: tambah, ubah, hapus.
    // Harus di atas supaya /events/create tidak dianggap sebagai /events/{event}
    Route::middleware('role:admin')->group(function () {
        Route::resource('clients', ClientController::class)->except(['index', 'show']);
        Route::resource('vendors', VendorController::class)->except(['index', 'show']);
        Route::resource('events', EventController::class)->except(['index', 'show']);
        Route::resource('events.rundowns', RundownController::class)->shallow()->only(['store', 'edit', 'update', 'destroy']);
        Route::resource('events.budgets', BudgetController::class)->shallow()->only(['store', 'destroy']);
        Route::resource('events.invoices', InvoiceController::class)->shallow()->only(['store', 'update']);
    });

    // Semua user yang login boleh melihat
    Route::resource('clients', ClientController::class)->only(['index']);
    Route::resource('vendors', VendorController::class)->only(['index']);
    Route::resource('events', EventController::class)->only(['index', 'show']);
    Route::get('invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
});

require __DIR__ . '/auth.php';
