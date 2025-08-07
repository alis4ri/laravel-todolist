<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

// Anasayfa için GET isteği (görevleri listelemek için)
Route::get('/', [TodoController::class, 'index'])->name('todos.index');

// Yeni görev eklemek için POST isteği
Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');

// Görev silmek için GET isteği
Route::get('/todos/{id}/delete', [TodoController::class, 'destroy'])->name('todos.destroy');
