<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::post('register', [RegisterController::class, 'store'])->name('register.store');
Route::get('/page/{accessLink}', [PageController::class, 'show'])->name('page.show');
Route::post('/page/generate', [PageController::class, 'generate'])->name('lucky.generate');
Route::post('/page/{accessLink}/play', [PageController::class, 'play'])->name('lucky.play');
Route::get('/page/{accessLink}/history', [PageController::class, 'history'])->name('lucky.history');
Route::post('/page/{accessLink}/deactivate',[PageController::class, 'deactivate'])->name('lucky.deactivate');
Route::post('/page/{accessLink}/regenerate',[PageController::class, 'regenerate'])->name('lucky.regenerate');
Route::post('register', [RegisterController::class, 'store'])->name('register.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
