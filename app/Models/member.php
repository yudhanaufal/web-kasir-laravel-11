<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class member extends Model
{
    use HasFactory;

    protected $table = 'members';

    protected $fillable = [
        'kode',
        'nama',
        'no_hp',
        'alamat',
        'kategori',
        'toko_id',
    ];

    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }
}
