<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Barangmasuk extends Model
{
    use HasFactory;

    protected $table = 'barangmasuks'; // Nama tabel
    protected $primaryKey = 'id_masuk';

    protected $fillable = ['supplier','pengirim'];

    public function details()
    {
        return $this->hasMany(DetailBarangMasuk::class, 'id_masuk', 'id_masuk');
    }
}
