<?php
// FILE: app/Models/Transaksi.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'no_transaksi',
        'kasir_id',
        'total_item',
        'subtotal',
        'diskon',
        'ppn',
        'total_bayar',
        'metode_bayar',
    ];

    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    public function details()
    {
        return $this->hasMany(TransaksiDetail::class);
    }
}
