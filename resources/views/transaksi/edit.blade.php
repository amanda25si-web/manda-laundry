
@extends('layouts.admin.app')

@section('title', 'Edit Transaksi | Laundry Kita')

@section('content')

<div class="container-fluid px-3 px-lg-4 py-4">

    <div class="mb-4">
        <p class="text-muted mb-1">Manajemen Laundry</p>
        <h1 class="h3 fw-bold">Edit Transaksi</h1>
        <p class="text-muted">
            Perbarui informasi transaksi laundry pelanggan.
        </p>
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
            <h2 class="h5 mb-0">
                Transaksi {{ $transaksi->no_transaksi }}
            </h2>
        </div>

        <div class="p-4">

            <form action="{{ route('transaksi.update', $transaksi->transaksi_id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Pilih Pelanggan</label>
                        <select name="pelanggan_id" class="form-select" required>
                            @foreach ($pelanggan as $item)
                                <option value="{{ $item->pelanggan_id }}"
                                    {{ old('pelanggan_id', $transaksi->pelanggan_id) == $item->pelanggan_id ? 'selected' : '' }}>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Pelanggan</label>
                        <input type="email"
                               name="email_pelanggan"
                               class="form-control"
                               value="{{ old('email_pelanggan', $transaksi->email_pelanggan) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Paket Laundry</label>
                        <select name="paket_id" class="form-select" required>
                            @foreach ($paketLaundry as $item)
                                <option value="{{ $item->paket_id }}"
                                    {{ old('paket_id', $transaksi->paket_id) == $item->paket_id ? 'selected' : '' }}>
                                    {{ $item->nama_paket }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date"
                               name="tanggal_masuk"
                               class="form-control"
                               value="{{ old('tanggal_masuk', $transaksi->tanggal_masuk->format('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Berat Aktual (Kg)</label>
                        <input type="number"
                               name="berat_aktual"
                               class="form-control"
                               step="0.01"
                               min="0.01"
                               value="{{ old('berat_aktual', $transaksi->berat_aktual) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Total Harga (Rp)</label>
                        <input type="number"
                               name="total_harga"
                               class="form-control"
                               min="0"
                               value="{{ old('total_harga', $transaksi->total_harga) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status Laundry</label>
                        <select name="status_laundry" class="form-select" required>
                            <option value="Diproses"
                                {{ old('status_laundry', $transaksi->status_laundry) == 'Diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>
                            <option value="Selesai"
                                {{ old('status_laundry', $transaksi->status_laundry) == 'Selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status Pembayaran</label>
                        <select name="status_pembayaran" class="form-select" required>
                            <option value="Belum Lunas"
                                {{ old('status_pembayaran', $transaksi->status_pembayaran) == 'Belum Lunas' ? 'selected' : '' }}>
                                Belum Lunas
                            </option>
                            <option value="Lunas"
                                {{ old('status_pembayaran', $transaksi->status_pembayaran) == 'Lunas' ? 'selected' : '' }}>
                                Lunas
                            </option>
                        </select>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>

                    <a href="{{ route('transaksi.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
