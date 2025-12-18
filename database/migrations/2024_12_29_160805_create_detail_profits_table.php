<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_profits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('profit_id');
            $table->string('nama_barang');
            $table->string('berat');
            $table->string('harga_beli');
            $table->string('jumlah_harga_beli');
            $table->string('harga_jual');
            $table->string('jumlah_harga_jual');
            $table->string('profit');
            $table->string('biaya_tambah')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable(); // Definisi kolom tanpa AFTER
            $table->timestamps();

            // Foreign key
            $table->foreign('profit_id')->references('id')->on('profits')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('customer')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_profits');
    }
};
