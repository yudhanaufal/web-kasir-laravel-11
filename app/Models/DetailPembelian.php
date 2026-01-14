<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPembelian extends Model
{
    use HasFactory;

    protected $fillable = ['pembelian_id', 'produk_id', 'kode_produk', 'jumlah', 'stok', 'harga_beli','harga_jual','toko_id'];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class, 'pembelian_id');
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }
}

