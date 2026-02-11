<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    //
    protected $table = 'pelanggan';
    protected $guarded = [];
    public function penjualan()
{
    return $this->hasMany(Penjualan::class);
}


}
