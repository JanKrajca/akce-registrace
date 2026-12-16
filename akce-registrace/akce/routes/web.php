<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\PublicEventController;
use Illuminate\Support\Facades\Route;

// Veřejná část
Route::get('/', [PublicEventController::class, 'index'])->name('public.index');
Route::get('/akce/{event}', [PublicEventController::class, 'show'])->name('public.show');
Route::post('/akce/{event}/registrace', [PublicEventController::class, 'register'])
    ->middleware('throttle:20,1')
    ->name('public.register');

// Správa akcí (CRUD)
Route::resource('events', EventController::class);
