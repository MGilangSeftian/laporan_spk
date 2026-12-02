
@extends('layouts.master')

@section('title', 'Dashboard Petugas')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Dashboard Petugas</h4>
            <p class="text-muted mb-0">
                Selamat datang di B-MAX.
            </p>
        </div>

        <a href="{{ route('laporan-spk.index') }}" class="btn btn-primary px-3">
            <i class="bi bi-journal-plus me-2"></i>
            Kelola Laporan B-MAX
        </a>
    </div>

    {{-- KARTU STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-4">
            <div class="content-card h-100 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Total Laporan SPK</p>
                        <h3 class="fw-bold mb-1">
                            {{ number_format($totalLaporan, 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">Jumlah laporan tercatat</small>
                    </div>
                    <div class="rounded-3 bg-primary bg-opacity-10 p-3">
                        <i class="bi bi-file-earmark-text text-primary fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="content-card h-100 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Total Nilai SPK</p>
                        <h3 class="fw-bold mb-1">
                            Rp {{ number_format($totalNilai, 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">Akumulasi seluruh laporan</small>
                    </div>
                    <div class="rounded-3 bg-success bg-opacity-10 p-3">
                        <i class="bi bi-wallet2 text-success fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="content-card h-100 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2">Melebihi Batas Maksimal</p>
                        <h3 class="fw-bold mb-1 {{ $melebihiBatas > 0 ? 'text-danger' : 'text-success' }}">
                            {{ number_format($melebihiBatas, 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">
                            Kelompok nama dan kecamatan
                        </small>
                    </div>
                    <div class="rounded-3 bg-danger bg-opacity-10 p-3">
                        <i class="bi bi-exclamation-triangle text-danger fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- MONITORING BATAS MAKSIMAL --}}
    <div class="content-card border-0 shadow-sm mb-4">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Maxsimum Monitoring Sistem</h5>
                <small class="text-muted">
                    Pemantauan penggunaan biaya berdasarkan nama dan kecamatan.
                </small>
            </div>

            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                Batas Rp {{ number_format($batas, 0, ',', '.') }}
            </span>
        </div>

        @forelse($topNama as $nama => $row)

            @php
                $persen = $batas > 0
                    ? round(($row['total'] / $batas) * 100)
                    : 0;

                $persenBar = min(100, $persen);
                $lebih = $row['total'] > $batas;
                $mendekati = !$lebih && $persen >= 80;

                $warna = $lebih
                    ? 'bg-danger'
                    : ($mendekati ? 'bg-warning' : 'bg-success');

                $status = $lebih
                    ? 'Melebihi batas'
                    : ($mendekati ? 'Mendekati batas' : 'Aman');
            @endphp

            <div class="mb-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">

                    <div>
                        <div class="fw-semibold">{{ $row['nama'] }}</div>
                        <small class="text-muted">
                            <i class="bi bi-geo-alt me-1"></i>
                            {{ $row['kecamatan'] }}
                        </small>
                    </div>

                    <div class="text-end">
                        <div class="fw-bold {{ $lebih ? 'text-danger' : ($mendekati ? 'text-warning' : 'text-success') }}">
                            Rp {{ number_format($row['total'], 0, ',', '.') }}
                        </div>
                        <small class="text-muted">
                            {{ $persen }}% dari batas
                        </small>
                    </div>

                </div>

                <div class="progress rounded-pill" style="height: 10px;">
                    <div class="progress-bar {{ $warna }}"
                         role="progressbar"
                         style="width: {{ $persenBar }}%">
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-2">
                    <small class="text-muted">
                        {{ $row['jumlah'] }} laporan
                    </small>

                    <small class="{{ $lebih ? 'text-danger' : ($mendekati ? 'text-warning' : 'text-success') }} fw-semibold">
                        {{ $status }}
                    </small>
                </div>

            </div>

        @empty

            <div class="text-center py-4">
                <i class="bi bi-clipboard-data text-muted fs-1"></i>
                <p class="text-muted mt-2 mb-0">
                    Belum ada data laporan SPK.
                </p>
            </div>

        @endforelse

        <div class="d-flex flex-wrap gap-3 pt-2 border-top">
            <small class="text-success">
                <i class="bi bi-circle-fill me-1"></i> Aman
            </small>
            <small class="text-warning">
                <i class="bi bi-circle-fill me-1"></i> Mendekati batas (80% atau lebih)
            </small>
            <small class="text-danger">
                <i class="bi bi-circle-fill me-1"></i> Melebihi batas
            </small>
        </div>

    </div>

    {{-- LAPORAN TERBARU --}}
    <div class="content-card border-0 shadow-sm">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Laporan SPK Terbaru</h5>
                <small class="text-muted">
                    Lima laporan terakhir yang tercatat.
                </small>
            </div>

            <a href="{{ route('laporan-spk.index') }}"
               class="btn btn-outline-primary btn-sm">
                Lihat Semua
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Kecamatan</th>
                        <th>Kegiatan</th>
                        <th class="text-center">Volume</th>
                        <th class="text-end">Total Biaya</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($laporanTerbaru as $l)

                        <tr>
                            <td class="fw-semibold">
                                {{ $l->nama }}
                            </td>

                            <td>
                                {{ $l->kecamatan }}
                            </td>

                            <td>
                                {{ $l->kegiatan }}
                            </td>

                            <td class="text-center">
                                {{ number_format($l->volume, 0, ',', '.') }}
                            </td>

                            <td class="text-end fw-semibold">
                                Rp {{ number_format($l->volume * $l->harga_satuan, 0, ',', '.') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada laporan SPK.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection
