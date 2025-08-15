<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SettingController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/profile', [HomeController::class, 'profile'])->name('profile')->middleware('auth');


Route::middleware(['auth'])->prefix('settings')->group(function () {
    // Roles
    Route::get('/roles', [SettingController::class, 'roles'])->name('settings.roles');
    Route::get('/roles/create', [SettingController::class, 'createRole'])->name('settings.roles.create');
    Route::post('/roles', [SettingController::class, 'storeRole'])->name('settings.roles.store');
    Route::get('/roles/{role}/edit', [SettingController::class, 'editRole'])->name('settings.roles.edit');
    Route::put('/roles/{role}', [SettingController::class, 'updateRole'])->name('settings.roles.update');
    Route::delete('/roles/{role}', [SettingController::class, 'deleteRole'])->name('settings.roles.delete');

    // Menus
    Route::get('/menus', [SettingController::class, 'menus'])->name('settings.menus');
    Route::get('/menus/create', [SettingController::class, 'createMenu'])->name('settings.menus.create');
    Route::post('/menus', [SettingController::class, 'storeMenu'])->name('settings.menus.store');
    Route::get('/menus/{menu}/edit', [SettingController::class, 'editMenu'])->name('settings.menus.edit');
    Route::put('/menus/{menu}', [SettingController::class, 'updateMenu'])->name('settings.menus.update');
    Route::delete('/menus/{menu}', [SettingController::class, 'deleteMenu'])->name('settings.menus.delete');

    // Menu Roles
    Route::get('/menu-roles', [SettingController::class, 'menuRoles'])->name('settings.menu_roles');
    Route::get('/menu-roles/create', [SettingController::class, 'createMenuRole'])->name('settings.menu_roles.create');
    Route::post('/menu-roles', [SettingController::class, 'storeMenuRole'])->name('settings.menu_roles.store');
    Route::delete('/menu-roles/{menuRole}', [SettingController::class, 'deleteMenuRole'])->name('settings.menu_roles.delete');

    
    // Users
    Route::get('/users', [SettingController::class, 'users'])->name('settings.users');
    Route::get('/users/create', [SettingController::class, 'createUser'])->name('settings.users.create');
    Route::post('/users', [SettingController::class, 'storeUser'])->name('settings.users.store');
    Route::get('/users/{user}/edit', [SettingController::class, 'editUser'])->name('settings.users.edit');
    Route::put('/users/{user}', [SettingController::class, 'updateUser'])->name('settings.users.update');
    Route::delete('/users/{user}', [SettingController::class, 'deleteUser'])->name('settings.users.delete');

    // menu role
    Route::get('menu-roles', [SettingController::class, 'menuRolesIndex'])->name('settings.menu_roles.index');
    Route::get('menu-roles/{role}', [SettingController::class, 'menuRolesEdit'])->name('settings.menu_roles.edit');
    Route::post('menu-roles/{role}', [SettingController::class, 'menuRolesUpdate'])->name('settings.menu_roles.update');
});


