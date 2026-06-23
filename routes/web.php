<?php

// routes/web.php
use App\Http\Controllers\GameController;

Route::get('/', [GameController::class, 'index'])->name('game');
Route::post('/submit', [GameController::class, 'submit'])->name('submit');

Auth::routes();
