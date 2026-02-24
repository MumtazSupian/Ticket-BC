<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\SecurityLabController;

Route::get('/', [TicketController::class, 'index']);

Route::get('/api/status', function () {
    return response()->json([
        'status' => 'Elite System Online',
        'message' => 'Server concert ticketing berjalan lancar',
        'time' => now()->toDateTimeString(),
    ]);
});

Route::resource('tickets', TicketController::class);

// Task: Security Lab Group dengan Middleware CSP
// Lokasi File: routes/web.php
Route::middleware(['security.headers'])->group(function () {
    
    // Route spesifik sesuai instruksi User
    Route::get('/security-testing/vulnerable/search', [SecurityLabController::class, 'vulnerableSearch']);

});