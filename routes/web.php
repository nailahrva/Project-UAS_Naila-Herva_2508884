<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Models\Product;

Route::get('/dashboard',[UserController::class,'index'])
->middleware(['auth', 'verified'])
->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/checkout', [UserController::class, 'checkout'])->name('checkout');
});

Route::middleware('admin')->group(function () {
    Route::get('/add_category', [AdminController::class, 'addCategory'])->name('admin.addcategory');
    Route::post('/add_category', [AdminController::class, 'postAddCategory'])->name('admin.postaddcategory');
    Route::get('/kelola_produk', [AdminController::class, 'kelolaProduk'])->name('admin.kelolaproduk');
    Route::get('/tambah_produk', [AdminController::class, 'tambahProduk'])->name('admin.tambahproduk');
    Route::post('/simpan_produk', [AdminController::class, 'postSimpanProduk'])->name('admin.simpanproduk');
    Route::delete('/hapus_produk/{id}', [AdminController::class, 'hapusProduk'])->name('admin.hapusproduk');
    Route::get('/edit_produk/{id}', [AdminController::class, 'editProduk'])->name('admin.editproduk');
    Route::put('/update_produk/{id}', [AdminController::class, 'updateProduk'])->name('admin.updateproduk');
    Route::get('/kelola_pesanan', [AdminController::class, 'kelolaPesanan'])->name('admin.kelolapesanan');
    Route::post('/updatestatus/{id}', [AdminController::class, 'updateStatus'])->name('admin.updatestatus');
    
});

Route::get('/', function () {
    $products = Product::all();
    return view('index', compact('products'));
    })->name('index');

    Route::post('/tambah_keranjang/{id}', [UserController::class, 'tambahKeranjang'])->name('cart.add');
    Route::get('/keranjang', [UserController::class, 'lihatKeranjang'])->name('cart.index');
    Route::delete('/hapus_keranjang/{id}', [UserController::class, 'hapusKeranjang'])->name('cart.remove');
require __DIR__.'/auth.php';