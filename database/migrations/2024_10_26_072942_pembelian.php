<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelians', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('set null');
            $table->integer('total');
            $table->decimal('bayar', 15, 2)->default(0);
            $table->decimal('hutang', 15, 2)->default(0); // Kolom untuk sisa hutang
            $table->decimal('setor', 15, 2)->default(0); // Kolom untuk total setor
            $table->foreignId('toko_id')->constrained('tokos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelians');
    }
};
