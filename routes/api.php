<?php

use Illuminate\Support\Facades\Route;



Route::prefix('ticket')->group(function () {
    Route::post('/store', [\App\Http\Controllers\Api\TicketController::class, 'store'])->name('ticket.store');
})->middleware('api');

