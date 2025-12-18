<?php

namespace App\Http\Controllers;

use App\Models\Stockbarang;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\StockbarangExport;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StockbarangController extends Controller
{
    public function stockbarang(Request $request)
    {
        // Menentukan query berdasarkan filter tanggal
        $query = Stockbarang::query();

        //ambil data
        $stockbrgs = $query->latest()->get();

        // Total stok barang
        $totalStock = $query->sum('stock');

        // Periksa barang dengan stok 0
        $stokHabis = $query->where('stock', '=', 0)->pluck('nama')->toArray();
        $peringatan = count($stokHabis) > 0 ? 'Jumlah stok barang sudah habis: ' . implode(', ', $stokHabis) : null;

        if ($request->get('export') === 'excel') {
            return Excel::download(new StockbarangExport(), 'stockbarang.xlsx');
        }

        if ($request->get('export') == 'pdf') {
            $pdf = Pdf::loadView('pdf.stockbrgs', ['stockbrgs' => $stockbrgs]);
            return $pdf->stream('stockbrgs.pdf');
        }

        // Ambil barang dengan stok kosong
        $stockHabis = Stockbarang::where('stock', 0)->get();
        $judul = 'Stock Gudang';
        $user = Auth::user();
        return view('stock.stockbarang', [
            'title' => $judul,
            'user' => $user,
            'stockHabis' => $stockHabis,
            'stockbrgs' => $stockbrgs,
            'totalStock' => $totalStock,
            'peringatan' => $peringatan, // Kirim pesan ke view
        ]);
    }

    // Menyimpan data ke database
    public function tambah(Request $request)
    {
        $request->validate([
            'code_barang' => 'required|string|max:255',
            'namabarang' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Cek apakah Code Barang atau Nama Barang sudah digunakan
        $existingCode = Stockbarang::where('code_barang', $request->code_barang)->first();
        $existingName = Stockbarang::where('nama', $request->namabarang)->first();

        if ($existingCode || $existingName) {
            // Menentukan pesan error yang tepat
            $errorMessage = '';
            if ($existingCode && $existingName) {
                $errorMessage = 'Code Barang dan Nama Barang sudah digunakan di dalam gudang!';
            } elseif ($existingCode) {
                $errorMessage = 'Code Barang sudah digunakan di dalam gudang!';
            } else {
                $errorMessage = 'Nama Barang sudah digunakan di dalam gudang!';
            }

            return redirect()->back()->with('error', $errorMessage)->withInput();
        }

        // Upload gambar jika ada
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $gambarPath = $gambar->store('stock-barang', 'public');
        } else {
            $gambarPath = 'stock-barang/default.jpg';
        }

        // Generate id_barang otomatis (contoh: BRG-A1B2C3D4)
        $idBarang = 'BRG-' . strtoupper(Str::random(8));

        // Simpan ke database
        Stockbarang::create([
            'id_barang' => $idBarang,
            'code_barang' => $request->code_barang,
            'nama' => $request->namabarang,
            'stock' => $request->stock,
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('stockbarang')->with('success', 'Barang baru berhasil ditambahkan!');
    }

    // Edit data barang
   public function edit(Request $request, $id)
{
    $request->validate([
        'code_barang'   => 'required|string|max:255',
        'namabarang'    => 'required|string|max:255',
        'stock'         => 'required|string|min:1',
        'gambar'        => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'hapus_gambar'  => 'nullable|boolean',
    ]);

    $barang = Stockbarang::findOrFail($id);

    // 🧩 Cek apakah Code Barang atau Nama Barang sudah digunakan oleh barang lain
    $existingCode = Stockbarang::where('code_barang', $request->code_barang)
        ->where('id_barang', '!=', $id)
        ->first();
    $existingName = Stockbarang::where('nama', $request->namabarang)
        ->where('id_barang', '!=', $id)
        ->first();

    if ($existingCode || $existingName) {
        // Tentukan pesan error
        $errorMessage = '';
        if ($existingCode && $existingName) {
            $errorMessage = 'Code Barang dan Nama Barang sudah digunakan di dalam gudang!';
        } elseif ($existingCode) {
            $errorMessage = 'Code Barang sudah digunakan di dalam gudang!';
        } else {
            $errorMessage = 'Nama Barang sudah digunakan di dalam gudang!';
        }

        return redirect()->back()->with('error', $errorMessage)->withInput();
    }

    // 🧩 Hapus gambar jika user pilih hapus
    if ($request->hapus_gambar) {
        if ($barang->gambar !== 'stock-barang/default.jpg' && Storage::disk('public')->exists($barang->gambar)) {
            Storage::disk('public')->delete($barang->gambar);
        }
        $barang->gambar = 'stock-barang/default.jpg';
    }

    // 🧩 Proses upload gambar baru jika ada
    if ($request->hasFile('gambar')) {
        $gambar = $request->file('gambar');
        $namaFile = time() . '_' . $gambar->getClientOriginalName();
        $gambarPath = $gambar->storeAs('stock-barang', $namaFile, 'public');

        // Hapus gambar lama jika bukan default
        if ($barang->gambar !== 'stock-barang/default.jpg' && Storage::disk('public')->exists($barang->gambar)) {
            Storage::disk('public')->delete($barang->gambar);
        }

        $barang->gambar = $gambarPath;
    }

    // Bersihkan titik pada input stock
    $stock = str_replace('.', '', $request->stock);

    // Update data
    $barang->update([
        'code_barang' => $request->code_barang,
        'nama'        => $request->namabarang,
        'stock'       => $stock,
        'gambar'      => $barang->gambar,
    ]);

    return redirect()->route('stockbarang')->with('success', 'Barang berhasil diubah!');
}

    // Hapus data barang
    public function hapus($id)
    {
        $barang = Stockbarang::findOrFail($id);
        $barang->delete();

        return redirect()->route('stockbarang')->with('success', 'Barang berhasil dihapus!');
    }

    public function keterangan($id)
    {
        $stockbrg = Stockbarang::find($id); // Menemukan barang berdasarkan ID
        if (!$stockbrg) {
            return redirect()->route('stockstockbarang')->with('error', 'Barang tidak ditemukan');
        }

        // Fetch the related data
        $barangMasuk = $stockbrg->barangMasuks;
        $barangKeluar = $stockbrg->barangKeluars;
        $pengirimens = Customer::all(); // Retrieve all Pengiriman data

        // Pass the data to the view
        return view('keterangan', compact('stockbrg', 'barangMasuk', 'barangKeluar', 'pengirimens'));
    }
    
}
