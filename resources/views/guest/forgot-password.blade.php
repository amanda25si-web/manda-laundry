
@extends('layout.guest.app')

@section('title', 'Lupa Password - Laundry Kita')

@section('content')
<div class="container min-vh-100 d-flex justify-content-center align-items-center py-5">
    <div class="card border-0 shadow rounded-4 p-4"
         style="width: 100%; max-width: 430px;">
        <div class="card-body">

            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary">Lupa Password</h3>
                <p class="text-muted">
                    Masukkan email Anda untuk menerima link reset password.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email terdaftar"
                           required>
                </div>

                <button type="submit"
                        class="btn btn-primary w-100 fw-semibold">
                    Kirim Link Reset Password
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
