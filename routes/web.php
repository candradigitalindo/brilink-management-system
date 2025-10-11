<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoketController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProductPembayaranController;
use App\Http\Controllers\ProducTransaksiController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\QuickTransactionController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes(['regiter' => false]);
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/home/petugas', [HomeController::class, 'home_petugas'])->name('home.petugas');
    Route::post('/home/petugas', [HomeController::class, 'update'])->name('home.petugas.update');
    Route::get('/home/petugas-close', [HomeController::class, 'tutup'])->name('home.tutup');
    Route::get('/home/tambah-saldo/{id}', [HomeController::class, 'saldo'])->name('home.saldo');
    Route::post('/home/tambah-saldo/{id}', [HomeController::class, 'store_saldo'])->name('home.store_saldo');

    //Loket
    Route::resource('loket', LoketController::class);

    //Admin
    Route::resource('admin', AdminController::class);

    //Produk Transaksi
    Route::resource('categori', CategoryController::class);
    Route::get('categori/product/{id}', [ProducTransaksiController::class, 'index'])->name('produktransaksi.index');
    Route::get('categori/product/{id}/create', [ProducTransaksiController::class, 'create'])->name('produktransaksi.create');
    Route::post('categori/product/{id}/store', [ProducTransaksiController::class, 'store'])->name('produktransaksi.store');
    Route::get('categori/product/{id}/edit', [ProducTransaksiController::class, 'edit'])->name('produktransaksi.edit');
    Route::post('categori/product/{id}/update', [ProducTransaksiController::class, 'update'])->name('produktransaksi.update');
    Route::delete('categori/product/{id}/delete', [ProducTransaksiController::class, 'destroy'])->name('produktransaksi.destroy');

    //Produk Pembayaran
    Route::resource('productpembayaran', ProductPembayaranController::class);

    //Pelanggan
    Route::resource('pelanggan', PelangganController::class);

    //Transaction
    Route::get('/transaction', [TransactionController::class, 'index'])->name('transaction.index');
    Route::get('/transaction/cek-fee-admin', [TransactionController::class, 'cek_fee_admin'])->name('transaction.cek_fee_admin');
    Route::get('/transaction/cek-fee-bank', [TransactionController::class, 'cek_fee_bank'])->name('transaction.cek_fee_bank');
    Route::post('/transaction', [TransactionController::class, 'store'])->name('transaction.store');
    Route::get('/pembayaran', [TransactionController::class, 'pembayaran'])->name('transaction.pembayaran');
    Route::get('/transaction/cek-fee-admin-pembayaran', [TransactionController::class, 'cek_fee_admin_pembayaran'])->name('transaction.cek_fee_admin_pembayaran');
    Route::get('/transaction/cek-fee-bank-pembayaran', [TransactionController::class, 'cek_fee_bank_pembayaran'])->name('transaction.cek_fee_bank_pembayaran');
    Route::post('/pembayaran', [TransactionController::class, 'store_pembayaran'])->name('transaction.store_pembayaran');
    Route::get('/histori/transaction', [TransactionController::class, 'histori'])->name('transaction.histori');
    Route::post('/histori/transaction', [TransactionController::class, 'filter'])->name('transaction.histori.filter');

    // Quick Transaction Routes (New Streamlined System)
    Route::get('/quick-transaction', [QuickTransactionController::class, 'index'])->name('quick-transaction.index');
    Route::post('/quick-transaction/calculate-fees', [QuickTransactionController::class, 'calculateFees'])->name('quick-transaction.calculate-fees');
    Route::post('/quick-transaction/store', [QuickTransactionController::class, 'store'])->name('quick-transaction.store');
    Route::get('/quick-transaction/history', [QuickTransactionController::class, 'history'])->name('quick-transaction.history');
    Route::get('/quick-transaction/customers/recent', [QuickTransactionController::class, 'getRecentCustomers'])->name('quick-transaction.recent-customers');
    Route::get('/quick-transaction/customers/search', [QuickTransactionController::class, 'searchCustomers'])->name('quick-transaction.search-customers');
});
