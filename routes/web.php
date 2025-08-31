<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;

Route::prefix('users')->group(function () {
    Route::get('/', [AppController::class, 'index'])->name('USERS.ALL');
    Route::post('/', [AppController::class, 'store'])->name('USERS.STORE');
    Route::get('{id}', [AppController::class, 'show'])->name('USERS.SINGLE');
    Route::put('{id}', [AppController::class, 'update'])->name('USERS.UPDATE');
    Route::delete('{id}', [AppController::class, 'delete'])->name('USERS.DELETE');
});

Route::get('/', [AppController::class, 'app'])->where('any', '.*')->name('lvs.user');
Route::get('/{any}', [AppController::class, 'app'])->where('any', '.*')->name('lvs.user.any');
