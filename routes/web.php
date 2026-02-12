<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');

Route::get('/edukasi', [EdukasiController::class, 'index'])->name('edukasi');
Route::post('/edukasi', [EdukasiController::class, 'store']);

/*
|--------------------------------------------------------------------------
| LOGIN ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/login-admin', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/login-admin', function (Request $request) {
    if ($request->username === 'admin' && $request->password === '12345') {
        Session::put('admin_login', true);
        return redirect()->route('admin.dashboard');
    }
    return back()->with('error', 'Login gagal!');
})->name('admin.login.post');

Route::get('/logout-admin', function () {
    Session::forget('admin_login');
    return redirect()->route('home');
})->name('admin.logout');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (PROTECTED)
|--------------------------------------------------------------------------
*/
Route::middleware(['admin.login'])->prefix('admin')->group(function () {

    // Dashboard Admin
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Produk CRUD
    Route::get('/produk/create', [ProductController::class, 'create'])->name('produk.create');
    Route::post('/produk/store', [ProductController::class, 'store'])->name('produk.store');

    Route::get('/produk/edit/{id}', [ProductController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/update/{id}', [ProductController::class, 'update'])->name('produk.update');
    Route::delete('/produk/delete/{id}', [ProductController::class, 'destroy'])->name('produk.destroy');
});
