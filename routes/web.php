<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MemoryController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

});

Route::get('/', function () {

    if (auth()->check()) {
        return redirect()->route('board.index');
    }

    return redirect()->route('login');

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::middleware('auth')->group(function () {

    Route::get('/board', [MemoryController::class, 'index'])
        ->name('board.index');

    Route::get('/memories/create', function () {
        return view('memories.create');
    })->name('board.create');

    Route::post('/memories', [MemoryController::class, 'store'])
        ->name('board.store');

    Route::get('/memories/{id}', [MemoryController::class, 'show'])
        ->name('board.show');

    Route::get('/memories/{id}/edit', [MemoryController::class, 'edit'])
        ->name('board.edit');

    Route::put('/memories/{id}', [MemoryController::class, 'update'])
        ->name('board.update');

    Route::delete('/memories/{id}', [MemoryController::class, 'destroy'])
        ->name('board.destroy');

    Route::resource('categories', CategoryController::class)
        ->except(['show', 'edit']);

});
