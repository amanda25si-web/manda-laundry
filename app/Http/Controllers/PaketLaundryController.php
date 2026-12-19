<?php

namespace App\Http\Controllers;

use App\Models\PaketLaundry;
use App\Models\Layanan;
use App\Models\GambarPaket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaketLaundryController extends Controller
{
    // Menampilkan semua paket laundry
    public function index()
    {
        $paket = PaketLaundry::with(['layanan', 'gambar'])->get();

        return view('paket.index', compact('paket'));
    }

    // Menampilkan form tambah paket
    public function create()
    {
        $layanan = Layanan::all();

        return view('paket.create', compact('layanan'));
    }

    // Menyimpan paket baru beserta banyak gambar
    public function store(Request $request)
    {
        $validated = $request->validate([
            'layanan_id' => 'required|exists:layanan,layanan_id',
            'nama_paket' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'berat_kg' => 'required|numeric|min:0.1',
            'harga_paket' => 'required|numeric|min:0',
            'gambar' => 'required|array|min:1',
            'gambar.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Simpan data paket
        $paket = PaketLaundry::create([
            'layanan_id' => $validated['layanan_id'],
            'nama_paket' => $validated['nama_paket'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'berat_kg' => $validated['berat_kg'],
            'harga_paket' => $validated['harga_paket'],
        ]);

        // Simpan semua gambar ke storage dan database
        foreach ($request->file('gambar') as $file) {
            $path = $file->store('gambar-paket', 'public');

            $paket->gambar()->create([
                'gambar' => $path,
            ]);
        }

        return redirect()->route('paket-laundry.index')
            ->with('success', 'Paket laundry berhasil ditambahkan.');
    }

    // Menampilkan detail paket
    public function show(string $id)
    {
        $paket = PaketLaundry::with(['layanan', 'gambar'])
            ->findOrFail($id);

        return view('paket.show', compact('paket'));
    }

    // Menampilkan form edit paket
    public function edit(string $id)
    {
        $paket = PaketLaundry::with('gambar')->findOrFail($id);
        $layanan = Layanan::all();

        return view('paket.edit', compact('paket', 'layanan'));
    }

    // Memperbarui data paket dan menambahkan gambar baru
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'layanan_id' => 'required|exists:layanan,layanan_id',
            'nama_paket' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'berat_kg' => 'required|numeric|min:0.1',
            'harga_paket' => 'required|numeric|min:0',
            'gambar' => 'nullable|array',
            'gambar.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $paket = PaketLaundry::findOrFail($id);

        // Perbarui data paket
        $paket->update([
            'layanan_id' => $validated['layanan_id'],
            'nama_paket' => $validated['nama_paket'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'berat_kg' => $validated['berat_kg'],
            'harga_paket' => $validated['harga_paket'],
        ]);

        // Tambahkan gambar baru jika ada
        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $file) {
                $path = $file->store('gambar-paket', 'public');

                $paket->gambar()->create([
                    'gambar' => $path,
                ]);
            }
        }

        return redirect()->route('paket-laundry.index')
            ->with('success', 'Paket laundry berhasil diperbarui.');
    }

    // Menghapus paket beserta semua gambarnya
    public function destroy(string $id)
    {
        $paket = PaketLaundry::with('gambar')->findOrFail($id);

        // Hapus file gambar dari storage
        foreach ($paket->gambar as $gambar) {
            Storage::disk('public')->delete($gambar->gambar);
        }

        // Hapus data paket
        $paket->delete();

        return redirect()->route('paket-laundry.index')
            ->with('success', 'Paket laundry berhasil dihapus.');
    }
}
