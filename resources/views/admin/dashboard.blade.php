@extends('layouts.master')

@section('title', 'Dashboard Admin')

@section('content')

<div class="page-heading">
    <div>
        <h4>Dashboard Admin</h4>
        <p>Selamat datang di Sistem Informasi Laporan SPK.</p>
    </div>
</div>

{{-- Kartu ringkasan --}}
<div class="row g-4">

    <div class="col-md-6 col-xl-3">
        <div class="dashboard-card">
            <div class="card-icon blue">♙</div>
            <div>
                <p>Total Pengguna</p>
                <h3>{{ number_format($totalPengguna, 0, ',', '.') }}</h3>
                <small>Data pengguna sistem</small>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="dashboard-card">
            <div class="card-icon orange">▣</div>
            <div>
                <p>Data Laporan</p>
                <h3>{{ number_format($totalLaporan, 0, ',', '.') }}</h3>
                <small>Total laporan SPK</small>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="dashboard-card">
            <div class="card-icon blue">Rp</div>
            <div>
                <p>Total Nilai SPK</p>
                <h3>{{ number_format($totalNilai, 0, ',', '.') }}</h3>
                <small>Seluruh laporan</small>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="dashboard-card">
            <div class="card-icon orange">!</div>
            <div>
                <p>Melebihi Batas</p>
                <h3 class="{{ $melebihiBatas > 0 ? 'text-danger' : 'text-success' }}">
                    {{ $melebihiBatas }}
                </h3>
                <small>Nama di atas Rp {{ number_format($batas, 0, ',', '.') }}</small>
            </div>
        </div>
    </div>

</div>

<div class="row g-4 mt-1">

    {{-- Total per nama --}}
    <div class="col-lg-6">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">5 Nama Teratas</h5>
                <a href="{{ route('laporan-spk.index') }}" class="small">Lihat semua</a>
            </div>

            @forelse($topNama as $nama => $row)
                @php
                    $persen = min(100, round($row['total'] / $batas * 100));
                    $lebih  = $row['total'] > $batas;
                @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <span class="fw-semibold">{{ $row['nama'] }}</span>
                            <small class="text-muted d-block">
                                {{ $row['kecamatan'] }}
                            </small>
                        </div>
                        <span class="fw-semibold {{ $lebih ? 'text-danger' : 'text-success' }}">
                            Rp {{ number_format($row['total'], 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar {{ $lebih ? 'bg-danger' : 'bg-success' }}"
                             style="width: {{ $persen }}%"></div>
                    </div>
                    <small class="text-muted">{{ $row['jumlah'] }} data &middot; {{ $persen }}% dari batas</small>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada data.</p>
            @endforelse
        </div>
    </div>

    {{-- Total per kegiatan --}}
    <div class="col-lg-6">
        <div class="content-card h-100">
            <h5 class="mb-3">5 Kegiatan Teratas</h5>

            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kegiatan</th>
                            <th class="text-end">Volume</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topKegiatan as $kegiatan => $row)
                            <tr>
                                <td>{{ $row['kegiatan'] }}</td>
                                <td class="text-end">{{ number_format($row['volume'], 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold">
                                    Rp {{ number_format($row['total'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">Belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- Laporan terbaru --}}
<div class="content-card mt-4">
    <h5 class="mb-3">Laporan Terbaru</h5>

    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Kegiatan</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanTerbaru as $l)
                    <tr>
                        <td>{{ $l->nama }}</td>
                        <td>{{ $l->kegiatan }}</td>
                        <td class="text-end fw-semibold">
                            Rp {{ number_format($l->volume * $l->harga_satuan, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada laporan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection