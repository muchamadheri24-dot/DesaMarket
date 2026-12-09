<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\InformasiWebsiteController;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicController::class, 'index'])
    ->name('public.home');

Route::get('/katalog', [PublicController::class, 'katalog'])
    ->name('public.katalog');

Route::get('/produk/{id}', [PublicController::class, 'detail'])
    ->name('public.produk.detail');

Route::get('/umkm', [PublicController::class, 'umkm'])
    ->name('public.umkm.index');

Route::get('/tentang', [PublicController::class, 'tentang'])
    ->name('public.tentang');

Route::get('/kontak', [PublicController::class, 'kontak'])
    ->name('public.kontak');


/*
|--------------------------------------------------------------------------
| LOGIN ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('login.process');


/*
|--------------------------------------------------------------------------
| HALAMAN ADMIN (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware(['admin.auth'])->group(function () {

    /*
    | LOGOUT
    */

    Route::post('/admin/logout', [AuthController::class, 'logout'])
        ->name('admin.logout');


    /*
    | DASHBOARD
    */

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');


    /*
    | KELOLA KATEGORI
    */

    Route::get('/admin/kategori', [CategoryController::class, 'index'])
        ->name('admin.kategori.index');

    Route::get('/admin/kategori/create', [CategoryController::class, 'create'])
        ->name('admin.kategori.create');

    Route::post('/admin/kategori', [CategoryController::class, 'store'])
        ->name('admin.kategori.store');

    Route::get('/admin/kategori/{id}/edit', [CategoryController::class, 'edit'])
        ->name('admin.kategori.edit');

    Route::put('/admin/kategori/{id}', [CategoryController::class, 'update'])
        ->name('admin.kategori.update');

    Route::delete('/admin/kategori/{id}', [CategoryController::class, 'destroy'])
        ->name('admin.kategori.destroy');


    /*
    | KELOLA UMKM
    */

    Route::get('/admin/umkm', [UmkmController::class, 'index'])
        ->name('admin.umkm.index');

    Route::get('/admin/umkm/create', [UmkmController::class, 'create'])
        ->name('admin.umkm.create');

    Route::post('/admin/umkm', [UmkmController::class, 'store'])
        ->name('admin.umkm.store');

    Route::get('/admin/umkm/{id}/edit', [UmkmController::class, 'edit'])
        ->name('admin.umkm.edit');

    Route::put('/admin/umkm/{id}', [UmkmController::class, 'update'])
        ->name('admin.umkm.update');

    Route::delete('/admin/umkm/{id}', [UmkmController::class, 'destroy'])
        ->name('admin.umkm.destroy');


    /*
    | KELOLA PRODUK
    */

    Route::get('/admin/produk', [ProductController::class, 'index'])
        ->name('admin.produk.index');

    Route::get('/admin/produk/create', [ProductController::class, 'create'])
        ->name('admin.produk.create');

    Route::post('/admin/produk', [ProductController::class, 'store'])
        ->name('admin.produk.store');

    Route::get('/admin/produk/{id}/edit', [ProductController::class, 'edit'])
        ->name('admin.produk.edit');

    Route::put('/admin/produk/{id}', [ProductController::class, 'update'])
        ->name('admin.produk.update');

    Route::delete('/admin/produk/{id}', [ProductController::class, 'destroy'])
        ->name('admin.produk.destroy');


    /*
    | INFORMASI WEBSITE
    */

    Route::get('/admin/informasi', [InformasiWebsiteController::class, 'index'])
        ->name('admin.informasi.index');

    Route::put('/admin/informasi', [InformasiWebsiteController::class, 'update'])
        ->name('admin.informasi.update');

});
