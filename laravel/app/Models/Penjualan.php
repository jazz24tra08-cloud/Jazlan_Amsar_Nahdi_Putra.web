<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pelanggan;

class Penjualan extends Model
{
    //
    protected $table = 'penjualan';
    protected $guarded = [];

    public function pelanggan()
{
    return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
}
}
