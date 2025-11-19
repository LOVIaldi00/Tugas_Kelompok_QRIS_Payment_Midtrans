<?php

// use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PaymentController;

Route::get('/pay', [PaymentController::class, 'view']);
Route::post('/create-qris', [PaymentController::class, 'createQris'])->name('create.qris');

Route::get('/', function () {
    return view('welcome');
});


// Route::get('/home', [HomeController::class, 'index']);

// Route::get('/home/product/{id}',action: [HomeController::class, 'product']);

// Route::get('/', function () {
//     return view('welcome');
// });

// // Route::get('/home', function () {
// //     return 'ini adalah halaman home';
// // });

// Route::get('/about', function () {
//     return view('about',[
//         'nama' => 'Ignasius Adi Saputra S',
//         'nim' => '23104410017',
//         'matakuliah' => 'Pemrograman Web Lanjut',
//         "framework" => "Laravel 12",
//         ''
//     ]);
// });

// Route::get('/blog', function () {
//     return view('blog.blog');
// });
