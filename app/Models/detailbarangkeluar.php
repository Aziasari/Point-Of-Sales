<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Detailbarangkeluar extends Model
{

    use HasFactory;

    protected $table = 'detailbarangkeluars';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'id_masuk',
        'id_keluar',
        'id_barang',
        'nama_barang',
        'jumlah',
        'harga_jual',
        'profit',
        'harga_beli',
        'berat',
    ];

    // Relasi ke Barangmasuk
    public function barangkeluar()
    {
        return $this->belongsTo(Barangkeluar::class, 'id_keluar', 'id_keluar');
    }

    // Relasi ke Stockgudang
    public function stockbarang()
    {
        return $this->belongsTo(Stockbarang::class, 'id_barang', 'id_barang');
    }

    public function barangMasuk()
    {
        return $this->belongsTo(Detailbarangmasuk::class, 'id_barang', 'id_barang');
    }

    public function detailBarangMasuk()
    {
        return $this->hasOne(Detailbarangmasuk::class, 'id_barang', 'id_barang');
    }
    


}
