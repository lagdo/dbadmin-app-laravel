<?php

use App\Http\Controllers\DbAdminController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

Route::get('/', fn() => view('dbadmin::dbadmin'))
    ->middleware(['auth', 'jaxon.dbadmin.config']);

Route::post('/jaxon', fn() => response()->json([]))
    ->middleware(['web', 'jaxon.dbadmin.config', 'jaxon.ajax'])
    ->name('dbadmin.jaxon');

Route::get('/export/{filename}', [DbAdminController::class, 'export'])
    ->middleware(['auth', 'jaxon.dbadmin.config'])
    ->name('dbadmin.export');

Route::get('/import/{filename}', [DbAdminController::class, 'import'])
    ->middleware(['auth', 'jaxon.dbadmin.config'])
    ->name('dbadmin.import');

Route::get('/audit', fn() => view('dbadmin::dbaudit'))
    ->middleware(['auth', 'jaxon.dbaudit.config'])
    ->name('dbaudit');

Route::post('/audit/jaxon', fn() => response()->json([]))
    ->middleware(['web', 'jaxon.dbaudit.config', 'jaxon.ajax'])
    ->name('dbaudit.jaxon');

// Logout
Route::get('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout.get');
