
@extends('layouts.admin.app')

@section('title', 'Tambah Transaksi | Laundry Kita')

@section('content')

<div class="container-fluid px-3 px-lg-4 py-4">

    <div class="mb-4">
        <p class="text-muted mb-1">Manajemen Laundry</p>
        <h1 class="h3 fw-bold">Tambah Transaksi</h1>
        <p class="text-muted">Masukkan data transaksi laundry pelanggan.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="panel">
        <div class="panel-header">
            <h2 class="h5 mb-0">Form Transaksi Laundry</h2>
        </div>

        <div class="p-4">
            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Pilih Pelanggan</label>
                        <select name="pelanggan_id" class="form-select" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($pelanggan as $item)
                                <option value="{{ $item->pelanggan_id }}"
                                    {{ old('pelanggan_id') == $item->pelanggan_id ? 'selected' : '' }}>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Pelanggan</label>
                        <input type="email" name="email_pelanggan"
                            class="form-control"
                            value="{{ old('email_pelanggan') }}"
                            placeholder="contoh@gmail.com" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Paket Laundry</label>
                        <select name="paket_id" id="paket_id"
                            class="form-select" required>
                            <option value="">-- Pilih Paket Laundry --</option>
                            @foreach ($paketLaundry as $item)
                                <option value="{{ $item->paket_id }}"
                                    data-harga="{{ $item->layanan->harga ?? 0 }}"
                                    {{ old('paket_id') == $item->paket_id ? 'selected' : '' }}>
                                    {{ $item->nama_paket }}
                                    - Rp{{ number_format($item->layanan->harga ?? 0, 0, ',', '.') }}/kg
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk"
                            class="form-control"
                            value="{{ old('tanggal_masuk', date('Y-m-d')) }}"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Berat Aktual (Kg)</label>
                        <input type="number" name="berat_aktual"
                            id="berat_aktual"
                            class="form-control"
                            step="0.01" min="0.01"
                            value="{{ old('berat_aktual') }}"
                            placeholder="Contoh: 3.5" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Total Harga (Rp)</label>
                        <input type="text" id="total_harga"
                            class="form-control"
                            value="0" readonly>
                        <small class="text-muted">
                            Total dihitung otomatis berdasarkan harga layanan dan berat.
                        </small>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Transaksi
                    </button>

                    <a href="{{ route('transaksi.index') }}"
                        class="btn btn-secondary">Kembali</a>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const paket = document.getElementById('paket_id');
    const berat = document.getElementById('berat_aktual');
    const total = document.getElementById('total_harga');

    function hitungTotal() {
        const harga = Number(paket.selectedOptions[0]?.dataset.harga || 0);
        const jumlahBerat = Number(berat.value || 0);
        const hasil = harga * jumlahBerat;

        total.value = 'Rp' + hasil.toLocaleString('id-ID');
    }

    paket.addEventListener('change', hitungTotal);
    berat.addEventListener('input', hitungTotal);

    hitungTotal();
});
</script>

@endsection
