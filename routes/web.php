<?php

use App\Http\Controllers\MailProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MailProfileController::class, 'index'])->name('home');

Route::get('/{server}', [MailProfileController::class, 'create'])
    ->where('server', '[A-Za-z0-9_-]+')
    ->name('profiles.create');

Route::post('/{server}', [MailProfileController::class, 'store'])
    ->where('server', '[A-Za-z0-9_-]+')
    ->name('profiles.store');
