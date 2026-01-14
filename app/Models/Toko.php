<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Toko extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'lokasi','no_hp'];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function pembelians()
    {
        return $this->hasMany(Pembelian::class);
    }
    
    public function suppliers()
    {
        return $this->hasMany(Supplier::class);
    }
    public function produks()
    {
        return $this->hasMany(Produk::class);
    }
    public function brand()
    {
        return $this->hasMany(Brand::class);
    }
    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class);
    }
    public function DetailPembelians()
    {
        return $this->hasMany(DetailPembelian::class);
    }

    public function pengeluarans()
    {
        return $this->hasMany(Pengeluaran::class);
    }   

    public function user()
    {
        return $this->hasMany(User::class);
    } 

}
