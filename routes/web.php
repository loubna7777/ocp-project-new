<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\LaboratoireController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

/*
|--------------------------------------------------------------------------
| PRODUCTION
|--------------------------------------------------------------------------
*/
Route::get('/production', [ProductionController::class, 'create']);
Route::post('/production', [ProductionController::class, 'store']);

/*
|--------------------------------------------------------------------------
| LABO (FINAL FIX)
|--------------------------------------------------------------------------
*/
Route::prefix('labo')->name('labo.')->group(function () {

    //  list
    Route::get('/', [LaboratoireController::class, 'index'])->name('index');

    // هادي اللي كانت ناقصة (باش /labo/18 يخدم)
    Route::get('/{id}', [LaboratoireController::class, 'edit'])->name('edit');

    //  save
    Route::put('/{id}', [LaboratoireController::class, 'update'])->name('update');

    // show result
    Route::get('/{id}/show', [LaboratoireController::class, 'show'])->name('show');

});
Route::get('/', function () {
    return view('home');
});


Route::middleware(['auth'])->group(function () {

    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');

    Route::get('/admin/users/create', [AdminController::class, 'create'])->name('admin.users.create');

    Route::post('/admin/users/store', [AdminController::class, 'store'])->name('admin.users.store');

    Route::delete('/admin/users/{id}', [AdminController::class, 'destroy'])->name('admin.users.delete');

});

Route::get('/admin', [AdminController::class, 'index']);
Route::get('/admin/users', [AdminController::class, 'users']);
Route::get('/admin/users/create', [AdminController::class, 'create']);
Route::post('/admin/users/store', [AdminController::class, 'store']);
Route::delete('/admin/users/{id}', [AdminController::class, 'destroy']);
Route::get('/admin/users/create', [AdminController::class, 'create']);
Route::get('/admin/operation/{id}', [AdminController::class, 'show'])->name('admin.show');
use App\Http\Controllers\UserController;

Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
Route::get('/admin', [AdminController::class, 'index']);
Route::get('/admin/users', [AdminController::class, 'users']);

Route::post('/admin/users', [AdminController::class, 'store'])->name('users.store');

Route::delete('/admin/users/{id}', [AdminController::class, 'destroy'])
    ->name('admin.users.delete');

Route::get('/operation/{id}', [AdminController::class, 'show']);
Route::post('/production', [ProductionController::class, 'store']);
Route::get('/labo', [LaboratoireController::class, 'index'])
    ->middleware('auth')
    ->name('labo.index');
