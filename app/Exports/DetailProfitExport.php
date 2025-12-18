<?php

namespace App\Exports;

use App\Models\Detailbarangkeluar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class DetailProfitExport implements FromView
{
    protected $year, $month;

    public function __construct($year, $month)
    {
        $this->year = $year;
        $this->month = $month;
    }

    public function view(): View
    {
        $detailProfits = Detailbarangkeluar::with('barangMasuk:id,id_masuk,id_barang,harga_beli')
            ->whereYear('created_at', $this->year)
            ->whereMonth('created_at', $this->month)
            ->get();

        $totalHargaBeli = $detailProfits->sum(function ($item) {
            return optional($item->barangMasuk)->harga_beli * $item->jumlah;
        });

        $totalHargaJual = $detailProfits->sum(function ($item) {
            return $item->harga_jual * $item->jumlah;
        });

        $totalProfit = $totalHargaJual - $totalHargaBeli;

        return view('exports.detailprofit', [
            'detailProfits' => $detailProfits,
            'totalHargaBeli' => $totalHargaBeli,
            'totalHargaJual' => $totalHargaJual,
            'totalProfit' => $totalProfit,
        ]);
    }
}
