<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasUuids;
    protected $fillable = ['kode_loket', 'kode_pelanggan', 'nama_pelanggan', 'nik', 'no_hp', 'alamat', 'kota'];
}
