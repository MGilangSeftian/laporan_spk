@extends('layouts.master')

@section('title', 'Rekap SPK Berdasarkan Kegiatan')

@section('content')
<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Rekap SPK Berdasarkan Kegiatan</h4>
            <p class="text-muted mb-0">
                Rekap data laporan SPK berdasarkan kegiatan.
            </p>
        </div>

        <a href="{{ route('laporan-spk.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Filter Kegiatan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('laporan-spk.rekap-kegiatan') }}"
                  method="GET">

                <div class="row align-items-end">
                    <div class="col-md-6">
                        <label for="kegiatan" class="form-label fw-semibold">
                            Pilih Kegiatan
                        </label>

                        <select name="kegiatan"
                                id="kegiatan"
                                class="form-select">

                            <option value="">-- Pilih Kegiatan --</option>

                            @foreach ($daftarKegiatan as $kegiatan)
                                <option value="{{ $kegiatan }}"
                                    {{ $kegiatanTerpilih == $kegiatan ? 'selected' : '' }}>
                                    {{ $kegiatan }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-6 mt-3 mt-md-0">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            Tampilkan Rekap
                        </button>

                        <a href="{{ route('laporan-spk.rekap-kegiatan') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>
                </div>

            </form>
        </div>
    </div>

    {{-- Hasil Rekap --}}
    @if ($kegiatanTerpilih)

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    Rekap Kegiatan: {{ $kegiatanTerpilih }}
                </h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th class="text-center" width="5%">No</th>
                                <th>Nama</th>
                                <th>Nomor SPK</th>
                                <th>Tanggal SPK</th>
                                <th class="text-end">Volume</th>
                                <th class="text-end">Harga Satuan</th>
                                <th>Satuan</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($laporanSpks as $index => $laporan)
                                <tr>
                                    <td class="text-center">
                                        {{ $index + 1 }}
                                    </td>

                                    <td>{{ $laporan->nama }}</td>

                                    <td>
                                        {{ $laporan->nomor_spk ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $laporan->tanggal_spk
                                            ? \Carbon\Carbon::parse($laporan->tanggal_spk)->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($laporan->volume, 2, ',', '.') }}
                                    </td>

                                    <td class="text-end">
                                        Rp {{ number_format($laporan->harga_satuan, 0, ',', '.') }}
                                    </td>

                                    <td>{{ $laporan->satuan }}</td>

                                    <td class="text-end">
                                        Rp {{ number_format(
                                            $laporan->volume * $laporan->harga_satuan,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Belum ada data untuk kegiatan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        @if ($laporanSpks->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="7" class="text-end">
                                        Total Keseluruhan
                                    </th>

                                    <th class="text-end">
                                        Rp {{ number_format(
                                            $totalKeseluruhan,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </th>
                                </tr>
                            </tfoot>
                        @endif

                    </table>
                </div>

                <div class="text-muted mt-2">
                    Jumlah data: {{ $laporanSpks->count() }} laporan
                </div>

            </div>
        </div>

    @else

        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-clipboard-data fs-1 text-muted"></i>

                <h5 class="mt-3">Belum Ada Kegiatan Dipilih</h5>

                <p class="text-muted mb-0">
                    Silakan pilih kegiatan terlebih dahulu untuk melihat rekap laporan SPK.
                </p>
            </div>
        </div>

    @endif

</div>
@endsection
