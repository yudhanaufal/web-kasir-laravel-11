<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    use HasFactory;

    protected $fillable = ['kode', 'total', 'supplier_id', 'bayar', 'hutang', 'setor','toko_id'];
    protected $table = 'pembelians';

    public function DetailPembelian()
    {
        return $this->hasMany(DetailPembelian::class, 'pembelian_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id'); // Pastikan ada kolom `supplier_id` di tabel `pembelian`
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }
    
}
