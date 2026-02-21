<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    // relasi user
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    // relasi items (sesuaikan nama model/tabel jika beda)
    public function items()
    {
        return $this->hasMany(\App\Models\OrderItem::class);
    }
}
