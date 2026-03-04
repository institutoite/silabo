<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\PracticeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('practice.index')
        : view('welcome');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/practice', [PracticeController::class, 'index'])->name('practice.index');
    Route::post('/practice/attempt', [PracticeController::class, 'attempt'])->name('practice.attempt');
    Route::post('/practice/subscribe', [PracticeController::class, 'subscribe'])->name('practice.subscribe');
    Route::get('/practice/payments/{payment}', [PracticeController::class, 'showPayment'])->name('practice.payment.show');
    Route::post('/practice/payments/{payment}/proof', [PracticeController::class, 'submitPaymentProof'])->name('practice.payment.proof');
    Route::middleware('admin')->group(function (): void {
        Route::get('/content', [ContentController::class, 'index'])->name('content.index');
        Route::post('/content/syllables', [ContentController::class, 'storeSyllable'])->name('content.syllables.store');
        Route::put('/content/syllables/{syllable}', [ContentController::class, 'updateSyllable'])->name('content.syllables.update');
        Route::delete('/content/syllables/{syllable}', [ContentController::class, 'destroySyllable'])->name('content.syllables.destroy');
        Route::post('/content/words', [ContentController::class, 'storeWord'])->name('content.words.store');
        Route::put('/content/words/{word}', [ContentController::class, 'updateWord'])->name('content.words.update');
        Route::delete('/content/words/{word}', [ContentController::class, 'destroyWord'])->name('content.words.destroy');
        Route::post('/content/sentences', [ContentController::class, 'storeSentence'])->name('content.sentences.store');
        Route::put('/content/sentences/{sentence}', [ContentController::class, 'updateSentence'])->name('content.sentences.update');
        Route::delete('/content/sentences/{sentence}', [ContentController::class, 'destroySentence'])->name('content.sentences.destroy');
        Route::get('/admin/payments', [AdminPaymentController::class, 'index'])->name('admin.payments.index');
        Route::post('/admin/payments/{payment}/approve', [AdminPaymentController::class, 'approve'])->name('admin.payments.approve');
        Route::post('/admin/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('admin.payments.reject');
    });
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
