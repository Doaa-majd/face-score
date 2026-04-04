<?php

use App\Http\Controllers\FaceScoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FaceScoreController::class, 'index'])->name('facescore.index');
Route::post('/analyze', [FaceScoreController::class, 'analyze'])->name('facescore.analyze');
Route::get('/preview/{file}', [FaceScoreController::class, 'preview'])->name('facescore.preview');
