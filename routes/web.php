<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\TicketController;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('login');

Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.get.login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('admin.post.authenticate');

Route::get('/widget', function () {
    return view('pages.widget', ['title' => 'Tickets']);
})->name('widget-elements');

Route::prefix('admin')->middleware([Authenticate::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');


    Route::get('/tickets', [TicketController::class, 'index'])->name('admin.tickets.index');
    Route::get('/tickets/{id}', [TicketController::class, 'show'])->name('admin.tickets.show');

    Route::patch('/tickets/{id}', [TicketController::class, 'update'])->name('admin.tickets.update');
    Route::get('/tickets/{id}/delete', [TicketController::class, 'destroy'])->name('admin.tickets.destroy')->middleware('role:admin');

    Route::get('/profile', [ProfileController::class, 'index'])->name('admin.profile.index');

    Route::get('/logout', [AuthController::class, 'logout'])->name('admin.auth.logout');
});
