<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Pembelian;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'alamat', 'no_telp','toko_id'];

    public function pembelian()
    {
        return $this->hasMany(Pembelian::class, 'supplier_id'); // Pastikan kolom 'supplier_id' sesuai
    }

    public function totalHutang()
    {
        // Hitung hutang berdasarkan pembelian dikurangi jumlah setor
        $totalHutang = $this->pembelian->sum(function ($pembelian) {
            return $pembelian->hutang - $pembelian->setor;
        });

        return max($totalHutang, 0); // Pastikan tidak ada hutang negatif
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }
}
