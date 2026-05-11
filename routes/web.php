<?php

use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::get('/user/{id}', function ($id) {
    return view('edit', ['userId' => $id]);
});

Route::get('/user/{userId}/notes', [NoteController::class, 'index']);
Route::post('/user/{userId}/notes', [NoteController::class, 'store']);
Route::put('/user/{userId}/notes/{note}', [NoteController::class, 'update']);
Route::delete('/user/{userId}/notes/{note}', [NoteController::class, 'destroy']);
