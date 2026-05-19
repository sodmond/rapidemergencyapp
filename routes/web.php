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
        Route::get('settings/states', [SettingsController::class, 'states'])->name('settings.states');
        Route::get('settings/states/new', [SettingsController::class, 'newState'])->name('settings.states.new');
        Route::post('settings/states/new', [SettingsController::class, 'storeState'])->name('settings.states.store');
        Route::get('settings/states/{id}', [SettingsController::class, 'editState'])->name('settings.states.edit');
        Route::post('settings/states/{id}/update', [SettingsController::class, 'updateState'])->name('settings.states.update');
        Route::get('settings/states/{id}/delete', [SettingsController::class, 'deleteState'])->name('settings.states.delete');
        Route::get('settings/cities', [SettingsController::class, 'cities'])->name('settings.cities');
        Route::get('settings/cities/new', [SettingsController::class, 'newCity'])->name('settings.cities.new');
        Route::post('settings/cities/new', [SettingsController::class, 'storeCity'])->name('settings.cities.store');
        Route::get('settings/cities/{id}', [SettingsController::class, 'editCity'])->name('settings.cities.edit');
        Route::post('settings/cities/{id}/update', [SettingsController::class, 'updateCity'])->name('settings.cities.update');
        Route::get('settings/cities/{id}/delete', [SettingsController::class, 'deleteCity'])->name('settings.cities.delete');
        Route::get('settings/lcdas', [SettingsController::class, 'lcdas'])->name('settings.lcdas');
        Route::get('settings/lcdas/new', [SettingsController::class, 'newLcda'])->name('settings.lcdas.new');
        Route::post('settings/lcdas/new', [SettingsController::class, 'storeLcda'])->name('settings.lcdas.store');
        Route::get('settings/lcdas/{id}', [SettingsController::class, 'editLcda'])->name('settings.lcdas.edit');
        Route::post('settings/lcdas/{id}/update', [SettingsController::class, 'updateLcda'])->name('settings.lcdas.update');
        Route::get('settings/lcdas/{id}/delete', [SettingsController::class, 'deleteLcda'])->name('settings.lcdas.delete');
        Route::post('settings/new-admin', [SettingsController::class, 'newAdmin'])->name('profile.new');
        Route::get('settings/delete-admin/{id}', [SettingsController::class, 'deleteAdmin'])->name('profile.delete');
    });
});
