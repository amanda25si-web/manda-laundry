
@extends('layout.guest.app')

@section('title', 'Login - Laundry Kita')

@section('content')
<div class="container min-vh-100 d-flex justify-content-center align-items-center py-5">
    <div class="card border-0 shadow rounded-4 p-4"
         style="width: 100%; max-width: 430px;">

        <div class="card-body">

            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary">Laundry Kita</h3>
                <p class="text-muted mb-0">
                    Silakan login ke akun Anda
                </p>
            </div>

            {{-- Pesan berhasil --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pesan error --}}
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Form login --}}
            <form action="{{ route('auth.login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input
                            type="checkbox"
                            name="remember"
                            id="remember"
                            class="form-check-input"
                            value="1"
                        >
                        <label for="remember" class="form-check-label">
                            Ingat saya
                        </label>
                    </div>

                    <a href="{{ route('password.request') }}"
                       class="text-decoration-none small">
                        Lupa Password?
                    </a>
                </div>

                <button type="submit"
                        class="btn btn-primary w-100 fw-semibold">
                    Login
                </button>
            </form>

            {{-- Login With Google --}}
                <div class="text-center my-3">
                    <span class="text-muted">atau</span>
                </div>

                <a href="{{ route('google.redirect') }}"
                    class="btn btn-secondary w-100">
                        <i class="fab fa-google me-2"></i>
                        Login With Google
                    </a>

            {{-- Registrasi --}}
            <div class="text-center mt-4">
                <span class="text-muted">Belum punya akun?</span>
                <a href="{{ route('register') }}"
                   class="text-decoration-none fw-semibold">
                    Daftar sekarang
                </a>
            </div>

            {{-- Kembali ke beranda --}}
            <div class="text-center mt-3">
                <a href="{{ url('/home') }}"
                   class="text-decoration-none">
                    Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
