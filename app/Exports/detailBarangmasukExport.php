<?php

namespace App\Exports;

use App\Models\Stockbarang;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\detailbarangmasuk;

class detailBarangmasukExport implements FromView
{
    public function view(): View
    {
        // Get the list of BarangMasuk and StockBarang
        $detailbarangmasuk = Detailbarangmasuk::all();
        $stockbarangs = Stockbarang::all();

        return view('exports.detailbarangmasuk', [
            'details' => $detailbarangmasuk,
            'stockbarangs' => $stockbarangs,  // Pass stockbarangs to the view
        ]);
    }
}
