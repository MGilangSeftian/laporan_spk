
@extends('layouts.master')

@section('title', 'Rekap SPK Berdasarkan Nama')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Rekap SPK Berdasarkan Nama</h4>
            <p class="text-muted mb-0">
                Rekap data laporan SPK berdasarkan Nama.
            </p>
        </div>

        <a href="{{ route('laporan-spk.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Filter Nama --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('laporan-spk.rekap-nama') }}"
                  method="GET">

                <div class="row align-items-end">

                    <div class="col-md-5 mb-3 mb-md-0">
                        <label class="form-label fw-semibold">
                            Pilih Nama Petugas
                        </label>

                        <select name="nama" class="form-select">
                            <option value="">-- Pilih Nama --</option>

                            @foreach($daftarNama as $nama)
                                <option value="{{ $nama }}"
                                    {{ $namaTerpilih == $nama ? 'selected' : '' }}>
                                    {{ $nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            Tampilkan Rekap
                        </button>

                        <a href="{{ route('laporan-spk.rekap-nama') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- Hasil Rekap --}}
    @if($namaTerpilih)

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-1">
                            Rekap Kegiatan: {{ $namaTerpilih }}
                        </h5>

                        <small class="text-muted">
                            Rincian kegiatan berdasarkan nama petugas.
                        </small>
                    </div>

                    <span class="badge bg-primary">
                        {{ $laporanSpks->count() }} Kegiatan
                    </span>
                </div>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">
                            <tr class="text-center">
                                <th width="5%">No</th>
                                <th>Kegiatan</th>
                                <th>Volume</th>
                                <th>Harga Satuan</th>
                                <th>Satuan</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($laporanSpks as $index => $laporan)

                                <tr>
                                    <td class="text-center">
                                        {{ $index + 1 }}
                                    </td>

                                    <td>
                                        {{ $laporan->kegiatan }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($laporan->volume, 0, ',', '.') }}
                                    </td>

                                    <td class="text-end">
                                        Rp {{ number_format($laporan->harga_satuan, 0, ',', '.') }}
                                    </td>

                                    <td class="text-center">
                                        {{ $laporan->satuan }}
                                    </td>

                                    <td class="text-end fw-semibold">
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
                                    <td colspan="6"
                                        class="text-center text-muted py-4">
                                        Belum ada kegiatan untuk nama ini.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>


                        @if ($laporanSpks->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="5" class="text-end">
                                        Total Keseluruhan
                                    </th>

                                    <th class="text-end {{ $melebihiBatas ? 'text-danger fw-bold' : 'text-success fw-bold' }}">
                                        Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}
                                    </th>
                                </tr>
                            </tfoot>
                        @endif

                    </table>


                    @if ($laporanSpks->isNotEmpty())
                        <div class="alert {{ $melebihiBatas ? 'alert-danger' : 'alert-success' }} mt-3 mb-0">
                            @if ($melebihiBatas)
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <strong>Melebihi Batas!</strong>
                                Total pekerjaan petugas telah melebihi batas
                                Rp {{ number_format($batasMaksimal, 0, ',', '.') }}.
                                Kelebihan:
                                <strong>
                                    Rp {{ number_format($totalKeseluruhan - $batasMaksimal, 0, ',', '.') }}
                                </strong>.
                            @else
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <strong>Belum Melebihi Batas.</strong>
                                Total pekerjaan masih dalam batas
                                Rp {{ number_format($batasMaksimal, 0, ',', '.') }}.
                                Sisa batas:
                                <strong>
                                    Rp {{ number_format($batasMaksimal - $totalKeseluruhan, 0, ',', '.') }}
                                </strong>.
                            @endif
                        </div>
                    @endif

                </div>

            </div>
        </div>

    @else

        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-person-lines-fill fs-1 text-secondary"></i>

                <h5 class="fw-semibold mt-3">
                    Belum Ada Nama yang Dipilih
                </h5>

                <p class="text-muted mb-0">
                    Silakan pilih nama petugas terlebih dahulu untuk melihat rekap kegiatan.
                </p>
            </div>
        </div>

    @endif

</div>

@endsection
