<?php

use App\Http\Web\Controller\NoteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Module Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [NoteController::class, 'index'])->name('home');

Route::get('/notes', [NoteController::class, 'index'])->name('note.index');
Route::get('/notes/create', [NoteController::class, 'create'])->name('note.create');
Route::post('/notes', [NoteController::class, 'store'])->name('note.store');
Route::get('/notes/{id}', [NoteController::class, 'show'])->name('note.detail');
Route::get('/notes/{id}/raw', [NoteController::class, 'raw'])->name('note.raw');
Route::get('/notes/{id}/edit', [NoteController::class, 'edit'])->name('note.edit');
Route::put('/notes/{id}', [NoteController::class, 'update'])->name('note.update');
Route::delete('/notes/{id}', [NoteController::class, 'destroy'])->name('note.delete');
