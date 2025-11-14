<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    //
    protected $guarded = ['id'];

    public function items()
    {
        return $this->hasMany(TransaksiItem::class, 'transaksis_id');
    }
}
