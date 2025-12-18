<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Stockbarang;
use App\Models\Barangkeluar;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Detailbarangmasuk;
use App\Models\Detailbarangkeluar;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\detailBarangkeluarExport;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class DetailbarangkeluarController extends Controller
{
    public function detailBarangKeluar(Request $request, $id_keluar)
    {
        $barangkeluar = Barangkeluar::findOrFail($id_keluar);
        $details = Detailbarangkeluar::where('id_keluar', $id_keluar)->get();
        $stockbarangs = Stockbarang::all();
        $judul = 'Detail Barang Keluar';

        $stockHabis = Stockbarang::where('stock', 0)->get();
        $user = Auth::user();
        $totalbarangkeluar = $details->sum('jumlah');
        $pengirimen = Customer::all(); // ambil semua data customer

        $totalharga = $details->sum(function ($item) {
            return $item->harga_jual * $item->jumlah;
        });

        $totalberat = $details->sum('berat'); // hanya hitung berdasarkan relasi saat ini

        // Hitung profit bersih
        $biaya_perjalanan = (int) str_replace(['Rp', '.', ','], '', $barangkeluar->customer->biaya_perjalanan);
        $profit_bersih = $totalharga - $biaya_perjalanan;

        // Update kolom profit_bersih di database
        $barangkeluar->update(['profit_bersih' => $profit_bersih]);

        $totalkarung = $details->sum('berat'); // atau ubah ke kolom karung jika berbeda

        // Eksport PDF
        if ($request->get('export') === 'pdf') {
            // orientasi landscape
            $orientasi = $request->get('orientasi', 'landscape');

            $pdf = Pdf::loadView('pdf.detailbarangkeluar', [
                'barangkeluar' => $barangkeluar,
                'details' => $details,
                'stockbarangs' => $stockbarangs,
                'title' => $judul,
                'user' => $user,
                'stockHabis' => $stockHabis,
                'pengirimen' => $pengirimen,
                'totalharga' => $totalharga,
                'profit_bersih' => $profit_bersih,
                'totalberat' => $totalberat,
                'totalkarung' => $totalkarung,
            ])->setPaper('A4', $orientasi); // A4 landscape

            return $pdf->stream('Invoice_Barang_Keluar.pdf');
        }

        // Export Excel
        if ($request->get('export') === 'excel') {
            return Excel::download(new detailBarangkeluarExport($id_keluar), 'barangkeluar.xlsx');
        }

        if ($request->get('export') === 'resi') {
            $today = now()->format('Y-m-d');
            $countToday = Barangkeluar::whereDate('created_at', $today)->count();
            $nomorUrut = str_pad($countToday, 3, '0', STR_PAD_LEFT);
            $noResi = 'RESI-' . now()->format('d-m-Y') . '-' . $nomorUrut;

            $pdf = Pdf::loadView('pdf.resibarangkeluar', [
                'barangkeluar' => $barangkeluar,
                'details' => $details,
                'stockbarangs' => $stockbarangs,
                'title' => $judul,
                'user' => $user,
                'stockHabis' => $stockHabis,
                'pengirimen' => $pengirimen,
                'totalharga' => $totalharga,
                'profit_bersih' => $profit_bersih,
                'totalberat' => $totalberat,
                'noResi' => $noResi,
                'totalkarung' => $totalkarung,
            ])->setPaper([0, 0, 298, 400]); // ukuran custom

            return $pdf->stream('Resi_Barang_Keluar.pdf');
        }

        return view('stock.barangkeluar.detailbarangkeluar', [
            'title' => $judul,
            'barangkeluar' => $barangkeluar,
            'details' => $details,
            'stockbarangs' => $stockbarangs,
            'totalbarangkeluar' => $totalbarangkeluar,
            'user' => $user,
            'stockHabis' => $stockHabis,
            'pengirimen' => $pengirimen,
            'totalharga' => $totalharga,
            'profit_bersih' => $profit_bersih,
            'totalberat' => $totalberat,
             'totalkarung' => $totalkarung,
        ]);
    }

    public function tambahBarangKeluar(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|array',
            'id_barang.*' => 'required|string|exists:stockbarangs,id_barang',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer',
            'harga_jual' => 'required|array',
            'harga_jual.*' => 'required|numeric',
            'berat' => 'required|array',
            'berat.*' => 'required|numeric',
        ]);

        $idKeluar = $request->input('id_keluar');
        $idBarang = $request->input('id_barang');
        $jumlah = $request->input('jumlah');
        $hargaJual = $request->input('harga_jual');
        $berat = $request->input('berat');

        DB::transaction(function () use ($idKeluar, $idBarang, $jumlah, $hargaJual, $berat) {
            $tanggal = Carbon::now()->format('dmY');
            $urutan = 1;

            foreach ($idBarang as $key => $id) {
                $stock = Stockbarang::lockForUpdate()->find($id);

                if (!$stock || $stock->stock < $jumlah[$key]) {
                    throw ValidationException::withMessages([
                        'stok' => 'Stok barang "' . ($stock->nama ?? $id) . '" tidak mencukupi. Tersedia: ' . ($stock->stock ?? 0),
                    ]);
                }

                $remaining = $jumlah[$key];

                // Ambil batch barang masuk FIFO untuk pencatatan saja (tidak mengurangi)
                $fifo = Detailbarangmasuk::where('id_barang', $stock->id_barang)
                    ->orderBy('created_at') // FIFO
                    ->get();

                foreach ($fifo as $masuk) {
                    if ($remaining <= 0) {
                        break;
                    }

                    $ambil = min($masuk->jumlah, $remaining);
                    $hargaBeli = $masuk->harga_beli;
                    $profitKotor = ($hargaJual[$key] - $hargaBeli) * $ambil;

                    // Buat ID unik detail keluar
                    $prefix = str_pad($urutan, 3, '0', STR_PAD_LEFT) . $tanggal;
                    while (Detailbarangkeluar::where('id', $prefix)->exists()) {
                        $urutan++;
                        $prefix = str_pad($urutan, 3, '0', STR_PAD_LEFT) . $tanggal;
                    }

                    Detailbarangkeluar::create([
                        'id' => $prefix,
                        'berat' => $berat[$key],
                        'id_keluar' => $idKeluar,
                        'id_barang' => $stock->id_barang,
                        'nama_barang' => $stock->nama,
                        'jumlah' => $ambil,
                        'harga_jual' => $hargaJual[$key],
                        'harga_beli' => $hargaBeli,
                        'profit' => $profitKotor,
                        'id_masuk' => $masuk->id,
                    ]);

                    // Tidak perlu mengurangi jumlah pada detailbarangmasuk

                    $remaining -= $ambil;
                    $urutan++;
                }

                // Kurangi hanya stok utama
                $stock->decrement('stock', $jumlah[$key]);

                if ($remaining > 0) {
                    throw ValidationException::withMessages([
                        'stok_fifo' => 'Stok dari batch barang tidak mencukupi.',
                    ]);
                }
            }
        });

        return redirect()->back()->with('success', 'Detail barang keluar berhasil ditambahkan dan stok diperbarui.');
    }

    public function hapus($id)
    {
        DB::transaction(function () use ($id) {
            $detail = Detailbarangkeluar::find($id);

            if (!$detail) {
                throw ValidationException::withMessages([
                    'error' => 'Data tidak ditemukan.',
                ]);
            }

            // Kembalikan stok ke stockbarangs
            $stock = Stockbarang::where('id_barang', $detail->id_barang)->lockForUpdate()->first();
            if ($stock) {
                $stock->increment('stock', $detail->jumlah);
            }

            // Kembalikan stok ke batch barang masuk
            if ($detail->id_masuk) {
                $batch = Detailbarangmasuk::lockForUpdate()->find($detail->id_masuk);
                if ($batch) {
                    $batch->increment('jumlah', $detail->jumlah);
                }
            }

            $detail->delete();
        });
        return redirect()->back()->with('success', 'Data berhasil dihapus dan stok diperbarui.');
    }

    public function edit(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
            'harga_jual' => 'required|numeric|min:1',
            'berat' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $id) {
            $detail = Detailbarangkeluar::lockForUpdate()->findOrFail($id);

            $stock = Stockbarang::lockForUpdate()->where('id_barang', $detail->id_barang)->first();
            if (!$stock) {
                throw ValidationException::withMessages([
                    'stok' => 'Barang tidak ditemukan dalam stok.',
                ]);
            }

            $jumlahBaru = $request->jumlah;
            $hargaJualBaru = $request->harga_jual;
            $berat = $request->berat;

            // Hitung selisih jumlah
            $selisih = $jumlahBaru - $detail->jumlah;

            // Jika ingin menambah jumlah, pastikan stok cukup
            if ($selisih > 0 && $stock->stock < $selisih) {
                throw ValidationException::withMessages([
                    'stok' => 'Stok tidak mencukupi. Tersedia: ' . $stock->stock,
                ]);
            }

            // Kembalikan stok lama, lalu kurangi stok baru
            $stock->increment('stock', $detail->jumlah);
            $stock->decrement('stock', $jumlahBaru);

            // FIFO ulang hanya untuk menghitung ulang profit
            $remaining = $jumlahBaru;
            $profitTotal = 0;
            $hargaBeliFinal = 0;

            $fifo = Detailbarangmasuk::where('id_barang', $detail->id_barang)->orderBy('created_at')->get();

            foreach ($fifo as $masuk) {
                if ($remaining <= 0) {
                    break;
                }

                $ambil = min($masuk->jumlah, $remaining);
                $hargaBeli = $masuk->harga_beli;
                $profit = ($hargaJualBaru - $hargaBeli) * $ambil;

                $hargaBeliFinal = $hargaBeli;
                $profitTotal += $profit;
                $remaining -= $ambil;
            }

            if ($remaining > 0) {
                throw ValidationException::withMessages([
                    'stok_fifo' => 'Stok dari batch barang tidak mencukupi.',
                ]);
            }

            // Update detail
            $detail->update([
                'jumlah' => $jumlahBaru,
                'harga_jual' => $hargaJualBaru,
                'harga_beli' => $hargaBeliFinal,
                'profit' => $profitTotal,
                'berat' => $berat,
            ]);
        });

        return redirect()->back()->with('success', 'Barang keluar berhasil diperbarui.');
    }
}
