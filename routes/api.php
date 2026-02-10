<?php

use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;


Route::prefix('tickets')->group(function () {
    Route::post('/store', [TicketController::class, 'store'])->middleware('throttle:tickets')
        ->name('tickets.store');
    Route::get('/statistics', [TicketController::class, 'statistics'])->middleware('throttle:60,1')
        ->name('tickets.statistics');
});

