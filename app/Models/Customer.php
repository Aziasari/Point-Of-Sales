<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customer';

    protected $fillable = [
        'nama_perusahaan',
        'biaya_perjalanan',
        'alamat',
    ];

    public function barangkeluars()
    {
            return $this->hasMany(Barangkeluar::class);
    }
}
