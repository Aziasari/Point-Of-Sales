<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barangkeluar extends Model
{
    use HasFactory;

    protected $table = 'barangkeluars';
    protected $primaryKey = 'id_keluar';

    protected $fillable = ['customer_id', 'pengirim','profit_bersih',];

    public function detailBarangKeluar()
    {
        return $this->hasMany(Detailbarangkeluar::class, 'id_keluar');
    }

    public function customer()
    {
         return $this->belongsTo(Customer::class);
    }

       public function details()
    {
        return $this->hasMany(Detailbarangkeluar::class, 'id_keluar', 'id_keluar');
    }
}
