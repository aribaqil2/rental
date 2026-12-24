<?php

use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Halaman publik katalog rental, autentikasi laravel/ui, dan area admin
| yang hanya dapat diakses user login dengan is_admin = true.
|
*/

Route::get('/', [HomeController::class, 'index'])->name('homepage');
Route::get('/detail/{car:slug}', [HomeController::class, 'detail'])->name('detail');
Route::get('contact', [HomeController::class, 'contact'])->name('contact');
Route::post('contact', [HomeController::class, 'contactStore'])->name('contact.store');
Route::get('about', [HomeController::class, 'about'])->name('about');
Route::get('blog', [HomeController::class, 'blog'])->name('blog');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])
            ->name('dashboard.index');

        Route::put('cars/{car}/update-image', [CarController::class, 'updateImage'])
            ->name('cars.updateImage');
        Route::resource('cars', CarController::class);

        Route::get('messages', [MessageController::class, 'index'])
            ->name('messages.index');
        Route::delete('messages/{message}', [MessageController::class, 'destroy'])
            ->name('messages.destroy');
    });
