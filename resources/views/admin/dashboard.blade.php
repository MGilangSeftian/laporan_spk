
@extends('layouts.master')

@section('title', 'Dashboard Admin')

@section('content')

<div class="page-heading">
    <div>
        <h4>Dashboard Admin</h4>
        <p>Selamat datang di Sistem Informasi Laporan SPK.</p>
    </div>
</div>

<div class="row g-4">

    <div class="col-md-6 col-xl-4">
        <div class="dashboard-card">
            <div class="card-icon blue">♙</div>

            <div>
                <p>Total Pengguna</p>
                <h3>0</h3>
                <small>Data pengguna sistem</small>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="dashboard-card">
            <div class="card-icon orange">▣</div>

            <div>
                <p>Data Laporan</p>
                <h3>0</h3>
                <small>Total laporan</small>
            </div>
        </div>
    </div>

</div>

<div class="content-card mt-4">

    <h5>Selamat Datang, {{ auth()->user()->name }}</h5>

    <p>
        Anda berhasil masuk sebagai Administrator.
        Silakan gunakan menu di sebelah kiri untuk mengelola sistem.
    </p>

</div>

@endsection
