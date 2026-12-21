<?php

use App\Http\Controllers\AuthController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::get('/dashboard', fn() => view('dashboard'))->middleware(['auth', 'verified']);
Route::get('/register', fn() => view('auth.register'))->name('register')->middleware('guest');
Route::get('/email/verify', fn(Request $request) => $request->user()->hasVerifiedEmail() ? redirect()->intended('/dashbooard') : view('auth.verify-email'))->middleware('auth')->name('verification.notice');
Route::get('/auth/google/', [AuthController::class, 'redirectGoogle'])->middleware('guest')->name('google.login');
Route::get('/auth/google/callback', [AuthController::class, 'callbackGoogle'])->middleware('guest')->name('google.callback');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::post('/register', [AuthController::class, 'register'])->name('register.store')->middleware('guest');

Route::post('/email/verification-notification', function(Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Link verifikasi berhasil dikirim ulang!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::get('/email/verify/{id}/{hash}', function(EmailVerificationRequest $request){
    $request->fulfill();
    return redirect('/dashboard')->with('success', 'Email berhasil diverifikasi!');
})->middleware(['auth', 'signed'])->name('verification.verify');