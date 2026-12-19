<section class="py-5 bg-white" id="paket-laundry">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 fw-bold mb-1">Paket Laundry</h2>
                <p class="text-muted mb-0">
                    Paket hemat dengan layanan terbaik untuk pakaian Anda.
                </p>
            </div>
        </div>

        <div class="row g-3">
            @forelse ($paketGuest as $item)

                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card h-100 border rounded-3 shadow-sm">
                        <div class="card-body p-3">
                            <div class="row g-3 align-items-center">

                                {{-- Gambar Paket --}}
                                <div class="col-5">
                                    @if ($item->gambar->isNotEmpty())

                                        @if ($item->gambar->count() > 1)
                                            <div id="carouselPaket{{ $item->paket_id }}"
                                                 class="carousel slide"
                                                 data-bs-ride="false">

                                                <div class="carousel-inner rounded-3">
                                                    @foreach ($item->gambar as $index => $gambar)
                                                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                                            <img
                                                                src="{{ asset('storage/' . $gambar->gambar) }}"
                                                                alt="Gambar {{ $item->nama_paket }}"
                                                                class="d-block w-100 rounded-3"
                                                                style="height: 125px; object-fit: cover;">
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <button class="carousel-control-prev"
                                                        type="button"
                                                        data-bs-target="#carouselPaket{{ $item->paket_id }}"
                                                        data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon"
                                                          aria-hidden="true"></span>
                                                    <span class="visually-hidden">Sebelumnya</span>
                                                </button>

                                                <button class="carousel-control-next"
                                                        type="button"
                                                        data-bs-target="#carouselPaket{{ $item->paket_id }}"
                                                        data-bs-slide="next">
                                                    <span class="carousel-control-next-icon"
                                                          aria-hidden="true"></span>
                                                    <span class="visually-hidden">Berikutnya</span>
                                                </button>
                                            </div>

                                        @else
                                            <img
                                                src="{{ asset('storage/' . $item->gambar->first()->gambar) }}"
                                                alt="Paket {{ $item->nama_paket }}"
                                                class="img-fluid rounded-3 w-100"
                                                style="height: 125px; object-fit: cover;">
                                        @endif

                                    @else
                                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center"
                                             style="height: 125px;">
                                            <span class="text-muted small">Belum ada gambar</span>
                                        </div>
                                    @endif
                                </div>

                                {{-- Informasi Paket --}}
                                <div class="col-7">
                                    <span class="badge rounded-pill mb-2"
                                          style="background-color: #f3e2d5; color: #956746;">
                                        Paket Laundry
                                    </span>

                                    <h3 class="h6 fw-bold mb-2">
                                        {{ $item->nama_paket }}
                                    </h3>

                                    <p class="small text-muted mb-1">
                                        {{ $item->layanan->nama_layanan ?? '-' }}
                                        {{ rtrim(rtrim(number_format($item->berat_kg, 2, '.', ''), '0'), '.') }} kg
                                    </p>

                                    <p class="small text-muted mb-2">
                                        {{ $item->deskripsi ?? '-' }}
                                    </p>

                                    <div class="fw-bold mb-2" style="color: #a77b57;">
                                       Rp {{ number_format($item->harga_paket, 0, ',', '.') }}
                                    </div>

                                    <a href="{{ url('/home') }}#contact-us"
                                       class="btn btn-sm rounded-pill text-white px-3"
                                       style="background-color: #a77b57;">
                                        Pilih Paket
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center">
                        Belum ada paket laundry.
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</section>
