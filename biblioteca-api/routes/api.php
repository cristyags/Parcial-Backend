<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\LoanController;


Route::get('/test', function () {
    return response()->json([
        'message' => 'API funcionando correctamente'
    ]);
});



Route::get('/books', [BookController::class, 'index']);

Route::get('/books/{book}', [BookController::class, 'show']);


Route::post('/loans', [LoanController::class, 'store']);

Route::get('/loans', [LoanController::class, 'index']);

Route::get('/loans/{loan}', [LoanController::class, 'show']);

Route::post('/returns/{loan}', [LoanController::class, 'return']);

