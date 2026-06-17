<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\KMeansController;
use App\Http\Controllers\LoginController;

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/login', [LoginController::class, 'authenticate']);

Route::post('/logout', [LoginController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| Route yang wajib login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/', function () {

    $jumlahSantri = \App\Models\Santri::count();

    return view('upload', compact('jumlahSantri'));
    });

    Route::get('/upload', function () {

    $jumlahSantri = \App\Models\Santri::count();

    return view('upload', compact('jumlahSantri'));
    });
    Route::get('/kmeans', function () {

    $jumlahSantri = \App\Models\Santri::count();

    return view('kmeans', compact('jumlahSantri'));

    });

    Route::get('/santri', [SantriController::class, 'index']);

    Route::get('/santri/cluster', [SantriController::class, 'cluster']);

    Route::post('/santri/import', [SantriController::class, 'import']);

    Route::get('/hasil-clustering', [SantriController::class, 'hasil']);

    Route::post('/santri/hapus', [SantriController::class, 'hapusDataset']);
    
    Route::get('/download-cluster', [SantriController::class, 'downloadCluster']);
    
});
