<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MallaImportController;
use App\Http\Controllers\CalendarController;

/*
|--------------------------------------------------------------------------
| Raíz
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('malla.view')
        : redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Rutas protegidas por autenticación
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Importación (el controller ya valida role === 'ADMIN')
    Route::get('/importar', [MallaImportController::class, 'form'])->name('import.form');
    Route::post('/importar', [MallaImportController::class, 'import'])->name('import.do');

    // Malla (vista)
    Route::get('/malla', [CalendarController::class, 'view'])->name('malla.view');

    // Endpoints para FullCalendar
    Route::middleware('throttle:60,1')->group(function () {
        Route::get('/api/asignaciones',     [CalendarController::class, 'events'])->name('malla.events');       // por sede (ADMIN)
        Route::get('/api/mis-asignaciones', [CalendarController::class, 'myEvents'])->name('malla.myEvents');   // del usuario
        Route::get('/api/asignaciones-mes', [CalendarController::class, 'monthAll'])->name('malla.monthAll');   // todas (no-ADMIN)
    });

    // Compatibilidad con layouts que referencian profile.edit
    Route::get('/profile', fn () => redirect()->route('malla.view'))->name('profile.edit');
});

/*
|--------------------------------------------------------------------------
| Dashboard => /malla
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', fn () => redirect()->route('malla.view'))->name('dashboard');

require __DIR__.'/auth.php';
