<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stockbarangs', function (Blueprint $table) {
            $table->string('id_barang')->primary(); 
            $table->string('code_barang');
            $table->string('nama');
            $table->integer('stock')->default(0);
            $table->string('gambar')->default('tidak ada');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('stockbarangs');
    }
};
