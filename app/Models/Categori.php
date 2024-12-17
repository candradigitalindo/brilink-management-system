<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categori extends Model
{
    use HasUuids;
    protected $fillable = ['nama_categori'];

    public function product()
    {
        return $this->hasMany(Product::class);
    }
}
