<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function (Request $request) {
        $user = $request->user();

        return redirect()->route($user->dashboardRoute());
    })->name('dashboard');
});

Route::middleware(['auth', 'role:petani'])
    ->prefix('petani')
    ->name('petani.')
    ->group(function (): void {
        Route::get('/dashboard', fn () => view('dashboards.placeholder', [
            'roleLabel' => 'Petani',
        ]))->name('dashboard');
    });

Route::middleware(['auth', 'role:penyuluh'])
    ->prefix('penyuluh')
    ->name('penyuluh.')
    ->group(function (): void {
        Route::get('/dashboard', fn () => view('dashboards.placeholder', [
            'roleLabel' => 'Penyuluh Pertanian',
        ]))->name('dashboard');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', fn () => view('dashboards.placeholder', [
            'roleLabel' => 'Administrator',
        ]))->name('dashboard');
    });
