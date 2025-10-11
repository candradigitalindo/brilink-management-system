<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasUuids;
    protected $fillable = ['kode_transaksi', 'nama_produk', 'nominal', 'fee_admin', 'total', 'bank_asal', 'bank_tujuan', 'kode_pelanggan', 'nama_pelanggan', 'nama_petugas', 'kode_loket', 'nama_loket', 'is_cash', 'fee_bank'];
}
