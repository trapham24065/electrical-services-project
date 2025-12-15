<?php

use App\Http\Controllers\Client\ContactController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\ProjectController;
use App\Http\Controllers\Client\ServiceController;
use App\Http\Controllers\Client\SubscriberController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// Trang chủ
Route::get('/', [HomeController::class, 'index'])->name('home');

// Trang giới thiệu
Route::get('/about', function () {
    return view('client.about');
})->name('about');

// Dịch vụ (Khách xem)
Route::get('/services', [ServiceController::class, 'index'])->name('client.services.index');
Route::get('/services/{id}', [ServiceController::class, 'show'])->name('client.services.show');
// Dự án (Khách xem)
Route::get('/projects', [ProjectController::class, 'index'])->name('client.projects.index');
Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('client.projects.show');
// Liên hệ
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('client.contact.store');
// Route đăng ký nhận tin
Route::post('/subscribe', [SubscriberController::class, 'store'])->name('client.subscribe');
require __DIR__.'/auth.php';
