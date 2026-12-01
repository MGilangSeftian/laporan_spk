
@extends('layouts.auth')

@section('title', 'Register')

@section('content')

<div class="login-container">

    <div class="login-card register-card">

        <div class="login-header">

            <div class="login-logo">
                B-MAX BPS
            </div>

            <h4>Buat Akun Baru</h4>

            <p>
                Daftarkan akun untuk mengakses BPS Maximum Monitoring Sistem.
            </p>

        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST" novalidate>

            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('name') }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    value="{{ old('username') }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Email </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="password"
                        aria-label="Lihat password"
                    >
                        <svg width="20" height="20"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="password_confirmation"
                        aria-label="Lihat konfirmasi password"
                    >
                        <svg width="20" height="20"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login">
                Daftar Sekarang
            </button>

        </form>

        <div class="register-link">
            Sudah memiliki akun?
            <a href="{{ route('login') }}">Login di sini</a>
        </div>

    </div>

</div>

<div class="loading-overlay" id="loadingLogin" role="status" aria-live="polite">
    <div class="loading-box">
        <div class="loading-spinner" aria-hidden="true"></div>
        <h4>Memproses pendaftaran</h4>
        <p>Mohon tunggu, akun Anda sedang dibuat.</p>
    </div>
</div>

@endsection
