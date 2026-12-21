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
    
public function index(Request $request)
{
    $query = Transaksi::with(['pelanggan', 'paketLaundry']);

    // Search berdasarkan nomor transaksi, pelanggan, atau paket
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('no_transaksi', 'like', "%{$search}%")
                ->orWhereHas('pelanggan', function ($pelanggan) use ($search) {
                    $pelanggan->where('nama', 'like', "%{$search}%");
                })
                ->orWhereHas('paketLaundry', function ($paket) use ($search) {
                    $paket->where('nama_paket', 'like', "%{$search}%");
                });
        });
    }

    // Filter berdasarkan status laundry
    if ($request->filled('status')) {
        $query->where('status_laundry', $request->status);
    }

    // Pagination 10 data per halaman
    $transaksi = $query->latest()
        ->paginate(10)
        ->withQueryString();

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

   $hargaPerKg = $paket->harga_paket;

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

    // Menampilkan daftar pesanan milik pelanggan
public function pesananIndex()
{
    $pelanggan = auth()->user()->pelanggan;

    if (!$pelanggan) {
        abort(403, 'Data pelanggan tidak ditemukan.');
    }

    $pesanan = Transaksi::with(['paketLaundry.layanan'])
        ->where('pelanggan_id', $pelanggan->pelanggan_id)
        ->latest()
        ->get();

    return view('pesanan.index', compact('pesanan'));
}

// Menampilkan form pemesanan
public function pesananCreate()
{
    $pelanggan = auth()->user()->pelanggan;

    if (!$pelanggan) {
        abort(403, 'Data pelanggan tidak ditemukan.');
    }

    $paketLaundry = PaketLaundry::with('layanan')
        ->orderBy('nama_paket')
        ->get();

    return view('pesanan.create', compact(
        'pelanggan',
        'paketLaundry'
    ));
}

// Menyimpan pesanan pelanggan

public function pesananStore(Request $request)
{
    $pelanggan = auth()->user()->pelanggan;

    if (!$pelanggan) {
        abort(403, 'Data pelanggan tidak ditemukan.');
    }

    $validated = $request->validate([
        'paket_id' => 'required|exists:paket_laundry,paket_id',
        'berat_aktual' => 'required|numeric|min:0.01',
    ]);

    $paket = PaketLaundry::findOrFail($validated['paket_id']);

    // Periksa batas berat paket
    if ($validated['berat_aktual'] > $paket->berat_kg) {
        return back()
            ->withInput()
            ->withErrors([
                'berat_aktual' => 'Berat cucian melebihi batas paket. Maksimal '
                    . $paket->berat_kg . ' kg.'
            ]);
    }

    // Harga tetap sesuai paket
    Transaksi::create([
        'pelanggan_id' => $pelanggan->pelanggan_id,
        'paket_id' => $paket->paket_id,
        'no_transaksi' => 'TRX-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
        'email_pelanggan' => auth()->user()->email,
        'tanggal_masuk' => now()->toDateString(),
        'berat_aktual' => $validated['berat_aktual'],
        'total_harga' => $paket->harga_paket,
        'status_laundry' => 'Diproses',
        'status_pembayaran' => 'Belum Lunas',
    ]);

    return redirect()
        ->route('pesanan.index')
        ->with('success', 'Pesanan laundry berhasil dibuat!');
}


// Menampilkan detail pesanan pelanggan
public function pesananShow($id)
{
    $pelanggan = auth()->user()->pelanggan;

    if (!$pelanggan) {
        abort(403, 'Data pelanggan tidak ditemukan.');
    }

    $pesanan = Transaksi::with(['paketLaundry.layanan'])
        ->where('pelanggan_id', $pelanggan->pelanggan_id)
        ->findOrFail($id);

    return view('pesanan.show', compact('pesanan'));
}
}
