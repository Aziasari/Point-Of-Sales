<?php

namespace App\Http\Controllers;

use App\Models\Detailbarangkeluar;
use Carbon\Carbon;
use App\Models\Stockbarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DetailProfitExport;

class ProfitController extends Controller
{
    public function index(Request $request)
    {
        // Ambil data profit per bulan
        $profitPerMonth = Detailbarangkeluar::select(DB::raw('YEAR(created_at) as year'), DB::raw('MONTH(created_at) as month'), DB::raw('SUM(profit) as total_profit'))->groupBy('year', 'month')->orderBy('year', 'desc')->orderBy('month', 'desc')->get();

        $judul = 'Profit';

        $user = Auth::user();

        $stockHabis = Stockbarang::where('stock', 0)->get();

        return view('profit.profit', [
            'title' => $judul,
            'user' => $user,
            'stockHabis' => $stockHabis,
            'profitPerMonth' => $profitPerMonth,
        ]);
    }

    public function detail(Request $request)
    {
        $year = $request->year ?? now()->year;
        $month = $request->month ?? now()->month;
        $fromDate = $request->from_date;
        $toDate = $request->to_date;

        $judul = 'Detail Profit Bulan ' . \Carbon\Carbon::create()->day(1)->month((int) $month)->format('F') . ' ' . $year;

        $user = Auth::user();
        $stockHabis = Stockbarang::where('stock', 0)->get();

        $stockbarang = Stockbarang::all();

        $detailProfits = Detailbarangkeluar::with(['barangMasuk', 'barangKeluar:id_keluar,customer_id', 'barangKeluar.customer:id,nama_perusahaan,biaya_perjalanan', 'stockbarang:id_barang,code_barang,nama']);

        if ($fromDate && $toDate) {
            $detailProfits->whereBetween('created_at', [$fromDate, $toDate]);
        } else {
            $detailProfits->whereYear('created_at', $year)->whereMonth('created_at', $month);
        }

        $detailProfits = $detailProfits->get();

        // Hitung total profit bersih dengan alokasi biaya perjalanan secara proporsional
        $totalProfitBersih = 0;
        $groupedByKeluar = $detailProfits->groupBy('id_keluar');

        foreach ($groupedByKeluar as $id_keluar => $details) {
            $totalHargaJualPerKeluar = $details->sum(function ($item) {
                return $item->harga_jual * $item->jumlah;
            });

            $biayaPerjalanan = optional(optional($details->first()->barangKeluar)->customer)->biaya_perjalanan ?? 0;
            $biayaPerjalanan = (int) preg_replace('/[^\d]/', '', $biayaPerjalanan);

            foreach ($details as $item) {
                $totalJual = $item->harga_jual * $item->jumlah;
                $totalBeli = ($item->barangMasuk->harga_beli ?? 0) * $item->jumlah;
                $profitKotor = $totalJual - $totalBeli;

                $porsiBiaya = $totalHargaJualPerKeluar > 0 ? ($totalJual / $totalHargaJualPerKeluar) * $biayaPerjalanan : 0;
                $totalProfitBersih += $profitKotor - $porsiBiaya;
            }
        }

        $totalHargaBeliKeseluruhan = $detailProfits->sum(function ($item) {
            return $item->harga_beli * $item->jumlah;
        });

        $totalHargaJualKeseluruhan = $detailProfits->sum(function ($item) {
            return $item->harga_jual * $item->jumlah;
        });

        $totalProfitKotorKeseluruhan = $detailProfits->sum(function ($item) {
            return $item->profit ?? 0;
        });

        // Total profit bersih: ambil dengan distribusi biaya perjalanan (karena sudah kamu hitung sebelumnya per-item)
        $totalProfitBersihKeseluruhan = 0;
        foreach ($groupedByKeluar as $id_keluar => $details) {
            $totalHargaJualPerKeluar = $details->sum(function ($item) {
                return $item->harga_jual * $item->jumlah;
            });

            $biayaPerjalanan = optional(optional($details->first()->barangKeluar)->customer)->biaya_perjalanan ?? 0;
            $biayaPerjalanan = (int) preg_replace('/[^\d]/', '', $biayaPerjalanan);

            foreach ($details as $item) {
                $totalJual = $item->harga_jual * $item->jumlah;
                $totalBeli = ($item->harga_beli ?? 0) * $item->jumlah;
                $profitKotor = $totalJual - $totalBeli;

                $porsiBiaya = $totalHargaJualPerKeluar > 0 ? ($totalJual / $totalHargaJualPerKeluar) * $biayaPerjalanan : 0;
                $totalProfitBersihKeseluruhan += $profitKotor - $porsiBiaya;
            }
        }

        return view('profit.detailprofit', [
            'stockbarang' => $stockbarang,
            'title' => $judul,
            'judul' => $judul,
            'user' => $user,
            'stockHabis' => $stockHabis,
            'detailProfits' => $detailProfits,
            'year' => $year,
            'month' => $month,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'totalProfitBersih' => $totalProfitBersih,
            'totalHargaBeliKeseluruhan' => $totalHargaBeliKeseluruhan,
            'totalHargaJualKeseluruhan' => $totalHargaJualKeseluruhan,
            'totalProfitKotorKeseluruhan' => $totalProfitKotorKeseluruhan,
            'totalProfitBersihKeseluruhan' => $totalProfitBersihKeseluruhan,
        ]);
    }
}
