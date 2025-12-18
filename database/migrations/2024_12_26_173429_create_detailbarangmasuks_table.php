<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detailbarangmasuk', function (Blueprint $table) {
            $table->string('id', 20)->primary();
            $table->foreignId('id_masuk')->constrained('barangmasuks', 'id_masuk')->onDelete('cascade');
            $table->string('id_barang');
            $table->foreign('id_barang')->references('id_barang')->on('stockbarangs')->onDelete('cascade');
            $table->string('nama_barang');
             $table->integer('berat');
            $table->integer('jumlah');
            $table->integer('harga_beli');
            $table->timestamps();
        }); 
    }

    public function down(): void
    {
        Schema::dropIfExists('detailbarangmasuk');
    }
};
