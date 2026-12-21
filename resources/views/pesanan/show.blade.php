
@extends('layout.guest.app')

@section('title', 'Detail Pesanan - Laundry Kita')

@section('content')

<section class="py-5" style="padding-top: 160px !important; padding-bottom: 60px;">
    <div class="container py-4">

        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">

                {{-- Judul halaman --}}
                <div class="mb-4">
                    <a href="{{ route('pesanan.index') }}"
                       class="text-decoration-none text-muted">
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali ke Pesanan
                    </a>

                    <h2 class="fw-bold mt-3 mb-1">
                        Detail Pesanan
                    </h2>

                    <p class="text-muted mb-0">
                        Informasi lengkap transaksi laundry kamu.
                    </p>
                </div>

                {{-- Kartu detail --}}
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    {{-- Header kartu --}}
                    <div class="card-header bg-primary text-white p-4 border-0">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                            <div>
                                <small class="text-white-50">
                                    Nomor Transaksi
                                </small>

                                <h5 class="fw-bold mb-0 mt-1">
                                    {{ $pesanan->no_transaksi }}
                                </h5>
                            </div>

                            <span class="badge bg-white text-primary px-3 py-2">
                                {{ $pesanan->status_laundry }}
                            </span>

                        </div>
                    </div>

                    <div class="card-body p-4 p-md-5">

                        {{-- Informasi pelanggan --}}
                        <h5 class="fw-bold mb-3">
                            Informasi Pesanan
                        </h5>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3 h-100">
                                    <small class="text-muted d-block mb-1">
                                        Nama Paket
                                    </small>
                                    <strong>
                                        {{ $pesanan->paketLaundry->nama_paket }}
                                    </strong>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3 h-100">
                                    <small class="text-muted d-block mb-1">
                                        Jenis Layanan
                                    </small>
                                    <strong>
                                        {{ $pesanan->paketLaundry->layanan->nama_layanan }}
                                    </strong>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3 h-100">
                                    <small class="text-muted d-block mb-1">
                                        Berat Cucian
                                    </small>
                                    <strong>
                                        {{ number_format($pesanan->berat_aktual, 2, ',', '.') }} kg
                                    </strong>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3 h-100">
                                    <small class="text-muted d-block mb-1">
                                        Tanggal Masuk
                                    </small>
                                    <strong>
                                        {{ \Carbon\Carbon::parse($pesanan->tanggal_masuk)->format('d F Y') }}
                                    </strong>
                                </div>
                            </div>

                        </div>

                        <hr class="my-4">

                        {{-- Informasi pembayaran --}}
                        <h5 class="fw-bold mb-3">
                            Informasi Pembayaran
                        </h5>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Total Harga</span>

                            <h4 class="fw-bold text-primary mb-0">
                                Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </h4>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Status Laundry</span>

                            <span class="badge bg-info text-dark px-3 py-2">
                                {{ $pesanan->status_laundry }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Status Pembayaran</span>

                            <span class="badge {{ $pesanan->status_pembayaran == 'Lunas' ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-2">
                                {{ $pesanan->status_pembayaran }}
                            </span>
                        </div>

                        <hr class="my-4">

                        {{-- Tombol --}}
                        <div class="d-flex flex-wrap gap-2 justify-content-between">
                            <a href="{{ route('pesanan.index') }}"
                               class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left me-1"></i>
                                Kembali
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection
