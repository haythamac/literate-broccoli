<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/upload', function () {
    return view('upload');
})->middleware(['auth', 'verified'])->name('upload');

Route::get('/files', [DocumentController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('files');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/send-file', 
    [DocumentController::class, 'send'])
    ->middleware(['auth', 'verified'])
    ->name('send.file');

Route::post('/upload-file', 
    [DocumentController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('upload.file');

require __DIR__.'/auth.php';
