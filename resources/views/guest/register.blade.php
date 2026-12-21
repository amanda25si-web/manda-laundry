
@extends('layout.guest.app')

@section('title', 'Registrasi - Laundry Kita')

@section('content')

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-lg-5 col-md-7">

                <div class="card border-0 shadow rounded-4">
                    <div class="card-body p-4 p-md-5">

                        <div class="text-center mb-4">
                            <img
                                src="{{ asset('assets-guest/img/logo.png') }}"
                                alt="Logo Laundry Kita"
                                style="width: 85px; height: 85px; object-fit: contain;"
                            >

                            <h3 class="fw-bold mt-3">Buat Akun Baru</h3>
                            <p class="text-muted">
                                Daftar sebagai pelanggan Laundry Kita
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

                        <form action="{{ route('auth.register') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Lengkap</label>
                                <input
                                    type="text"
                                    name="name"
                                    class="form-control rounded-3"
                                    placeholder="Masukkan nama lengkap"
                                    value="{{ old('name') }}"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-control rounded-3"
                                    placeholder="Masukkan email"
                                    value="{{ old('email') }}"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nomor HP</label>
                                <input
                                    type="text"
                                    name="no_hp"
                                    class="form-control rounded-3"
                                    placeholder="Masukkan nomor HP"
                                    value="{{ old('no_hp') }}"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Alamat</label>
                                <textarea
                                    name="alamat"
                                    class="form-control rounded-3"
                                    rows="3"
                                    placeholder="Masukkan alamat lengkap"
                                    required
                                >{{ old('alamat') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <input
                                    type="password"
                                    name="password"
                                    class="form-control rounded-3"
                                    placeholder="Minimal 8 karakter"
                                    required
                                >
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Konfirmasi Password</label>
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    class="form-control rounded-3"
                                    placeholder="Ulangi password"
                                    required
                                >
                            </div>

                            <button type="submit"
                                class="btn btn-primary w-100 rounded-3 py-2 fw-semibold">
                                Daftar Sekarang
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted">Sudah punya akun?</span>
                            <a href="{{ route('login') }}"
                               class="text-primary fw-semibold text-decoration-none">
                                Login
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
