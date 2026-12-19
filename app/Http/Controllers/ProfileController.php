<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Menampilkan halaman profil
    public function index()
    {
        return view('guest.profile');
    }

    // Menyimpan foto profil
    public function update(Request $request)
    {
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $foto = $request->file('foto_profil')
            ->store('foto-profil', 'public');

        $user->update([
            'foto_profil' => $foto,
        ]);

        return back()->with('success', 'Foto profil berhasil diperbarui!');
    }
}
