<?php

use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\SubscriberController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ProjectController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('services', ServiceController::class);

Route::resource('projects', ProjectController::class);

Route::post('/upload-image', [App\Http\Controllers\Admin\ServiceController::class, 'uploadImage'])->name(
    'upload.image'
);
Route::resource('contacts', ContactController::class)->only(['index', 'show', 'destroy']);

Route::get('subscribers/export', [SubscriberController::class, 'export'])->name('subscribers.export');

Route::resource('subscribers', SubscriberController::class)->only(['index', 'destroy']);
