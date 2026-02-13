<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\SpeakerController;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {

    Route::get('events/{event}/pdf', [EventController::class, 'generatePdf'])->name('events.pdf');
    Route::get('events/{event}/export', [EventController::class, 'exportParticipants'])->name('events.export');
    Route::resource('events', EventController::class);

    Route::get('participants/export', [ParticipantController::class, 'export'])->name('participants.export');
    Route::resource('participants', ParticipantController::class)->except(['show']);

    Route::resource('speakers', SpeakerController::class)->except(['show']);
});
