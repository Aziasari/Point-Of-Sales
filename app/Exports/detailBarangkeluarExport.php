<?php

namespace App\Exports;

use App\Models\Detailbarangkeluar;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class detailBarangkeluarExport implements FromView
{
    protected $id_keluar;

    public function __construct($id_keluar)
    {
        $this->id_keluar = $id_keluar;
    }

    public function view(): View
    {
        $details = Detailbarangkeluar::where('id_keluar', $this->id_keluar)->get();
        return view('exports.detailbarangkeluar', ['details' => $details]);
    }
}
