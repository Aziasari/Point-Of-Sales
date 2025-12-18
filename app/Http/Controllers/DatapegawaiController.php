<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class DatapegawaiController extends Controller
{
    public function datapegawai()
    {
        // Ambil data anggota dengan role 'pegawai'
        $dataPegawai = Anggota::latest()->get();

        $judul = 'Data Pegawai';
        return view('datapegawai', ['title' => $judul, 'dataPegawai' => $dataPegawai]);
    }
}
