@extends('layout.guest.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Pesanan Laundry Saya</h3>
            <p class="text-muted">Pantau pesanan laundry kamu di sini.</p>
        </div>

        <a href="{{ route('pesanan.create') }}" class="btn btn-primary">
            + Pesan Laundry
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($pesanan->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <h5>Belum Ada Pesanan</h5>
                <p class="text-muted">
                    Kamu belum memiliki pesanan laundry.
                </p>
                <a href="{{ route('pesanan.create') }}"
                   class="btn btn-primary">
                    Buat Pesanan Sekarang
                </a>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Paket</th>
                            <th>Berat</th>
                            <th>Total Harga</th>
                            <th>Status Laundry</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanan as $item)
                            <tr>
                                <td>{{ $item->no_transaksi }}</td>
                                <td>{{ $item->tanggal_masuk->format('d-m-Y') }}</td>
                                <td>{{ $item->paketLaundry->nama_paket }}</td>
                                <td>{{ $item->berat_aktual }} kg</td>
                                <td>
                                    Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $item->status_laundry }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('pesanan.show', $item->transaksi_id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
