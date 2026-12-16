<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BugController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? to_route('dashboard') : to_route('login'));
Route::middleware('guest')->group(function (): void {
    Route::view('/login', 'auth.form', ['register' => false])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:30,1');
    Route::view('/register', 'auth.form', ['register' => true])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('projetos', ProjectController::class)->parameters(['projetos' => 'project'])->names('projects');
    Route::post('/projetos/{project}/participantes', [MemberController::class, 'store'])->name('members.store');
    Route::delete('/projetos/{project}/participantes/{user}', [MemberController::class, 'destroy'])->name('members.destroy');
    Route::resource('bugs', BugController::class);
    Route::post('/bugs/{bug}/comentarios', [CommentController::class, 'store'])->name('comments.store');
});
