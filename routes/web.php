<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {

    return view('welcome');

});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {

        if(auth()->user()->role == 'admin'){

            return redirect()
            ->route('users.index');

        }

        return view('perfil');

    })->name('dashboard');

});

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('users', UserController::class);

});

require __DIR__.'/auth.php';