
@extends('layout.guest.app')

@section('title', 'Pesan Laundry - Laundry Kita')

@section('content')

<div class="py-7 py-sm-8 py-xl-9"
     style="background-color: #e1f2fc; min-height: 100vh;">

    <div class="container">

        <!-- Judul Halaman -->
        <div class="mx-auto text-center mb-5"
             style="max-width: 650px;">

            <h2 class="text-primary-emphasis fw-semibold fs-5">
                Pemesanan Laundry
            </h2>

            <h1 class="mt-2 fw-bold text-body-emphasis">
                Pesan Laundry Sekarang
            </h1>

            <p class="text-body-secondary mt-3">
                Pilih paket laundry sesuai kebutuhan Anda
                dan nikmati layanan Laundry Kita.
            </p>

        </div>

        <!-- Form Pemesanan -->
        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body p-4 p-md-5">

                        <!-- Notifikasi Error -->
                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3">
                                <strong>Pesanan belum dapat diproses.</strong>

                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('pesanan.store') }}"
                              method="POST">

                            @csrf

                            <!-- Informasi Pelanggan -->
                            <h5 class="fw-bold mb-4 text-primary-emphasis">
                                Informasi Pelanggan
                            </h5>

                            <div class="mb-3">

                                <label class="form-label">
                                    Nama Pelanggan
                                </label>

                                <input type="text"
                                       class="form-control"
                                       value="{{ $pelanggan->nama }}"
                                       readonly>

                            </div>

                            <div class="mb-4">

                                <label class="form-label">
                                    Email
                                </label>

                                <input type="email"
                                       class="form-control"
                                       value="{{ auth()->user()->email }}"
                                       readonly>

                            </div>

                            <hr class="my-4">

                            <!-- Detail Pesanan -->
                            <h5 class="fw-bold mb-4 text-primary-emphasis">
                                Detail Pesanan
                            </h5>

                            <!-- Pilih Paket -->
                            <div class="mb-3">

                                <label for="paket_id"
                                       class="form-label">
                                    Pilih Paket Laundry
                                </label>

                                <select name="paket_id"
                                        id="paket_id"
                                        class="form-select @error('paket_id') is-invalid @enderror"
                                        required>

                                    <option value="">
                                        -- Pilih Paket Laundry --
                                    </option>

                                    @foreach ($paketLaundry as $paket)

                                        <option
                                            value="{{ $paket->paket_id }}"
                                            data-harga="{{ $paket->harga_paket }}"
                                            data-berat="{{ $paket->berat_kg }}"
                                            {{ old('paket_id') == $paket->paket_id ? 'selected' : '' }}>

                                            {{ $paket->nama_paket }}
                                            - Maks. {{ $paket->berat_kg }} kg
                                            (Rp{{ number_format($paket->harga_paket, 0, ',', '.') }})

                                        </option>

                                    @endforeach

                                </select>

                                @error('paket_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <!-- Berat Cucian -->
                            <div class="mb-3">

                                <label for="berat_aktual"
                                       class="form-label">
                                    Perkiraan Berat Cucian (kg)
                                </label>

                                <input type="number"
                                       name="berat_aktual"
                                       id="berat_aktual"
                                       class="form-control @error('berat_aktual') is-invalid @enderror"
                                       placeholder="Masukkan berat cucian"
                                       min="0.01"
                                       step="0.01"
                                       value="{{ old('berat_aktual') }}"
                                       required>

                                @error('berat_aktual')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <small class="text-muted d-block mt-2"
                                       id="infoBerat">
                                    Pilih paket untuk melihat batas maksimal berat.
                                </small>

                            </div>

                            <!-- Informasi Harga -->
                            <div class="rounded-3 p-3 mt-4"
                                 style="background-color: #e1f2fc;">

                                <div class="d-flex justify-content-between mb-2">

                                    <span class="text-muted">
                                        Batas Maksimal Berat
                                    </span>

                                    <strong id="batasBerat">
                                        -
                                    </strong>

                                </div>

                                <div class="d-flex justify-content-between mb-2">

                                    <span class="text-muted">
                                        Harga Paket
                                    </span>

                                    <strong id="hargaPaket">
                                        Rp0
                                    </strong>

                                </div>

                                <hr>

                                <div class="d-flex justify-content-between align-items-center">

                                    <span class="fw-semibold">
                                        Total Pembayaran
                                    </span>

                                    <strong class="text-primary fs-5"
                                            id="totalHarga">
                                        Rp0
                                    </strong>

                                </div>

                                <small class="text-muted d-block mt-3">
                                    Harga tetap sesuai paket yang dipilih
                                    selama berat cucian tidak melebihi batas
                                    maksimal paket.
                                </small>

                            </div>

                            <!-- Tombol -->
                            <div class="d-flex flex-column flex-md-row gap-3 mt-4">

                                <a href="{{ route('pesanan.index') }}"
                                   class="btn btn-outline-secondary btn-lg flex-fill">

                                    Kembali

                                </a>

                                <button type="submit"
                                        class="btn btn-primary btn-lg text-white fw-semibold flex-fill">

                                    Kirim Pesanan

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Perhitungan dan Batas Paket -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const paket = document.getElementById('paket_id');
    const berat = document.getElementById('berat_aktual');

    const batasBerat = document.getElementById('batasBerat');
    const hargaPaket = document.getElementById('hargaPaket');
    const totalHarga = document.getElementById('totalHarga');
    const infoBerat = document.getElementById('infoBerat');

    function formatRupiah(angka) {
        return 'Rp' + angka.toLocaleString('id-ID');
    }

    function updatePaket() {

        const selected = paket.options[paket.selectedIndex];

        const harga = parseFloat(selected.dataset.harga) || 0;
        const maksimal = parseFloat(selected.dataset.berat) || 0;

        if (!paket.value) {

            batasBerat.textContent = '-';
            hargaPaket.textContent = 'Rp0';
            totalHarga.textContent = 'Rp0';

            berat.removeAttribute('max');

            infoBerat.textContent =
                'Pilih paket untuk melihat batas maksimal berat.';

            return;
        }

        // Menampilkan batas berat
        batasBerat.textContent = maksimal + ' kg';

        // Menampilkan harga tetap paket
        hargaPaket.textContent = formatRupiah(harga);
        totalHarga.textContent = formatRupiah(harga);

        // Membatasi input berat sesuai paket
        berat.max = maksimal;

        infoBerat.textContent =
            'Berat cucian maksimal untuk paket ini adalah ' +
            maksimal + ' kg.';

        // Memeriksa berat yang dimasukkan
        if (parseFloat(berat.value) > maksimal) {

            infoBerat.textContent =
                'Berat cucian melebihi batas maksimal ' +
                maksimal + ' kg.';

            infoBerat.classList.add('text-danger');

        } else {

            infoBerat.classList.remove('text-danger');

        }
    }

    paket.addEventListener('change', updatePaket);
    berat.addEventListener('input', updatePaket);

    updatePaket();

});
</script>

@endsection
