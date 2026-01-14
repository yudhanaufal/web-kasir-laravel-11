<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    use HasFactory;
    protected $fillable = ['jenis_pengeluaran', 'harga', 'tanggal','toko_id'];

    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }
}
