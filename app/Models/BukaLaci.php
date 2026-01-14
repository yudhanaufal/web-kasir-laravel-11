<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BukaLaci extends Model
{
    use HasFactory;

    protected $table = 'buka_laci';

    protected $fillable = [
        'user_id',
        'toko_id',
        'waktu_buka',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }

}
