<?php

use App\Http\Controllers\StaffController;
use App\Http\Controllers\TicketController;
use App\Http\Middleware\IsStaffValid;
use Illuminate\Support\Facades\Route;

Route::get('/', [TicketController::class, 'index'])->name('tickets.index');
Route::post('/ticket', [TicketController::class, 'store'])->name('tickets.save');

Route::get('/ticket/create', [TicketController::class, 'create'])->name('ticket.form');

Route::get('/tickets/refresh', [TicketController::class, 'refresh'])
    ->name('tickets.refresh');





// Staff Routes
Route::get('/staff/login', function () {
    return view('staff.login');
});
Route::post('/staff/login', [StaffController::class, 'login'])->name('staff.signin');

Route::middleware([IsStaffValid::class])->group(function () {
    Route::get('/staff/dashboard', [StaffController::class, 'index'])->name('staff.index');

    Route::get('/staff/logout', [StaffController::class, 'logout'])->name('staff.logout');

    Route::get('/ticket/search', [StaffController::class, 'search'])->name('tickets.search');

    Route::put('/staff/update/{id}', [StaffController::class, 'update'])->name('staff.update');

    Route::get('/staff/tickets/refresh', [StaffController::class, 'refresh'])
        ->name('staff.tickets.refresh');
});
