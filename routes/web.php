<?php

use Illuminate\Support\Facades\Route;;
use App\Http\Controllers\AuthController as Auth;
use App\Http\Controllers\DashboardController as Dashboard;
use Illuminate\Http\Request;


// Route::get('/', function () {
//     return view('welcome', ['person' => request('person', "Guest")]);
// });
// Route::get('/', function () {
//     return view('welcome', [
//         'person' => request('person', "Guest"),
//         'tasks' => ['Go to the store', 'Finish my screencast', 'Clean the house']
//     ]);
// });

Route::get('login', [Auth::class, 'LoginFrom'])->name('login');
Route::post('login', [Auth::class, 'Login'])->name('checkLogin');

Route::get('register', [Auth::class, 'RegisterFrom'])->name('register');
Route::post('register', [Auth::class, 'Register'])->name('checkRegister');
Route::get('dashboard', [Dashboard::class, 'index'])->name('dashboard');