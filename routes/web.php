<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('pages.beranda');
});
Route::get('/about', function () {
    return view('pages.about', [
        'nama'=> 'Mohammad Rayyan Putera Hindam',
        'kelas'=> 'D4SM-48-05',
        'nim' => '707082400011',
    ]);
});
Route::view('/contact', 'pages.contact');

// Route Product
Route::get('/product', [ProductController::class, 'index'])
    ->name('product.index');

Route::get('/product/addProduct', [ProductController::class, 'addProduct'])
    ->name('product.add');
// Route Mahasiswa
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
//memasukan data dari form yang diisikan ke dalam database 
Route::post('/product', [ProductController::class, 'store']);
// menampilkan detail data produk berdasarkan id tertentu
Route::get('/product/{id}', [ProductController::class, 'show']);

// Modul 10.7
// menampilkan halaman form untuk merubah data
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
// menyimpan data yang sudah dirubah pada form edit data
Route::put('/product/{id}', [ProductController::class, 'update']);

// menghapus data berdasarkan id yang kita pilih
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// membuat routing menggunakan resource controller untuk kategori produk (dibuat pada B.3)
Route::resource('/category', CategoryController::class);



