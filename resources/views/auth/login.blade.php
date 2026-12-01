@extends('layouts.auth')

@section('title', 'Login')

@section('content')

<div class="login-container">

    <div class="login-card">

        <div class="login-header">

            <div class="login-logo">
                B-MAX BPS
            </div>

            <h4>BPS Maxsimum Monitoring Sistem</h4>

            <p>
                Silakan login untuk melanjutkan
            </p>

        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    value="{{ old('username') }}"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        aria-label="Lihat password"
                        title="Lihat password"
                    >
                        <svg width="20" height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>

                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login">
                Login
            </button>

        </form>

        <div class="register-link">
            Belum memiliki akun?
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>

        <div class="login-footer">
            Sistem Monitoring Biaya Maksimal
        </div>

    </div>

</div>


<div class="loading-overlay" id="loadingLogin" role="status" aria-live="polite">
    <div class="loading-box">
        <div class="loading-spinner" aria-hidden="true"></div>
        <h4>Memproses login</h4>
        <p>Mohon tunggu, Anda sedang diarahkan ke sistem.</p>
    </div>
</div>

@endsection
