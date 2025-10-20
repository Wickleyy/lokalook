<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; // <-- Pastikan ini ada
use App\Http\Controllers\ProductController; // <-- Tambahkan ini

// Route untuk Homepage (Sudah ada dari sebelumnya)
Route::get('/', [HomeController::class, 'index'])->name('home');

// === TAMBAHKAN ROUTE DI BAWAH INI ===

// Route untuk halaman Semua Produk
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Route untuk halaman Detail Produk (menggunakan slug)
// Kita siapkan walau view-nya belum ada
Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// Route untuk halaman Keranjang
// Untuk saat ini, kita tampilkan view-nya langsung
// Nanti ini bisa di-handle oleh CartController
Route::get('/cart', function () {
    return view('cart.index', [
        'cartItems' => [] // Kirim array kosong dulu, karena fungsionalitas cart belum ada
    ]);
})->name('cart.index');
