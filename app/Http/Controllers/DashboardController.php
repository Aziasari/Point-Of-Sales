<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Stockbarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // Ambil seluruh jumlah stock barang
        $totalStokBarang = DB::table('stockbarangs')->sum('stock');

        // Ambil barang dengan stok kosong
        $stockHabis = Stockbarang::where('stock', 0)->get();

        $rawMonthly = DB::table('detailbarangkeluars')
            ->selectRaw(
                'MONTH(created_at)  AS month,
                     SUM(profit)        AS total_profit',
            )
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->pluck('total_profit', 'month'); // hasil: [month => total]

        // Pad array agar bulan tanpa transaksi diisi 0
        $monthlyProfits = collect(range(1, 12))->map(function ($m) use ($rawMonthly) {
            return [
                'month' => $m,
                'total_profit' => (float) ($rawMonthly[$m] ?? 0),
            ];
        });

        $rawMasuk = DB::table('detailbarangmasuk')
            ->selectRaw('MONTH(created_at) as month, SUM(jumlah) as total')
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->pluck('total', 'month'); // [month => total]

        $rawKeluar = DB::table('detailbarangkeluars')
            ->selectRaw('MONTH(created_at) as month, SUM(jumlah) as total')
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->pluck('total', 'month'); // [month => total]

        $monthlyBarangMasuk = collect(range(1, 12))->map(function ($m) use ($rawMasuk) {
            return ['month' => $m, 'total' => (int) ($rawMasuk[$m] ?? 0)];
        });

        $monthlyBarangKeluar = collect(range(1, 12))->map(function ($m) use ($rawKeluar) {
            return ['month' => $m, 'total' => (int) ($rawKeluar[$m] ?? 0)];
        });
        // -------------------------------------------------------------------

        // cek barang masuk hari ini
        $totalBarangMasukHariIni = DB::table('detailbarangmasuk')->whereDate('created_at', Carbon::today())->sum('jumlah');

        $totalMasukKemarin = DB::table('detailbarangmasuk')->whereDate('created_at', Carbon::yesterday())->sum('jumlah');

        $persenPerubahanmasuk = $totalMasukKemarin > 0 ? (($totalBarangMasukHariIni - $totalMasukKemarin) / $totalMasukKemarin) * 100 : 0;

        // cek barang keluar hari ini
        $totalBarangKeluarHariIni = DB::table('detailbarangkeluars')->whereDate('created_at', Carbon::today())->sum('jumlah');

        $totalKeluarKemarin = DB::table('detailbarangkeluars')->whereDate('created_at', Carbon::yesterday())->sum('jumlah');

        $persenPerubahankeluar = $totalKeluarKemarin > 0 ? (($totalBarangKeluarHariIni - $totalKeluarKemarin) / $totalKeluarKemarin) * 100 : 0;

        // cek profithari ini
        $totalprofithariini = DB::table('detail_profits')->whereDate('created_at', Carbon::today())->sum('profit');

        // Set timezone Indonesia (WIB)
        $currentHour = Carbon::now('Asia/Jakarta')->hour;

        $sapaan = match (true) {
            $currentHour < 10 => 'Selamat Pagi',
            $currentHour < 15 => 'Selamat Siang',
            $currentHour < 18 => 'Selamat Sore',
            default => 'Selamat Malam',
        };

        $stockData = Stockbarang::select('nama', 'stock')->get();

        $judul = 'Dashboard';
        $user = Auth::user();
        return view('dashboard', [
            'title' => $judul,
            'user' => $user,
            'sapaan' => $sapaan,
            'stockHabis' => $stockHabis,
            'totalBarangMasukHariIni' => $totalBarangMasukHariIni,
            'totalMasukKemarin' => $totalMasukKemarin,
            'persenPerubahan' => $persenPerubahanmasuk,
            'totalBarangKeluarHariIni' => $totalBarangKeluarHariIni,
            'totalKeluarKemarin' => $totalKeluarKemarin,
            'persenPerubahankeluar' => $persenPerubahankeluar,
            'totalStokBarang' => $totalStokBarang,
            'totalprofithariini' => $totalprofithariini,
            'stockData' => $stockData,
            'monthlyBarangMasuk' => $monthlyBarangMasuk,
            'monthlyBarangKeluar' => $monthlyBarangKeluar,
            'monthlyProfits' => $monthlyProfits,
        ]);
    }
}
