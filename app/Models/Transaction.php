<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasUuids, HasFactory;
    
    protected $fillable = [
        'kode_transaksi', 
        'nama_produk', 
        'nominal', 
        'fee_admin', 
        'fee_bank',
        'total', 
        'bank_asal', 
        'bank_tujuan', 
        'kode_pelanggan', 
        'nama_pelanggan', 
        'nama_petugas', 
        'kode_loket', 
        'nama_loket', 
        'is_cash',
        'transaction_type', // New field: 'transfer' or 'payment'
        'status' // New field: 'pending', 'success', 'failed'
    ];

    protected $casts = [
        'nominal' => 'integer',
        'fee_admin' => 'integer',
        'fee_bank' => 'integer',
        'total' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'kode_pelanggan', 'kode_pelanggan');
    }

    public function loket()
    {
        return $this->belongsTo(Loket::class, 'kode_loket', 'kode_loket');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'nama_petugas', 'name');
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'));
    }

    public function scopeByLoket($query, $kodeLoket)
    {
        return $query->where('kode_loket', $kodeLoket);
    }

    public function scopeCashIn($query)
    {
        return $query->where('is_cash', 'Y');
    }

    public function scopeCashOut($query)
    {
        return $query->where('is_cash', 'N');
    }

    // Accessors
    public function getFormattedNominalAttribute()
    {
        return formatPrice($this->nominal);
    }

    public function getFormattedFeeAdminAttribute()
    {
        return formatPrice($this->fee_admin);
    }

    public function getFormattedFeeBankAttribute()
    {
        return formatPrice($this->fee_bank);
    }

    public function getFormattedTotalAttribute()
    {
        return formatPrice($this->total);
    }

    public function getTransactionTypeTextAttribute()
    {
        return $this->transaction_type === 'transfer' ? 'Transfer' : 'Pembayaran';
    }

    public function getCashTypeTextAttribute()
    {
        return $this->is_cash === 'Y' ? 'Cash In' : 'Cash Out';
    }
}
