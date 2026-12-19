
@extends('layouts.admin.app')

@section('title', 'Data Transaksi | Laundry Kita')

@section('content')

<div class="container-fluid px-3 px-lg-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <p class="text-muted mb-1">Manajemen Laundry</p>
            <h1 class="h3 fw-bold mb-1">Data Transaksi</h1>
            <p class="text-muted mb-0">
                Kelola transaksi laundry pelanggan.
            </p>
        </div>

        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Transaksi
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="panel mt-3">
        <div class="panel-header">
            <h2 class="h5 mb-0">Daftar Transaksi</h2>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Paket Laundry</th>
                        <th>Tanggal Masuk</th>
                        <th>Total Harga</th>
                        <th>Status Laundry</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transaksi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->no_transaksi }}</td>
                            <td>{{ $item->pelanggan->nama ?? '-' }}</td>
                            <td>{{ $item->paketLaundry->nama_paket ?? '-' }}</td>
                            <td>{{ $item->tanggal_masuk->format('d-m-Y') }}</td>
                            <td>
                                Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge {{ $item->status_laundry == 'Selesai' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $item->status_laundry }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $item->status_pembayaran == 'Lunas' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $item->status_pembayaran }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('transaksi.edit', $item->transaksi_id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('transaksi.destroy', $item->transaksi_id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                Belum ada transaksi laundry.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
