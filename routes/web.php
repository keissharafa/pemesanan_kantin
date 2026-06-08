<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;


Route::get('/', [OrderController::class, 'index']);
Route::post('/add-to-cart', [OrderController::class, 'addToCart']);
Route::post('/cart/increase', [OrderController::class, 'increase']);
Route::post('/cart/decrease', [OrderController::class, 'decrease']);
Route::post('/checkout', [OrderController::class, 'checkout']);
Route::post('/update-status', [OrderController::class, 'updateStatus']);

Route::get('/vendor/login', [OrderController::class, 'loginForm']);
Route::post('/vendor/login', [OrderController::class, 'login']);
Route::get('/vendor/logout', [OrderController::class, 'logout']);
Route::get('/vendor/menu', [OrderController::class, 'formMenu']);
Route::post('/vendor/menu', [OrderController::class, 'storeMenu']);
Route::get('/vendor/pesanan', [OrderController::class, 'pesananLunas']);
Route::get('/vendor/scan', [OrderController::class, 'scanPesanan']);
Route::post('/vendor/scan-result', [OrderController::class, 'scanResult']);
Route::get('/bayar-sukses/{id}', [OrderController::class, 'bayarSukses']);

Route::get('/customer/data', [CustomerController::class, 'dataCustomer']);

Route::get('/customer/tambah1', [CustomerController::class, 'formCustomer1']);
Route::post('/customer/tambah1', [CustomerController::class, 'storeCustomer1']);

Route::get('/customer/tambah2', [CustomerController::class, 'formCustomer2']);
Route::post('/customer/tambah2', [CustomerController::class, 'storeCustomer2']);

Route::get('/api/provinsi', [CustomerController::class, 'getProvinsi']);
Route::get('/api/kota/{provinceId}', [CustomerController::class, 'getKota']);
Route::get('/api/kecamatan/{regencyId}', [CustomerController::class, 'getKecamatan']);
Route::get('/api/kelurahan/{districtId}', [CustomerController::class, 'getKelurahan']);
