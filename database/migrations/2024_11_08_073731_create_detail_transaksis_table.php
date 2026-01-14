<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained()->onDelete('cascade'); // Aturan relasi
            $table->foreignId('produk_id')->constrained()->onDelete('cascade'); // Aturan relasi
            $table->string('kode_produk'); 
            $table->string('kode_member')->nullable(); 
            $table->integer('harga_khusus')->nullable();
            $table->integer('harga_beli');
            $table->integer('harga_jual');
            $table->integer('jumlah');
            $table->foreignId('toko_id')->constrained('tokos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transaksis');
    }
};
