<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediSwiftController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TowSwiftController;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::group(['middleware' => ['auth:web']], function() {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/cities/{state_id}', [HomeController::class, 'cities'])->name('cities');
    Route::get('/lcdas/{city_id}', [HomeController::class, 'lcdas'])->name('lcdas');

    Route::get('/towswift', [TowSwiftController::class, 'index'])->name('towswift');
    Route::get('/towswift-new', [TowSwiftController::class, 'new'])->name('towswift.new');
    Route::post('/towswift-new', [TowSwiftController::class, 'addNew'])->name('towswift.add');

    Route::get('/mediswift', [MediSwiftController::class, 'index'])->name('mediswift');
    Route::get('/mediswift-new', [MediSwiftController::class, 'new'])->name('mediswift.new');
    Route::post('/mediswift-new', [MediSwiftController::class, 'addNew'])->name('mediswift.add');

    Route::get('profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'password'])->name('profile.password');
    
    Route::group(['middleware' => ['check.superuser']], function() {
        Route::get('/towswift/{id}/delete', [TowSwiftController::class, 'delete'])->name('towswift.delete');
        Route::get('/towswift/{id}', [TowSwiftController::class, 'edit'])->name('towswift.get');
        Route::post('/towswift/{id}/update', [TowSwiftController::class, 'update'])->name('towswift.update');

        Route::get('/mediswift/{id}/delete', [MediSwiftController::class, 'delete'])->name('mediswift.delete');
        Route::get('/mediswift/{id}', [MediSwiftController::class, 'edit'])->name('mediswift.get');
        Route::post('/mediswift/{id}/update', [MediSwiftController::class, 'update'])->name('mediswift.update');

        Route::get('settings', [SettingsController::class, 'index'])->name('settings');
        Route::post('settings/new-admin', [SettingsController::class, 'newAdmin'])->name('profile.new');
        Route::get('settings/delete-admin/{id}', [SettingsController::class, 'deleteAdmin'])->name('profile.delete');
    });
});
