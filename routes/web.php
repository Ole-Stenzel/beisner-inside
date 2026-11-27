<?php

use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\RightsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LayoutController;
use App\Http\Controllers\ModuleController;
use Illuminate\Support\Facades\Route;

/*
| Alle Adressen von BeisnerINSIDE.
| "auth" = nur angemeldet, "can:admin" = nur Administration,
| "can:use-module" = nur wenn die eigene Rolle das Werkzeug freigegeben hat.
*/

// Anmeldung
Route::middleware('guest')->group(function () {
    Route::get('/anmelden', [LoginController::class, 'show'])->name('login');
    Route::post('/anmelden/test', [LoginController::class, 'testLogin'])->name('login.test');
    // Folgt: /anmelden/microsoft und /anmelden/microsoft/callback (siehe docs/microsoft-login.md)
});

Route::middleware('auth')->group(function () {
    Route::post('/abmelden', [LoginController::class, 'logout'])->name('logout');

    Route::get('/', DashboardController::class)->name('start');
    Route::view('/mitteilungen', 'pages.news')->name('news');
    Route::view('/hilfe', 'pages.help')->name('help');

    Route::get('/werkzeuge/{module:key}', [ModuleController::class, 'show'])
        ->name('modules.show')
        ->can('use-module', 'module');

    Route::post('/favoriten/{module:key}', [LayoutController::class, 'toggleFavorite'])->name('favorites.toggle');
    Route::post('/dashboard/anpassen', [LayoutController::class, 'update'])->name('layout.update');
    Route::post('/dashboard/zuruecksetzen', [LayoutController::class, 'reset'])->name('layout.reset');

    // Verwaltung – nur Administration
    Route::middleware('can:admin')->prefix('verwaltung')->name('admin.')->group(function () {
        Route::get('/rechte', [RightsController::class, 'index'])->name('rights');
        Route::put('/rechte/matrix', [RightsController::class, 'updateMatrix'])->name('rights.matrix');
        Route::put('/rechte/hauptrubriken', [RightsController::class, 'updatePrimary'])->name('rights.primary');

        Route::post('/werkzeuge', [RightsController::class, 'storeModule'])->name('modules.store');
        Route::put('/werkzeuge/{module}', [RightsController::class, 'updateModule'])->name('modules.update');
        Route::delete('/werkzeuge/{module}', [RightsController::class, 'destroyModule'])->name('modules.destroy');

        Route::post('/benutzer', [RightsController::class, 'storeUser'])->name('users.store');
        Route::put('/benutzer/{user}', [RightsController::class, 'updateUser'])->name('users.update');
        Route::delete('/benutzer/{user}', [RightsController::class, 'destroyUser'])->name('users.destroy');

        Route::get('/protokoll', [AuditController::class, 'index'])->name('audit');
    });
});
