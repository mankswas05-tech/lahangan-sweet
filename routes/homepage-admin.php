<?php

use App\Http\Controllers\Admin\HomepageSectionController;
use Illuminate\Support\Facades\Route;

// Include this file from routes/web.php, or copy these routes into its admin group.
Route::middleware(['web', 'auth', 'can:manage-homepage'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/homepage', [HomepageSectionController::class, 'index'])->name('homepage.index');
        Route::put('/homepage/{section}', [HomepageSectionController::class, 'update'])->name('homepage.update');
        Route::post('/homepage/{section}/toggle', [HomepageSectionController::class, 'toggle'])->name('homepage.toggle');
    });
