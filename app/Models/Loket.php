<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loket extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = ['kode_loket', 'nama_loket', 'alamat_loket', 'kota', 'saldo_cash', 'saldo_rekening', 'nomor_rekening_loket', 'bank_loket', 'is_open'];
}
