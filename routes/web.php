<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PosteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StaticController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('layout');
// });

// Route::get('/about', function () {
//     return view('about');
// });


Route::group(['middleware' => 'guest'], function() {
    Route::get('/register', [UserController::class, 'register'])->name('login.register');
    Route::post('/register', [UserController::class, 'registerPost'])->name('login.register');
    Route::get('/', [UserController::class, 'login'])->name('login.login');
    Route::post('/login', [UserController::class, 'loginPost'])->name('login.login.post');
});

Route::group(['middleware' => 'auth'], function() {
    Route::get('/home', [StaticController::class, 'home']);
    Route::delete('/logout', [UserController::class, 'logout'])->name('logout');
});




// Route::get('/register', function () {
//     return view('register');
// })->name('register');




Route::get('/about', [PosteController::class, 'about'])->name('home.about');

Route::resource('posts', PosteController::class);

Route::get('/index', [PosteController::class, 'index'])->name('home.index');
Route::get('/create', [PosteController::class, 'create'])->name('create.posts');