<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Detailbarangmasuk extends Model
{
    use HasFactory;

    protected $table = 'detailbarangmasuk';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id', 'id_masuk', 'id_barang', 'nama_barang', 'jumlah', 'harga_beli', 'berat'];
    // Relasi ke Barangmasuk
    public function barangMasuk()
    {
        return $this->belongsTo(Barangmasuk::class, 'id_masuk', 'id_masuk');
    }

    // Relasi ke Stockgudang
    public function stockbarang()
    {
        return $this->belongsTo(Stockbarang::class, 'id_barang', 'id_barang');
    }

    public function detailbarangkeluars()
    {
        return $this->hasMany(Detailbarangkeluar::class, 'id_detailmasuk', 'id');
    }
}
