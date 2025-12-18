<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Anggota;

class ProfilController extends Controller
{
    public function profil()
    {
        $judul = 'Dashboard';
        $user = Auth::user();
        return view('auth.profil', ['title' => $judul, 'user' => $user]);
    }

    public function edit()
    {
        $user = Auth::user();
        return view('auth.edit_profil', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi input (password tidak perlu ditaruh di sini)
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:anggotas,username,' . $user->id,
            'phone' => 'required|string|max:20',
            'asal' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:52048',
        ]);

        // Upload foto jika ada
        if ($request->hasFile('photo')) {
            // Hapus foto lama kalau ada
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // Simpan foto baru
            $photoPath = $request->file('photo')->store('photos', 'public');
            $validatedData['photo'] = $photoPath;
        } else {
            $validatedData['photo'] = $user->photo;
        }

        // Update field selain password
        $user->update($validatedData);

        // Update password hanya jika diisi
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('profil')->with('success', 'Profil berhasil diperbarui!');
    }
}
