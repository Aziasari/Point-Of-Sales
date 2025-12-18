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
        Schema::create('detailbarangkeluars', function (Blueprint $table) {
            $table->string('id', 20)->primary();

            $table->foreignId('id_keluar')
                ->constrained('barangkeluars', 'id_keluar')
                ->onDelete('cascade');

            $table->string('id_barang');
            $table->foreign('id_barang')
                ->references('id_barang')
                ->on('stockbarangs')
                ->onDelete('cascade');

            $table->string('nama_barang');
            $table->integer('harga_jual');
            $table->integer('harga_beli');
            $table->integer('profit');
            $table->integer('jumlah');
            $table->integer('berat');

            // Tambahan: id_masuk sebagai referensi batch FIFO
            $table->string('id_masuk');
            $table->foreign('id_masuk')
                ->references('id')
                ->on('detailbarangmasuk')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detailbarangkeluars', function (Blueprint $table) {
            $table->dropForeign(['id_masuk']);
            $table->dropColumn('id_masuk');
        });
    }
};
