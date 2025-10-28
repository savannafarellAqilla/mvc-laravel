<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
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
    return "Hello World";
});

Route::get('/user', function (){
    return "Hello user";
});

// routes/web.php
Route::get('/form-produk', function () {
 return view('form-produk');
});

// routes/web.php

Route::post('/kirim-produk', function (Request $request) {
 $nama = $request->input('nama');
 $harga = $request->input('harga');
 $kategori = $request->input('kategori');
 return "Produk bernama <b>$nama</b> dengan harga <b>Rp$harga</b>
termasuk kategori <b>$kategori</b> berhasil dikirim!";
});

// routes/web.php
Route::get('/produk/edit', function () {
 return view('edit-produk');
});

// routes/web.php
Route::put('/produk/update', function (Request $request) {
 $namaBaru = $request->input('nama');
 $hargaBaru = $request->input('harga');
 $kategoriBaru = $request->input('kategori');
 return "Data produk berhasil diperbarui menjadi:<br>
 <b>Nama:</b> $namaBaru <br>
 <b>Harga:</b> Rp$hargaBaru <br>
 <b>Kategori:</b> $kategoriBaru";
});

// routes/web.php

Route::get('/produk/edit-harga', function () {
 return view('edit-harga');
});

// routes/web.php
Route::patch('/produk/update-harga', function (Request $request) {
 $hargaBaru = $request->input('harga');
 return "Harga produk berhasil diperbarui menjadi <b>Rp$hargaBaru</b>
(tanpa mengubah data lain).";
});

Route::get('/profil/{savanna}', function ($savanna) {
 return "Halo, ini adalah profil milik: <b>$savanna</b>";
});

Route::get('/produk/{kategori}/{id}', function ($kategori, $id) {
 return "Kategori: <b>$kategori</b> <br> ID Produk: <b>$id</b>";
});

Route::get('/profil/{savanna}', function ($savanna) {
 return view('profil', ['savanna' => $savanna]);
});

//ini adalah tugass
// route tugas
Route::get('/', function () {
    return view('ticket');
});

// route untuk tiket wisata
Route::get('/ticket-beli/{tempat}/{harga}', function ($tempat, $harga) {
    return view('ticket-beli', [
        'tempat' => $tempat,
        'harga' => $harga
    ]);
});


