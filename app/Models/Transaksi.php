<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DetailTransaksi;

class Transaksi extends Model
{
    protected $fillable =['kode','total','status','kasir','toko_id'];
    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'kode_member', 'kode');
    }

}
