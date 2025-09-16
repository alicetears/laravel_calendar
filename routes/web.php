<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalendarController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [CalendarController::class, 'index'])->name('calendar.index');

// API routes for calendar events
Route::prefix('calendar')->group(function () {
    Route::get('/events', [CalendarController::class, 'getEvents'])->name('calendar.events');
    Route::get('/events/{id}', [CalendarController::class, 'getEvent'])->name('calendar.event');
    Route::post('/events', [CalendarController::class, 'store'])->name('calendar.store');
    Route::put('/events/{id}', [CalendarController::class, 'update'])->name('calendar.update');
    Route::delete('/events/{id}', [CalendarController::class, 'destroy'])->name('calendar.destroy');
});
