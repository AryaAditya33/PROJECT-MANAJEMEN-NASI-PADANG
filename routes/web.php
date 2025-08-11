<?php

use Illuminate\Support\Facades\Route;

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

use App\Http\Controllers\LoginController;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

use App\Http\Controllers\admin\Dashboard;

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [Dashboard::class, 'index'])->name('admin.dashboard');
});

use App\Http\Controllers\MenuController;

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::post('/menu/add-to-cart/{id}', [MenuController::class, 'addToCart'])->name('menu.addToCart');


use App\Http\Controllers\Admin\ProdukController;

// Grouping admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index'); // Menampilkan halaman produk
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store'); // Menyimpan data produk
});

use App\Http\Controllers\Admin\OrderController;

Route::post('/admin/orders', [OrderController::class, 'store'])->name('orders.store');

use App\Http\Controllers\TableController;

Route::post('/change-table-status/{table}', [TableController::class, 'changeStatus']);

// Route untuk mengubah status transaksi dan meja
Route::post('/orders/{order}/complete', [OrderController::class, 'completeOrder'])->name('orders.complete');
Route::post('/order/complete', [OrderController::class, 'completeOrder'])->name('order.complete');


use App\Http\Controllers\Admin\Statistic;

Route::prefix('admin')->group(function () {
    Route::get('/statistic', [Statistic::class, 'index'])->name('admin.statistic');
});

use App\Http\Controllers\Admin\DataPenjualanController;

Route::prefix('admin')->group(function () {
    Route::get('/data_penjualan', [DataPenjualanController::class, 'index'])->name('admin.data_penjualan.index');
});
