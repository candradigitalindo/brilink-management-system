<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasUuids;
    protected $fillable = ['categori_id', 'nominal_awal', 'nominal_akhir', 'fee_admin', 'is_cash'];
    public function categori()
    {
        return $this->belongsTo(Categori::class);
    }
}
