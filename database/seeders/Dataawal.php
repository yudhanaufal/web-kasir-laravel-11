<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class Dataawal extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = new User();
        $user->name = 'Yudha';
        $user->email = 'yudha@gmail.com';
        $user->password = bcrypt("yudha0987");
        $user->peran = 'superadmin';
        $user->toko_id = '';
        $user->save();
    }
}
