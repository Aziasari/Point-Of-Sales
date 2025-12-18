<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stockbarang extends Model
{
    use HasFactory;

    protected $table = 'stockbarangs'; // Nama tabel
    protected $primaryKey = 'id_barang';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id_barang', 'code_barang','nama', 'stock',  'gambar'];
    public $timestamps = true;

    // Relasi 
    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::class, 'id_barang', 'id_barang');
    }

    public function barangKeluars()
    {
        return $this->hasMany(Barangkeluar::class, 'id_barang', 'id_barang');
    }
}
