<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Anggota extends Authenticatable
{
    use HasFactory;

    protected $table = 'anggotas';

    protected $fillable = [
        'name',
        'username',
        'password',
        'phone',
        'asal',
        'photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
