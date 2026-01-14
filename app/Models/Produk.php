<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = ['brand_id','nama', 'kode', 'toko_id','karton','massa'];

    // Relasi ke DetailTransaksi
    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class, 'produk_id');
    }

    // Relasi ke DetailPembelian
    public function DetailPembelians()
    {
        return $this->hasMany(DetailPembelian::class, 'produk_id');
    }

    // Accessor untuk menghitung stok produk dari total stok di tabel detail_pembelians
    public function getStokAttribute()
    {
        return $this->DetailPembelians()->sum('jumlah');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    public function getFullNameAttribute()
    {
        return $this->brand ? $this->brand->name . ' ' . $this->nama : $this->nama;
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }
}
