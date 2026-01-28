<?php

use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

/* Route::get('/', function () {
    return view('welcome');
}); */

Route::get('/', [AppointmentController::class, 'index']);
Route::get('/events', [AppointmentController::class, 'getEvents']);
Route::post('/events', [AppointmentController::class, 'store']);
Route::put('/events/{id}', [AppointmentController::class, 'update']);
Route::delete('/events/{id}', [AppointmentController::class, 'destroy']);

Route::get('/greeting', function () {
    return view('greeting');
});