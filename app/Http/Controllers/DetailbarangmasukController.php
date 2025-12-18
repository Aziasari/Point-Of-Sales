<?php

namespace App\Http\Controllers;

use App\Models\Barangmasuk;
use App\Models\Stockbarang;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\detailbarangmasuk;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\detailBarangmasukExport;
use App\Models\Detailbarangkeluar;
use Carbon\Carbon;

class DetailbarangmasukController extends Controller
{
    public function detailBarangMasuk($id_masuk, Request $request)
    {
        $barangmasuk = Barangmasuk::findOrFail($id_masuk);
        $details = Detailbarangmasuk::with('stockbarang')->where('id_masuk', $id_masuk)->get();
        $stockbarangs = Stockbarang::all();
        $judul = 'Detail Barang Masuk';

        $totalbarangmasuk = $details->sum('jumlah');
        $stockHabis = Stockbarang::where('stock', 0)->get();
        $user = Auth::user();

        $totalharga = $details->sum(function ($item) {
            return $item->harga_beli * $item->jumlah;
        });

        $totalBerat = $details->sum('berat'); // hanya hitung berdasarkan relasi saat ini

        // Export: Cetak Resi (PDF)
        if ($request->get('export') === 'resi') {
            $today = now()->format('Y-m-d');
            $countToday = Barangmasuk::whereDate('created_at', $today)->count();
            $nomorUrut = str_pad($countToday, 3, '0', STR_PAD_LEFT);
            $noResi = 'RESI-' . now()->format('d-m-Y') . '-' . $nomorUrut;

            $pdf = Pdf::loadView('pdf.resiBarangMasuk', [
                'title' => 'Resi Barang Masuk',
                'barangmasuk' => $barangmasuk,
                'details' => $details,
                'user' => $user,
                'totalharga' => $totalharga,
                'totalBerat' => $totalBerat,
                'totalbarangmasuk' => $totalbarangmasuk,
                'noResi' => $noResi,
            ])->setPaper([0, 0, 298, 400]);

            return $pdf->stream('resi_barang_masuk.pdf');
        }

       // Export: pdf (PDF)
        if ($request->get('export') === 'pdf') {
            $today = now()->format('Y-m-d');
            $countToday = Barangmasuk::whereDate('created_at', $today)->count() + 1; // +1 supaya mulai dari 001
            $nomorUrut = str_pad($countToday, 3, '0', STR_PAD_LEFT);

            $pdf = Pdf::loadView('pdf.detailBarangMasuk', [
                'title' => 'Resi Barang Masuk',
                'barangmasuk' => $barangmasuk,
                'details' => $details,
                'user' => $user,
                'driver' => $driver ?? '-', // nama sopir
                'totalharga' => $totalharga,
                'totalBerat' => $totalBerat,
                'totalbarangmasuk' => $totalbarangmasuk,
            ])->setPaper('a4', 'landscape'); // ubah orientasi ke landscape

            return $pdf->stream('resi_barang_masuk.pdf');
        }

        // Export: Excel
        if ($request->get('export') === 'excel') {
            return Excel::download(new detailBarangmasukExport(), 'barangmasuk.xlsx');
        }

        // Tampilkan View
        return view('stock.barangmasuk.detailbarangmasuk', [
            'title' => $judul,
            'barangmasuk' => $barangmasuk,
            'details' => $details,
            'stockbarangs' => $stockbarangs,
            'totalbarangmasuk' => $totalbarangmasuk,
            'user' => $user,
            'stockHabis' => $stockHabis,
            'totalharga' => $totalharga,
            'totalBerat' => $totalBerat,
        ]);
    }

    public function tambahBarangMasuk(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|array',
            'id_barang.*' => 'required|string',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer',
            'berat' => 'required|array',
            'berat.*' => 'required|numeric',
            'harga_beli' => 'required|array',
            'harga_beli.*' => 'required|numeric',
        ]);

        $idMasuk = $request->input('id_masuk');
        $idBarangs = $request->input('id_barang'); 
        $jumlah = $request->input('jumlah');
        $hargaBeli = $request->input('harga_beli');
        $berat = $request->input('berat');

        $tanggal = Carbon::now()->format('dmY');
        $urutan = 1;

        foreach ($idBarangs as $key => $id_barang) {
            $stockbarang = Stockbarang::where('id_barang', $id_barang)->first();

            if ($stockbarang) {
                $prefix = str_pad($urutan, 3, '0', STR_PAD_LEFT) . $tanggal;

                while (Detailbarangmasuk::where('id', $prefix)->exists()) {
                    $urutan++;
                    $prefix = str_pad($urutan, 3, '0', STR_PAD_LEFT) . $tanggal;
                }

                Detailbarangmasuk::create([
                    'id' => $prefix,
                    'id_masuk' => $idMasuk,
                    'id_barang' => $id_barang,
                    'nama_barang' => $stockbarang->nama,
                    'jumlah' => $jumlah[$key],
                    'harga_beli' => $hargaBeli[$key],
                    'berat' => $berat[$key],
                ]);

                // Tambah stock
                $stockbarang->stock += $jumlah[$key];
                $stockbarang->save();

                $urutan++;
            }
        }

        return redirect()->back()->with('success', 'Barang berhasil ditambahkan.');
    }

    public function editBarangMasuk(Request $request, $id_detail)
    {
        $request->validate([
            'jumlah' => 'required|integer',
            'harga_beli' => 'required|numeric',
            'berat' => 'required|numeric',
        ]);

        $detail = Detailbarangmasuk::findOrFail($id_detail);
        $oldJumlah = $detail->jumlah;

        $stockbarang = Stockbarang::where('id_barang', $detail->id_barang)->first();

        if ($stockbarang) {
            // Update stok: hapus stok lama, tambah stok baru
            $stockbarang->stock = $stockbarang->stock - $oldJumlah + $request->jumlah;
            $stockbarang->save();
        }

        // Update data detailbarangmasuk
        $detail->update([
            'jumlah' => $request->jumlah,
            'harga_beli' => $request->harga_beli,
            'berat' => $request->berat,
        ]);

        // Update data detailbarangkeluar yang terkait dengan id_masuk ini
        $detailKeluars = Detailbarangkeluar::where('id_masuk', $detail->id)->get();

        foreach ($detailKeluars as $keluar) {
            $newProfit = ($keluar->harga_jual - $request->harga_beli) * $keluar->jumlah;

            $keluar->update([
                'harga_beli' => $request->harga_beli,
                'profit' => $newProfit,
            ]);
        }

        return redirect()->back()->with('success', 'Data barang berhasil diperbarui.');
    }

    public function hapusBarangMasuk($id_detail)
    {
        $detail = Detailbarangmasuk::findOrFail($id_detail);

        // Update stok barang
        $stockbarang = Stockbarang::where('nama', $detail->nama_barang)->first();

        if ($stockbarang) {
            // Kurangi stok, pastikan tidak negatif
            $stockbarang->stock = max(0, $stockbarang->stock - $detail->jumlah);
            $stockbarang->save();
        }

        // Hapus detail barang masuk
        $detail->delete();

        return redirect()->back()->with('success', 'Data barang berhasil dihapus dan stok dikurangi.');
    }
}
