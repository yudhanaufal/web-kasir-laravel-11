<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;

    // Menambahkan 'kode_produk' dan 'kode_member' ke dalam fillable
    protected $fillable = ['transaksi_id', 'produk_id', 'kode_produk', 'kode_member', 'jumlah', 'toko_id'];


    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }
    
    public function member()
    {
        return $this->hasOne(Member::class, 'kode', 'kode_member'); // kode_member di detailTransaksi match kode di member
    }
    
    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }
}
