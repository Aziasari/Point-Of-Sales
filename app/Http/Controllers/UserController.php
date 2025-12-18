<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Stockbarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function user()
    {
        $user = Auth::user();
        $users = Anggota::all();
        $stockHabis = Stockbarang::where('stock', 0)->get();

        $judul = 'User';

        return view('user', [
            'title' => $judul,
            'users' => $users,
            'stockHabis' => $stockHabis,
            'user' => $user,
        ]);
    }
}
