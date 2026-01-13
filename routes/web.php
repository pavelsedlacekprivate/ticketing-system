<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard - přesměruje na seznam ticketů
    Route::get('/dashboard', \App\Livewire\TicketList::class)->name('dashboard');

    // Tickety
    Route::get('/tickets', \App\Livewire\TicketList::class)->name('tickets.index');
    Route::get('/tickets/{ticket}', \App\Livewire\TicketDetail::class)->name('tickets.show');

    // Poptávky
    Route::get('/inquiry/create', \App\Livewire\CreateInquiry::class)->name('inquiry.create');
});
