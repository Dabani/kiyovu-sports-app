<?php

use App\Http\Controllers\Admin\LookupTableController;
use App\Http\Controllers\Admin\PositionAssignmentController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Bundle 0: health check + auth
| Bundle 1 (this file): + M01 user CRUD, position assignment (§2.2 dynamic
| toggle), M39 lookup tables + translations, shared reporting engine
| endpoints (export/report) reused by every future module.
|--------------------------------------------------------------------------
*/

Route::get('/health', fn () => response()->json(['status' => 'ok']));

// Public — feeds i18next in the frontend, no auth required (just UI copy)
Route::get('/translations/{languageCode}', [TranslationController::class, 'publicByLanguage']);

Route::post('/auth/login', [LoginController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [LoginController::class, 'logout']);
    Route::get('/auth/me', [LoginController::class, 'me']);

    Route::prefix('admin')->group(function () {

        // --- M01: Identity & Access ---------------------------------------
        Route::get('users', [UserController::class, 'index'])->middleware('permission:M01.view');
        Route::post('users', [UserController::class, 'store'])->middleware('permission:M01.create');
        Route::get('users/export', [UserController::class, 'export'])->middleware('permission:M01.export');
        Route::get('users/report', [UserController::class, 'report'])->middleware('permission:M01.export');
        Route::get('users/{user}', [UserController::class, 'show'])->middleware('permission:M01.view');
        Route::put('users/{user}', [UserController::class, 'update'])->middleware('permission:M01.edit');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->middleware('permission:M01.delete');

        // Dynamic position/task assignment (§2.2) — the Super Admin's
        // role-simplification control surface.
        Route::get('users/{user}/positions', [PositionAssignmentController::class, 'index'])->middleware('permission:M01.edit');
        Route::post('users/{user}/positions', [PositionAssignmentController::class, 'store'])->middleware('permission:M01.edit');
        Route::delete('users/{user}/positions/{userPosition}', [PositionAssignmentController::class, 'destroy'])->middleware('permission:M01.edit');
        Route::post('users/{user}/positions/{userPosition}/renew', [PositionAssignmentController::class, 'renew'])->middleware('permission:M01.edit');

        // --- M39: System Settings ------------------------------------------
        // Reading a lookup table (for dropdowns) is available to any
        // authenticated user — nearly every module's forms need it.
        // Only creating/editing/deactivating lookup rows requires M39.
        Route::get('lookups/{table}', [LookupTableController::class, 'index']);
        Route::post('lookups/{table}', [LookupTableController::class, 'store'])->middleware('permission:M39.create');
        Route::put('lookups/{table}/{id}', [LookupTableController::class, 'update'])->middleware('permission:M39.edit');
        Route::delete('lookups/{table}/{id}', [LookupTableController::class, 'destroy'])->middleware('permission:M39.delete');

        Route::get('translations', [TranslationController::class, 'index'])->middleware('permission:M39.view');
        Route::post('translations', [TranslationController::class, 'store'])->middleware('permission:M39.create');
        Route::put('translations/{translation}', [TranslationController::class, 'update'])->middleware('permission:M39.edit');
        Route::delete('translations/{translation}', [TranslationController::class, 'destroy'])->middleware('permission:M39.delete');
    });
});
