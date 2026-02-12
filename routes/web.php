<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/', function () {
    return redirect()->route('tickets.index');
});

Route::get('/api/status', function () {
    return response()->json([
        'status' => 'Elite System Online',
        'message' => 'Server concert ticketing berjalan lancar',
        'time' => now()->toDateTimeString(),
    ]);
});

Route::resource('tickets', TicketController::class);