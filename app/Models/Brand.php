<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Brand extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function produks()
    {
        return $this->hasMany(Produk::class);
    }
    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }
}
