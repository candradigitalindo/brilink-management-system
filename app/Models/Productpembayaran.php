<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Productpembayaran extends Model
{
    use HasUuids;
    protected $fillable = ['nama_product', 'fee_admin', 'is_cash'];
}
