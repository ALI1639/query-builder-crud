<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;

// Route::get('/addd', function () {
//     return view('adduser');
// });

Route::controller(UserController::class)->group(function () {
    Route::get('/', 'showUsers')->name('home');

    Route::get('/user/{id}', 'singleUser')->name('view.user');

    Route::post('/add', 'addUser')->name('addUser');

    Route::post('/update/{id}', 'updateUser')->name('update.user');

    Route::get('/updatePage/{id}', 'updatePage')->name('update.page');

    Route::get('/delete/{id}', 'deleteUser')->name('delete.user');

    Route::view('newuser', 'adduser');
});
