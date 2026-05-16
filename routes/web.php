<?php

use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Admin;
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

Route::get('/', [WelcomeController::class, 'index'])->name('home');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->name('login.post');
    Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('services', Admin\ServiceController::class);
        Route::resource('portfolio', Admin\PortfolioController::class);
        Route::resource('licenses', Admin\LicenseController::class);
        Route::resource('categories', Admin\CategoryController::class);
        Route::get('settings', [Admin\SettingController::class, 'index'])->name('settings');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    });
});
