<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

// 1. Ini agar saat buka halaman awal, langsung pindah ke daftar barang
Route::get('/', function () {
    return redirect('/items');
});

// 2. Ini mendaftarkan semua jalur (Tambah, Edit, Hapus) untuk barang
Route::resource('items', ItemController::class);