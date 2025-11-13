<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeedbackController;

Route::get('/', [FeedbackController::class, 'home'])->name('home');
Route::get('/about', [FeedbackController::class, 'about'])->name('about');
Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback.create');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
Route::get('/admin', [FeedbackController::class, 'index'])->name('feedback.index');
Route::get('/admin/{id}/edit', [FeedbackController::class, 'edit'])->name('feedback.edit');
Route::post('/admin/{id}/update', [FeedbackController::class, 'update'])->name('feedback.update');
Route::get('/admin/{id}/delete', [FeedbackController::class, 'destroy'])->name('feedback.destroy');


