
@extends('layout.guest.app')

@section('title', 'Profil Saya - Laundry Kita')

@section('content')

<div class="container py-5" style="padding-top: 160px !important;">

    <!-- Judul Halaman -->
    <div class="mb-4">
        <h2 class="fw-bold text-body-emphasis">Pengaturan Profil</h2>
        <p class="text-secondary">
            Kelola informasi akun dan foto profil Laundry Kita.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="row g-4">

        <!-- Kartu Informasi Pengguna -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center p-4">

                    <div class="mb-3">
                        @if (auth()->user()->foto_profil)
                            <img
                                src="{{ asset('storage/' . auth()->user()->foto_profil) }}"
                                alt="Foto Profil"
                                width="140"
                                height="140"
                                class="rounded-circle border border-3 shadow-sm"
                                style="object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-light border d-inline-flex
                                justify-content-center align-items-center shadow-sm"
                                style="width: 140px; height: 140px;">
                                <i class="bi bi-person-fill text-secondary"
                                    style="font-size: 75px;"></i>
                            </div>
                        @endif
                    </div>

                    <h4 class="fw-bold mb-1">
                        {{ auth()->user()->name }}
                    </h4>

                    <p class="text-secondary mb-3">
                        {{ auth()->user()->email }}
                    </p>

                    <span class="badge rounded-pill px-3 py-2"
                        style="background-color: #fff0e5; color: #e96816;">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>

                    <hr class="my-4">

                    <div class="text-start">
                        <p class="text-secondary small mb-1">
                            <i class="bi bi-person me-2"></i>Nama Pengguna
                        </p>
                        <p class="fw-semibold mb-3">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-secondary small mb-1">
                            <i class="bi bi-envelope me-2"></i>Email
                        </p>
                        <p class="fw-semibold mb-3">
                            {{ auth()->user()->email }}
                        </p>

                        <p class="text-secondary small mb-1">
                            <i class="bi bi-shield-check me-2"></i>Role Akun
                        </p>
                        <p class="fw-semibold mb-0">
                            {{ ucfirst(auth()->user()->role) }}
                        </p>
                    </div>

                </div>
            </div>
        </div>

        <!-- Form Upload Foto -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 p-md-5">

                    <div class="mb-4">
                        <h4 class="fw-bold">Foto Profil</h4>
                        <p class="text-secondary">
                            Gunakan foto profil agar akunmu lebih mudah dikenali.
                        </p>
                    </div>

                    <form action="{{ route('profile.update') }}"
                        method="POST" enctype="multipart/form-data">

                        @csrf

                        <div class="border rounded-4 p-4 text-center mb-4"
                            style="border-style: dashed !important; background-color: #f5fbff;">

                            <i class="bi bi-cloud-arrow-up"
                                style="font-size: 55px; color: #e96816;"></i>

                            <h5 class="fw-semibold mt-2">
                                Unggah Foto Profil
                            </h5>

                            <p class="text-secondary small">
                                Pilih gambar dari perangkat kamu.
                            </p>

                            <input
                                type="file"
                                name="foto_profil"
                                id="foto_profil"
                                class="form-control mt-3"
                                accept=".jpg,.jpeg,.png"
                                required>

                            <small class="text-secondary d-block mt-2">
                                Format JPG, JPEG, PNG. Maksimal 2 MB.
                            </small>
                        </div>

                        @error('foto_profil')
                            <div class="text-danger small mb-3">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                            <a href="{{ url('/home') }}"
                                class="btn btn-light border rounded-3 px-4">
                                <i class="bi bi-arrow-left me-1"></i>
                                Kembali
                            </a>

                            <button type="submit"
                                class="btn text-white rounded-3 px-4"
                                style="background-color: #e96816;">
                                <i class="bi bi-check-circle me-1"></i>
                                Simpan Foto
                            </button>

                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection
