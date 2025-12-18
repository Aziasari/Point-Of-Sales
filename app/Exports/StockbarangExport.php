<?php

namespace App\Exports;

use App\Models\Stockbarang;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class StockbarangExport implements FromView
{
    public function view(): View
    {
        return view('exports.stockbarang', [
            'stockbrgs' => Stockbarang::all(),
        ]);
    }
}
