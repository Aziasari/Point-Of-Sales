<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Stockbarang;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Detailbarangmasuk;
use App\Models\Detailbarangkeluar;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function laporan()
    {
        $judul = 'Laporan Barang';
        $user = Auth::user();
        $stockHabis = Stockbarang::where('stock', 0)->get();
        return view('laporan', [
            'title' => $judul,
            'user' => $user,
            'stockHabis' => $stockHabis,
        ]);
    }

    //Cetak Laporan Profit

    public function filterHarian(Request $request)
    {
        $dari = $request->input('dari_tanggal');
        $sampai = $request->input('sampai_tanggal');

        $tanggalAwal = \Carbon\Carbon::parse($dari);
        $tanggalAkhir = \Carbon\Carbon::parse($sampai);

        $data = Detailbarangkeluar::with(['barangkeluar.customer'])
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->get();

        $pdf = PDF::loadView('pdf.laporan', compact('data', 'tanggalAwal', 'tanggalAkhir'))->setPaper('a4', 'landscape');
        return $pdf->stream("laporan-filter-{$dari}_sampai_{$sampai}.pdf");
    }

    public function cetakMingguan()
    {
        $tanggalAkhir = Carbon::now();
        $tanggalAwal = $tanggalAkhir->copy()->subDays(6);
        $data = Detailbarangkeluar::with(['barangkeluar.customer'])
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->get();
        $pdf = PDF::loadView('pdf.laporan', compact('data', 'tanggalAwal', 'tanggalAkhir'))->setPaper('a4', 'landscape');
        return $pdf->stream('laporan-mingguan.pdf');
    }

    public function cetakBulanan(Request $request)
    {
        $bulan = (int) $request->input('bulan');
        $tahun = (int) $request->input('tahun');

        $tanggalAwal = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $tanggalAkhir = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth();

        $data = Detailbarangkeluar::with(['barangkeluar.customer'])
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->get();

        $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F');

        $pdf = PDF::loadView('pdf.laporan', compact('data', 'bulan', 'tahun', 'namaBulan'))->setPaper('a4', 'landscape');
        return $pdf->stream("laporan-bulanan-{$bulan}-{$tahun}.pdf");
    }

    public function cetakTahunan(Request $request)
    {
        $tahun = (int) $request->input('tahun');

        $tanggalAwal = Carbon::createFromDate($tahun, 1, 1)->startOfYear();
        $tanggalAkhir = Carbon::createFromDate($tahun, 12, 31)->endOfYear();

        $data = Detailbarangkeluar::with(['barangkeluar.customer'])
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->get();

        $pdf = PDF::loadView('pdf.laporan', compact('data', 'tahun'))->setPaper('a4', 'landscape');
        return $pdf->stream("laporan-tahunan-{$tahun}.pdf");
    }

    //Cetak Laporan Profit

    //Cetak Laporan Barang Masuk

    public function filterHarianMasuk(Request $request)
    {
        $dari = $request->input('dari_tanggal');
        $sampai = $request->input('sampai_tanggal');

        $tanggalAwal = Carbon::parse($dari);
        $tanggalAkhir = Carbon::parse($sampai);

        $data = Detailbarangmasuk::with('barangmasuk') // relasi opsional jika kamu pakai
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->get();

        $pdf = PDF::loadView('pdf.laporan_masuk', compact('data', 'tanggalAwal', 'tanggalAkhir'))->setPaper('a4', 'landscape');
        return $pdf->stream("laporan-masuk-{$dari}_sampai_{$sampai}.pdf");
    }

    public function cetakMingguanMasuk()
    {
        $tanggalAkhir = Carbon::now();
        $tanggalAwal = $tanggalAkhir->copy()->subDays(6);

        $data = Detailbarangmasuk::with('barangmasuk')
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->get();

        $pdf = PDF::loadView('pdf.laporan_masuk', compact('data', 'tanggalAwal', 'tanggalAkhir'))->setPaper('a4', 'landscape');
        return $pdf->stream('laporan-masuk-mingguan.pdf');
    }

    public function cetakBulananMasuk(Request $request)
    {
        $bulan = (int) $request->input('bulan');
        $tahun = (int) $request->input('tahun');

        $tanggalAwal = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $tanggalAkhir = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth();

        $data = Detailbarangmasuk::with('barangmasuk')
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->get();

        $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F');

        $pdf = PDF::loadView('pdf.laporan_masuk', compact('data', 'bulan', 'tahun', 'namaBulan'))->setPaper('a4', 'landscape');
        return $pdf->stream("laporan-masuk-bulanan-{$bulan}-{$tahun}.pdf");
    }

    public function cetakTahunanMasuk(Request $request)
    {
        $tahun = (int) $request->input('tahun');

        $tanggalAwal = Carbon::createFromDate($tahun, 1, 1)->startOfYear();
        $tanggalAkhir = Carbon::createFromDate($tahun, 12, 31)->endOfYear();

        $data = Detailbarangmasuk::with('barangmasuk')
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->get();

        $pdf = PDF::loadView('pdf.laporan_masuk', compact('data', 'tahun'))->setPaper('a4', 'landscape');
        return $pdf->stream("laporan-masuk-tahunan-{$tahun}.pdf");
    }

    //Cetak Laporan Barang Masuk

    //Cetak Laporan Barang Keluar

    public function filterHarianKeluar(Request $request)
    {
        $dari = $request->input('dari_tanggal');
        $sampai = $request->input('sampai_tanggal');

        $tanggalAwal = Carbon::parse($dari);
        $tanggalAkhir = Carbon::parse($sampai);

        $data = Detailbarangkeluar::with('barangkeluar')
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->get();

        $pdf = PDF::loadView('pdf.laporan_keluar', compact('data', 'tanggalAwal', 'tanggalAkhir'))->setPaper('a4', 'landscape');
        return $pdf->stream("laporan-keluar-{$dari}_sampai_{$sampai}.pdf");
    }

    public function cetakMingguanKeluar()
    {
        $tanggalAkhir = Carbon::now();
        $tanggalAwal = $tanggalAkhir->copy()->subDays(6);

        $data = Detailbarangkeluar::with('barangkeluar')
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->get();

        $pdf = PDF::loadView('pdf.laporan_keluar', compact('data', 'tanggalAwal', 'tanggalAkhir'))->setPaper('a4', 'landscape');
        return $pdf->stream('laporan-keluar-mingguan.pdf');
    }

    public function cetakBulananKeluar(Request $request)
    {
        $bulan = (int) $request->input('bulan');
        $tahun = (int) $request->input('tahun');

        $tanggalAwal = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $tanggalAkhir = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth();

        $data = Detailbarangkeluar::with('barangkeluar')
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->get();

        $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F');

        $pdf = PDF::loadView('pdf.laporan_keluar', compact('data', 'bulan', 'tahun', 'namaBulan'))->setPaper('a4', 'landscape');
        return $pdf->stream("laporan-keluar-bulanan-{$bulan}-{$tahun}.pdf");
    }

    public function cetakTahunanKeluar(Request $request)
    {
        $tahun = (int) $request->input('tahun');

        $tanggalAwal = Carbon::createFromDate($tahun, 1, 1)->startOfYear();
        $tanggalAkhir = Carbon::createFromDate($tahun, 12, 31)->endOfYear();

        $data = Detailbarangkeluar::with('barangkeluar')
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->get();

        $pdf = PDF::loadView('pdf.laporan_keluar', compact('data', 'tahun'))->setPaper('a4', 'landscape');
        return $pdf->stream("laporan-keluar-tahunan-{$tahun}.pdf");
    }

    //Cetak Laporan Barang Keluar

    //Cetak Laporan Stockgudang

    public function cetakStokGudangHarian(Request $request)
    {
        $dari = $request->input('dari_tanggal');
        $sampai = $request->input('sampai_tanggal');

        $tanggalAwal = Carbon::parse($dari);
        $tanggalAkhir = Carbon::parse($sampai);

        $data = Stockbarang::whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])->get();

        $pdf = PDF::loadView('pdf.laporan_stokgudang', compact('data', 'tanggalAwal', 'tanggalAkhir'));
        return $pdf->stream("laporan-stokgudang-{$dari}_sampai_{$sampai}.pdf");
    }

    public function cetakStokGudangMingguan()
    {
        $tanggalAkhir = Carbon::now();
        $tanggalAwal = $tanggalAkhir->copy()->subDays(6);

        $data = Stockbarang::whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])->get();

        $pdf = PDF::loadView('pdf.laporan_stokgudang', compact('data', 'tanggalAwal', 'tanggalAkhir'));
        return $pdf->stream('laporan-stokgudang-mingguan.pdf');
    }

    public function cetakStokGudangBulanan(Request $request)
    {
        $bulan = (int) $request->input('bulan');
        $tahun = (int) $request->input('tahun');

        $tanggalAwal = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $tanggalAkhir = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth();

        $data = Stockbarang::whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])->get();
        $namaBulan = $tanggalAwal->translatedFormat('F');

        $pdf = PDF::loadView('pdf.laporan_stokgudang', compact('data', 'bulan', 'tahun', 'namaBulan'));
        return $pdf->stream("laporan-stokgudang-bulanan-{$bulan}-{$tahun}.pdf");
    }

    public function cetakStokGudangTahunan(Request $request)
    {
        $tahun = (int) $request->input('tahun');

        $tanggalAwal = Carbon::createFromDate($tahun, 1, 1)->startOfYear();
        $tanggalAkhir = Carbon::createFromDate($tahun, 12, 31)->endOfYear();

        $data = Stockbarang::whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])->get();

        $pdf = PDF::loadView('pdf.laporan_stokgudang', compact('data', 'tahun'));
        return $pdf->stream("laporan-stokgudang-tahunan-{$tahun}.pdf");
    }
}
