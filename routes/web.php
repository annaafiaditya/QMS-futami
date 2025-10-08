<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\SopController;
use App\Http\Controllers\SopItemController;
use App\Http\Controllers\VisitLinkController;
use App\Http\Controllers\NoteController;
use App\Http\Middleware\AdminMiddleware;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Public browsable routes
Route::get('/productions', [ProductionController::class, 'index'])->name('productions.index');

// Admin-only group
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::resource('productions', ProductionController::class)->except(['index','show']);
    Route::resource('productions.departments', DepartmentController::class)->shallow()->except(['index']);
    Route::resource('departments.sops', SopController::class)->shallow()->except(['index']);
    Route::resource('sops.items', SopItemController::class)->shallow()->parameters(['items' => 'sop_item'])->except(['index']);

    Route::post('sop-items/{sop_item}/visit-links', [VisitLinkController::class, 'store'])->name('sop_items.visit_links.store');
    Route::get('visit-links/{visit_link}/visit', [VisitLinkController::class, 'visit'])->name('visit_links.visit');
    Route::delete('visit-links/{visit_link}', [VisitLinkController::class, 'destroy'])->name('visit_links.destroy');

    Route::post('sop-items/{sop_item}/notes', [NoteController::class, 'store'])->name('sop_items.notes.store');
    Route::delete('notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');
});

// Public parameter routes should be registered after admin group to avoid
// accidentally matching strings like "create" as {production} in the
// '/productions/{production}' pattern which would return 404.
Route::get('/productions/{production}', [ProductionController::class, 'show'])->name('productions.show');
Route::get('/departments/{department}', [DepartmentController::class, 'show'])->name('departments.show');
Route::get('/sops/{sop}', [SopController::class, 'show'])->name('sops.show');
Route::get('/sop-items/{sop_item}', [SopItemController::class, 'show'])->name('sop_items.show');
