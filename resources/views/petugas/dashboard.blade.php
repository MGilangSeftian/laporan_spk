
@extends('layouts.master')

@section('title', 'Dashboard Petugas')

@section('content')

<div class="page-heading">
    <div>
        <h4>Dashboard Petugas</h4>
        <p>Selamat datang di Sistem Informasi laporan SPK.</p>
    </div>
</div>

<div class="content-card">

    <div class="welcome-icon">
        SPK
    </div>

    <h4>Selamat Datang, {{ auth()->user()->name }}</h4>

    <p>
        Anda berhasil masuk sebagai Petugas laporan SPK.
        Silakan gunakan sistem sesuai hak akses yang diberikan.
    </p>

</div>

@endsection
