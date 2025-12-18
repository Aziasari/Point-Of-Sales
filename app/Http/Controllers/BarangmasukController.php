<?php

namespace App\Http\Controllers;

use App\Exports\BarangMasukPerBulanExport;
use App\Models\Barangmasuk;
use App\Models\Stockbarang;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\detailbarangmasuk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class BarangmasukController extends Controller
{
    public function barangmasuk(Request $request)
    {
        // ── filter tanggal seperti semula ───────────────────────────────
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $query = Barangmasuk::query();
        if ($fromDate) {
            $query->whereDate('created_at', '>=', Carbon::parse($fromDate));
        }
        if ($toDate) {
            $query->whereDate('created_at', '<=', Carbon::parse($toDate));
        }
        $barangmasuk = $query->latest()->get();

        // ── total per bulan: jumlah & harga ─────────────────────────────
        $monthlyProfits = DB::table('detailbarangmasuk')
            ->when($fromDate, fn($q) => $q->whereDate('created_at', '>=', Carbon::parse($fromDate)))
            ->when($toDate, fn($q) => $q->whereDate('created_at', '<=', Carbon::parse($toDate)))
            ->selectRaw(
                '
            MONTH(created_at)  AS month,
            YEAR(created_at)   AS year,
            SUM(jumlah)        AS total_barangmasuk,
            SUM(jumlah * harga_beli) AS total_harga_beli
        ',
            )
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->orderByRaw('YEAR(created_at), MONTH(created_at)')
            ->get();

        // ── data lain (tak berubah) ─────────────────────────────────────
        $stockbarangs = Stockbarang::all();
        $stockHabis = Stockbarang::where('stock', 0)->get();
        $user = Auth::user();
        $judul = 'Barang Masuk';

        return view('stock.barangmasuk.barangmasuk', compact('barangmasuk', 'monthlyProfits', 'stockbarangs', 'barangmasuk'), [
            'title' => $judul,
            'user' => $user,
            'stockHabis' => $stockHabis,
        ]);
    }

    public function tambah(Request $request)
    {
        // Validasi data dari form
        $validated = $request->validate([
            'supplier' => 'required|string|max:255',
            'pengirim' => 'required|string|max:255',
            // tambahkan validasi kolom lain jika ada
        ]);

        // Menyimpan data ke database
        Barangmasuk::create([
            'supplier' => $validated['supplier'],
            'pengirim' => $validated['pengirim'],
            // tambahkan kolom lain seperti 'tanggal' jika ada
        ]);

        return redirect()->back()->with('success', 'Barang masuk berhasil ditambahkan.');
    }

    public function hapus($id_masuk)
    {
        // Cari data Barangmasuk berdasarkan id_masuk
        $barangMasuk = Barangmasuk::where('id_masuk', $id_masuk)->first();

        if (!$barangMasuk) {
            return redirect()->back()->with('error', 'Barang masuk tidak ditemukan.');
        }

        // Ambil semua detail barang masuk terkait sebelum dihapus
        $detailBarangMasuk = Detailbarangmasuk::where('id_masuk', $id_masuk)->get();

        foreach ($detailBarangMasuk as $detail) {
            // Temukan stockbarang berdasarkan nama_barang
            $stockbarang = Stockbarang::where('nama', $detail->nama_barang)->first();

            if ($stockbarang) {
                // Kurangi stok sesuai jumlah dari detail, dan pastikan tidak negatif
                $stockbarang->stock = max(0, $stockbarang->stock - $detail->jumlah);
                $stockbarang->save();
            }
        }

        // Hapus barangmasuk (otomatis juga menghapus detailbarangmasuk karena cascade)
        $barangMasuk->delete();

        return redirect()->back()->with('success', 'Barang masuk dan seluruh detail berhasil dihapus. Stok gudang diperbarui.');
    }

    public function detailBarangMasuk($id_masuk)
    {
        $barangmasuk = Barangmasuk::findOrFail($id_masuk);
        $details = Detailbarangmasuk::where('id_masuk', $id_masuk)->get();

        return view('detailbarangmasuk', [
            'barangmasuk' => $barangmasuk,
            'details' => $details,
        ]);
    }

    public function tambahDetailBarangMasuk(Request $request)
    {
        $validated = $request->validate([
            'id_masuk' => 'required|exists:barangmasuks,id_masuk',
            'nama_barang' => 'required|string',
            'jumlah' => 'required|integer',
            'customer' => 'required|string',
        ]);

        Detailbarangmasuk::create($validated);

        return redirect()->back()->with('success', 'Detail barang masuk berhasil ditambahkan.');
    }

    public function showMonthlyDetails($month, $year)
    {
        $judul = 'Detail Barang Masuk Per Bulan';

        // Ambil semua detail untuk bulan & tahun yang diminta
        $details = DetailBarangMasuk::whereMonth('created_at', $month)->whereYear('created_at', $year)->get();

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

        // ---------- V I E W ----------
        return view('stock.barangmasuk.detail-barang-masuk', compact('groupedDetails', 'month', 'year', 'totalKeseluruhan', 'totalHargaKeseluruhan'), [
            'title' => $judul,
            'user' => Auth::user(),
            'stockHabis' => Stockbarang::where('stock', 0)->get(),
        ]);
    }

    public function exportExcel($month, $year)
    {
        $details = DetailBarangMasuk::whereMonth('created_at', $month)->whereYear('created_at', $year)->get();

        $groupedDetails = $details->groupBy('id_barang')->map(function ($group) {
            return [
                'nama_barang' => $group->first()->nama_barang,
                'total_jumlah' => $group->sum('jumlah'),
                'total_harga' => $group->sum(fn($item) => $item->jumlah * $item->harga_beli),
            ];
        });

        return Excel::download(new BarangMasukPerBulanExport($groupedDetails, $month, $year), 'barang-masuk-' . $month . '-' . $year . '.xlsx');
    }

    public function exportPDF($month, $year)
    {
        $details = DetailBarangMasuk::whereMonth('created_at', $month)->whereYear('created_at', $year)->get();

        $groupedDetails = $details->groupBy('id_barang')->map(function ($group) {
            return [
                'nama_barang' => $group->first()->nama_barang,
                'total_jumlah' => $group->sum('jumlah'),
                'total_harga' => $group->sum(fn($item) => $item->jumlah * $item->harga_beli),
            ];
        });

        $pdf = Pdf::loadView('pdf.barangmasukperbulan', [
            'groupedDetails' => $groupedDetails,
            'month' => $month,
            'year' => $year,
        ]);

        return $pdf->stream('barang-masuk-' . $month . '-' . $year . '.pdf');
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Barangmasuk $barangmasuk)
    {
        //
    }

    public function update(Request $request, Barangmasuk $barangmasuk)
    {
        //
    }

    public function destroy(Barangmasuk $barangmasuk)
    {
        //
    }
}
