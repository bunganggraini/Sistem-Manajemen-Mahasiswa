<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\indexController;
use App\Http\Controllers\aboutMeController;
use App\Http\Controllers\productController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\editController;
use App\Http\Controllers\addController;
use App\Http\Controllers\PAW140Controller;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;


// ─────────────────────────────
// HALAMAN UMUM
// ─────────────────────────────
Route::get('/', function () {
    return view('welcome');
});

Route::get('/index', [indexController::class, 'index']);
Route::get('/product', [productController::class, 'product']);
Route::get('/aboutMe', [aboutMeController::class, 'aboutMe']);


// ─────────────────────────────
// BUNGAS (Dashboard Praktikan)
// PAW140Controller
// ─────────────────────────────
Route::get('/dashboard', [PAW140Controller::class, 'adminHome']);

Route::get('/edit', [PAW140Controller::class, 'editPage']);
Route::post('/edit', [PAW140Controller::class, 'updateData']);

Route::get('/add', function () {
    return view('add');
});
Route::post('/add', [PAW140Controller::class, 'insertData']);

Route::get('/dashboard/delete/{id}', [PAW140Controller::class, 'deleteData']);

// ─────────────────────────────
// MAHASISWA CONTROLLER
// ─────────────────────────────
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

Route::get('/mahasiswa/add', [MahasiswaController::class, 'create']);
Route::post('/mahasiswa/add', [MahasiswaController::class, 'store']);

Route::get('/mahasiswa/edit/{id}', [MahasiswaController::class, 'edit']);
Route::post('/mahasiswa/edit/{id}', [MahasiswaController::class, 'update']);

Route::get('/mahasiswa/delete/{id}', [MahasiswaController::class, 'delete']);

// ─────────────────────────────
// MATAKULIAH CONTROLLER
// ─────────────────────────────
Route::get('/matakuliah', [MatakuliahController::class, 'index']);

Route::get('/matakuliah/add', [MatakuliahController::class, 'create']);
Route::post('/matakuliah/add', [MatakuliahController::class, 'store']);

Route::get('/matakuliah/edit/{id}', [MatakuliahController::class, 'edit']);
Route::post('/matakuliah/edit/{id}', [MatakuliahController::class, 'update']);

Route::get('/matakuliah/delete/{id}', [MatakuliahController::class, 'delete']);

