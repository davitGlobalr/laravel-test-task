<?php

use App\Http\Controllers\Api\TicketStatisticsController;
use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;


Route::prefix('tickets')->group(function () {
    Route::post('/store', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/statistics', [TicketController::class, 'statistics'])->name('tickets.statistics');
});

