<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return redirect()->route('topics.index');
});

use App\Http\Controllers\TopicController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AuthController;

Route::get('/topics', [TopicController::class, 'index'])->name('topics.index');
Route::get('/topics/create', [TopicController::class, 'create'])->middleware('auth')->name('topics.create');
Route::post('/topics', [TopicController::class, 'store'])->middleware(['auth','blocked'])->name('topics.store');
Route::get('/topics/{topic}', [TopicController::class, 'show'])->name('topics.show');

Route::post('/posts', [PostController::class, 'store'])->middleware(['auth','blocked'])->name('posts.store');
Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->middleware('auth')->name('posts.edit');
Route::put('/posts/{post}', [PostController::class, 'update'])->middleware('auth')->name('posts.update');
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->middleware('auth')->name('posts.destroy');
Route::post('/posts/{post}/report', [PostController::class, 'report'])->name('posts.report');

// admin action: block user
Route::post('/users/{user}/block', [PostController::class, 'blockUser'])->middleware('auth')->name('users.block');
Route::post('/users/{user}/unblock', [PostController::class, 'unblockUser'])->middleware('auth')->name('users.unblock');
Route::get('/posts/{post}/thread', [PostController::class, 'thread'])->name('posts.thread');
Route::post('/posts/{post}/like', [PostController::class, 'like'])->middleware('auth')->name('posts.like');
Route::post('/posts/{post}/unlike', [PostController::class, 'unlike'])->middleware('auth')->name('posts.unlike');

Route::get('/search', [SearchController::class, 'index'])->name('search');

// Minimal auth routes (login/register) so /login and /register are available
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

