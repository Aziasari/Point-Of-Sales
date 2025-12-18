<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Stockbarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function customer()
    {
        $query = Customer::query();

        $customer = $query->latest()->get();
        $stockHabis = Stockbarang::where('stock', 0)->get();
        $user = Auth::user();

        $judul = 'Customer';
        return view('customer', [
            'title' => $judul,
            'customer' => $customer,
            'user' => $user,
            'stockHabis' => $stockHabis,
        ]);
    }

    // tambah data barang
    public function tambah(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'biaya_perjalanan' => 'required|integer',
            'alamat' => 'required|string|max:255',
        ]);

        Customer::create([
            'nama_perusahaan' => $request->nama_perusahaan,
            'biaya_perjalanan' => $request->biaya_perjalanan,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('customer')->with('success', 'Barang berhasil ditambahkan!');
    }

    // hapus data barang
    public function hapus($id)
    {
        // Cari data customer berdasarkan ID
        $customer = Customer::find($id);

        if (!$customer) {
            return redirect()->back()->with('error', 'Data customer tidak ditemukan.');
        }

        // Periksa apakah customer ini memiliki relasi dengan tabel barangkeluars
        $terhubung = \App\Models\Barangkeluar::where('customer_id', $id)->exists();

        if ($terhubung) {
            return redirect()->back()->with('error', 'Data customer tidak bisa dihapus karena masih terhubung dengan data barang keluar.');
        }

        // Jika tidak terhubung, hapus customer
        $customer->delete();

        return redirect()->back()->with('success', 'Data customer berhasil dihapus.');
    }

    // Edit data barang
    public function edit(Request $request, $id)
    {
        $request->validate([
            'alamat' => 'required|string|max:255',
            'biaya_perjalanan' => 'required|integer',
        ]);

        $customer = Customer::findOrFail($id);

        // Update data barang lainnya
        $customer->update([
            'alamat' => $request->alamat,
            'biaya_perjalanan' => $request->biaya_perjalanan,
        ]);

        $customer->save();

        return redirect()->route('customer')->with('success', 'Barang berhasil diubah!');
    }
}
