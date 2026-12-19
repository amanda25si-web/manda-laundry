<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\PaketLaundry;
use Illuminate\Support\Facades\Notification;
use App\Notifications\LaundrySelesai;

class TransaksiController extends Controller
{
    // Menampilkan daftar transaksi
    public function index()
    {
        $transaksi = Transaksi::with(['pelanggan', 'paketLaundry'])
            ->latest()
            ->get();

        return view('transaksi.index', compact('transaksi'));
    }

    // Form tambah transaksi
    public function create()
    {
        $pelanggan = Pelanggan::orderBy('nama')->get();
        $paketLaundry = PaketLaundry::with('layanan')
            ->orderBy('nama_paket')
            ->get();

        return view('transaksi.create', compact(
            'pelanggan',
            'paketLaundry'
        ));
    }

    // Menyimpan transaksi

public function store(Request $request)
{
    $validated = $request->validate([
        'pelanggan_id' => 'required|exists:pelanggan,pelanggan_id',
        'paket_id' => 'required|exists:paket_laundry,paket_id',
        'email_pelanggan' => 'required|email|max:255',
        'tanggal_masuk' => 'required|date',
        'berat_aktual' => 'required|numeric|min:0.01',
    ]);

    // Ambil harga layanan dari paket yang dipilih
    $paket = PaketLaundry::with('layanan')
        ->findOrFail($validated['paket_id']);

    $hargaPerKg = $paket->layanan->harga;

    // Hitung total harga otomatis
    $totalHarga = $hargaPerKg * $validated['berat_aktual'];

    $validated['total_harga'] = $totalHarga;
    $validated['no_transaksi'] = 'TRX-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(5));
    $validated['status_laundry'] = 'Diproses';
    $validated['status_pembayaran'] = 'Belum Lunas';

    Transaksi::create($validated);

    return redirect()
        ->route('transaksi.index')
        ->with('success', 'Transaksi berhasil ditambahkan!');
}

    // Form edit transaksi
    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $pelanggan = Pelanggan::orderBy('nama')->get();
        $paketLaundry = PaketLaundry::with('layanan')
            ->orderBy('nama_paket')
            ->get();

        return view('transaksi.edit', compact(
            'transaksi',
            'pelanggan',
            'paketLaundry'
        ));
    }

    // Update transaksi

public function update(Request $request, $id)
{
    $transaksi = Transaksi::with(['pelanggan', 'paketLaundry'])
        ->findOrFail($id);

    $statusSebelumnya = $transaksi->status_laundry;

    $validated = $request->validate([
        'pelanggan_id' => 'required|exists:pelanggan,pelanggan_id',
        'paket_id' => 'required|exists:paket_laundry,paket_id',
        'email_pelanggan' => 'required|email|max:255',
        'tanggal_masuk' => 'required|date',
        'berat_aktual' => 'required|numeric|min:0.01',
        'total_harga' => 'required|numeric|min:0',
        'status_laundry' => 'required|in:Diproses,Selesai',
        'status_pembayaran' => 'required|in:Belum Lunas,Lunas',
    ]);

    $transaksi->update($validated);

    // Kirim email ketika status berubah menjadi Selesai
    if (
        $statusSebelumnya !== 'Selesai' &&
        $transaksi->status_laundry === 'Selesai'
    ) {
        Notification::route('mail', $transaksi->email_pelanggan)
            ->notify(new LaundrySelesai(
                $transaksi->pelanggan->nama ?? 'Pelanggan',
                $transaksi->no_transaksi,
                $transaksi->paketLaundry->nama_paket ?? '-'
            ));
    }

    return redirect()
        ->route('transaksi.index')
        ->with('success', 'Transaksi berhasil diperbarui!');
}


    // Hapus transaksi
    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}
