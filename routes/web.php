<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; // <<< Wajib di-import

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini dapat mendaftarkan rute web untuk aplikasi.
|
*/

// 1. DAFTARKAN SEMUA 7 ROUTE CRUD UNTUK PRODUCT
// Ini akan membuat route seperti:
// /product (GET: index)
// /product/create (GET: create)
// /product (POST: store)
// /product/{product} (GET: show)
// /product/{product}/edit (GET: edit)
// /product/{product} (PUT/PATCH: update)
// /product/{product} (DELETE: destroy)
Route::resource('product', ProductController::class);

// 2. SET ROUTE ROOT (/) KE HALAMAN DAFTAR PRODUK (INDEX)
Route::get('/', [ProductController::class, 'index']);

// Baris sebelumnya yang mereturn 'welcome' dihapus atau di-comment.