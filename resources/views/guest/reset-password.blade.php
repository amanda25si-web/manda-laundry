
@extends('layout.guest.app')

@section('title', 'Reset Password - Laundry Kita')

@section('content')
<div class="container min-vh-100 d-flex justify-content-center align-items-center py-5">
    <div class="card border-0 shadow rounded-4 p-4"
         style="width: 100%; max-width: 430px;">

        <div class="card-body">

            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary">Reset Password</h3>
                <p class="text-muted mb-0">
                    Silakan masukkan password baru Anda.
                </p>
            </div>

            {{-- Pesan error --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Form reset password --}}
            <form action="{{ route('password.update') }}" method="POST">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ $email ?? old('email') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password Baru
                    </label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password baru"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Password Baru
                    </label>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password baru"
                        required
                    >
                </div>

                <button type="submit"
                        class="btn btn-primary w-100 fw-semibold">
                    Ubah Password
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="text-decoration-none">
                    Kembali ke Login
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
