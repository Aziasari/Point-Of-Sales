<?php

namespace App\Http\Controllers;

use App\Exports\BarangKeluarPerBulanExport;
use App\Models\Customer;
use App\Models\Stockbarang;
use App\Models\Barangkeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Detailbarangkeluar;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class BarangkeluarController extends Controller
{
    public function barangkeluar(Request $request)
    {
        // ── filter tanggal seperti semula ───────────────────────────────
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $query = Barangkeluar::query();
        if ($fromDate) {
            // Pastikan tanggal 'from_date' sudah dalam format yang benar
            $query->whereDate('created_at', '>=', Carbon::parse($fromDate)->format('Y-m-d'));
        }
        if ($toDate) {
            // Pastikan tanggal 'to_date' sudah dalam format yang benar
            $query->whereDate('created_at', '<=', Carbon::parse($toDate)->format('Y-m-d'));
        }

        // Eksekusi query untuk mengambil data barangmasuk yang telah difilter
        $barangkeluar = $query->latest()->get();

        // Ambil data Stock Barang
        $stockbarang = Stockbarang::all();

        $customer = Customer::all();

        // Gabungkan data `barangkeluar` dengan stok saat ini
        foreach ($barangkeluar as $barang) {
            $barang->current_stock = Stockbarang::where('id_barang', $barang->id_barang)->value('stock');
        }

        // Hitung total profit per bulan dan tahun
        $monthlyProfits = DB::table('detailbarangkeluars')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('YEAR(created_at) as year'), DB::raw('SUM(jumlah) as total_barangkeluar'), DB::raw('SUM(jumlah * harga_jual) AS total_harga_jual'))
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy(DB::raw('MONTH(created_at), YEAR(created_at)'))
            ->get();

        $judul = 'Barang Keluar';
        $pengirimens = \App\Models\Customer::all();
        $stockHabis = Stockbarang::where('stock', 0)->get();
        $user = Auth::user();

        return view('stock.barangkeluar.barangkeluar', [
            'title' => $judul,
            'barangkeluar' => $barangkeluar,
            'stockbarangs' => $stockbarang,
            'pengirimens' => $pengirimens,
            'monthlyProfits' => $monthlyProfits,
            'user' => $user,
            'stockHabis' => $stockHabis,
        ]);
    }

    public function tambah(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customer,id',
            'pengirim' => 'required|string|max:255',
        ]);

        Barangkeluar::create([
            'customer_id' => $request->customer_id,
            'pengirim' => $request->pengirim,
        ]);

        return redirect()->back()->with('success', 'Barang keluar berhasil ditambahkan.');
    }

    public function hapuskeluar($id_keluar)
    {
        // Cari data barang keluar
        $barangkeluar = Barangkeluar::with('details')->where('id_keluar', $id_keluar)->first();

        if (!$barangkeluar) {
            return redirect()->back()->with('error', 'Data barang keluar tidak ditemukan.');
        }

        // Ambil semua detail barang keluar sebelum menghapus
        foreach ($barangkeluar->details as $detail) {
            // Temukan stok barang berdasarkan nama_barang atau id_barang
            $stockbarang = Stockbarang::where('nama', $detail->nama_barang)->first();

            if ($stockbarang) {
                // Tambahkan kembali jumlah ke stok
                $stockbarang->stock += $detail->jumlah;
                $stockbarang->save();
            }
        }

        // Hapus barang keluar (otomatis hapus detail karena cascade)
        $barangkeluar->delete();

        return redirect()->back()->with('success', 'Barang keluar dan seluruh detail berhasil dihapus. Stok dikembalikan.');
    }

    public function showMonthlyDetails($month, $year)
    {
        $judul = 'Detail Barang Keluar Per Bulan ';

        // Ambil semua detail untuk bulan & tahun yang diminta
        $details = Detailbarangkeluar::whereMonth('created_at', $month)->whereYear('created_at', $year)->get();

        // Kelompokkan per id_barang  ➜  menyimpan nama_barang + total jumlah + total harga
        $groupedDetails = $details->groupBy('id_barang')->map(function ($group) {
            return [
                'nama_barang' => $group->first()->nama_barang, // ambil sekali saja
                'total_jumlah' => $group->sum('jumlah'),
                'total_harga' => $group->sum(fn($item) => $item->jumlah * $item->harga_beli),
            ];
        });

        $totalKeseluruhan = $details->sum('jumlah');
        $totalHargaKeseluruhan = $details->sum(fn($item) => $item->jumlah * $item->harga_beli);

        return view('stock.barangkeluar.detail-barang-keluar', compact('groupedDetails', 'month', 'year', 'totalKeseluruhan', 'totalHargaKeseluruhan'), [
            'title' => $judul,
            'user' => Auth::user(),
            'stockHabis' => Stockbarang::where('stock', 0)->get(),
        ]);
    }

    public function exportExcel($month, $year)
    {
        $details = Detailbarangkeluar::whereMonth('created_at', $month)->whereYear('created_at', $year)->get();

        $groupedDetails = $details->groupBy('id_barang')->map(function ($group) {
            return [
                'nama_barang' => $group->first()->nama_barang,
                'total_jumlah' => $group->sum('jumlah'),
                'total_harga' => $group->sum(fn($item) => $item->jumlah * $item->harga_beli),
            ];
        });

        return Excel::download(new BarangKeluarPerBulanExport($groupedDetails, $month, $year), 'barang-keluar-' . $month . '-' . $year . '.xlsx');
    }

    public function exportPDF($month, $year)
    {
        $details = Detailbarangkeluar::whereMonth('created_at', $month)->whereYear('created_at', $year)->get();

        $groupedDetails = $details->groupBy('id_barang')->map(function ($group) {
            return [
                'nama_barang' => $group->first()->nama_barang,
                'total_jumlah' => $group->sum('jumlah'),
                'total_harga' => $group->sum(fn($item) => $item->jumlah * $item->harga_beli),
            ];
        });

        $pdf = Pdf::loadView('pdf.barangkeluarperbulan', [
            'groupedDetails' => $groupedDetails,
            'month' => $month,
            'year' => $year,
        ]);

        return $pdf->stream('barang-keluar-' . $month . '-' . $year . '.pdf');
    }
}
