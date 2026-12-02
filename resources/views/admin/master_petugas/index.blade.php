@extends('layouts.master')

@section('title', 'Master Petugas')

@section('content')

<div class="container-fluid" id="masterPetugasPage">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div class="page-heading">
            <h4 class="mb-1">Master Petugas</h4>
            <p class="mb-0">
                Kelola data referensi nama dan kecamatan petugas B-MAX BPS.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <span class="badge bg-primary-subtle text-primary-emphasis stat-badge">
                <i class="bi bi-people-fill"></i>
                {{ $masterPetugas->count() }} Petugas
            </span>

            <span class="badge bg-success-subtle text-success-emphasis stat-badge">
                <i class="bi bi-geo-alt-fill"></i>
                {{ $masterPetugas->pluck('kecamatan')->unique()->count() }} Kecamatan
            </span>
        </div>

    </div>

    {{-- Upload Excel --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white">
            <h6 class="mb-0">
                <i class="bi bi-file-earmark-excel-fill text-success me-2"></i>
                Upload Master Petugas
            </h6>
        </div>

        <div class="card-body">

            <div class="upload-area">

                <div class="row g-3 align-items-center">

                    <div class="col-lg-5">
                        <div class="d-flex align-items-center gap-3">
                            <div class="upload-icon">
                                <i class="bi bi-file-earmark-spreadsheet"></i>
                            </div>

                            <div>
                                <div class="fw-bold">Import Data Petugas</div>
                                <small class="text-muted">
                                    Unggah file Excel.
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <form action="{{ route('master-petugas.import') }}"
                            method="POST"
                            enctype="multipart/form-data"
                            id="formImportMaster">
                            @csrf

                            <label class="form-label">Pilih File Excel</label>

                            <div class="input-group">
                                <input type="file"
                                    name="file"
                                    id="fileMaster"
                                    class="form-control @error('file') is-invalid @enderror"
                                    accept=".xlsx,.xls,.csv">

                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-upload me-1"></i> Upload Data
                                </button>
                            </div>

                            @error('file')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted d-block mt-2">
                                <i class="bi bi-info-circle me-1"></i>
                                Format XLSX, XLS, atau CSV. Maksimal 100 MB.
                            </small>
                        </form>
                    </div>

                </div>

            </div>

        </div>
    </div>

    {{-- Tabel Master Petugas --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-1">
                    <i class="bi bi-people-fill text-primary me-2"></i>
                    Daftar Master Petugas
                </h6>
                <small class="text-muted">
                    Data nama dan kecamatan yang terdaftar dalam sistem.
                </small>
            </div>
        </div>
        <div class="card-body">

            {{-- Pilih jumlah data , search & Hapus all--}}
            <div class="row g-2 mb-3 align-items-center table-toolbar">

                {{-- Jumlah data --}}
                <div class="col-sm-3 col-md-2">
                    <div class="input-group">
                        <span class="input-group-text">Tampilkan</span>
                        <select id="perPageMaster" class="form-select">
                            <option value="5" selected>5</option>
                            <option value="10">10</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

                {{-- Search --}}
                <div class="col-sm-6 col-md-7">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                            id="searchMaster"
                            class="form-control"
                            placeholder="Cari nama atau kecamatan..."
                            autocomplete="off">
                    </div>
                </div>

                {{-- Hapus semua --}}
                <div class="col-sm-3 col-md-3">
                    @if($masterPetugas->count() > 0)
                        <button type="button"
                                class="btn btn-danger w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#modalHapusSemuaMaster">
                            <i class="bi bi-trash me-1"></i>
                            Hapus Semua
                        </button>
                    @endif
                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0" id="tabelMaster">

                    <thead class="table-light">
                        <tr>
                            <th width="70" class="text-center">No.</th>
                            <th>Nama</th>
                            <th>Kecamatan</th>
                            <th width="90" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($masterPetugas as $index => $petugas)

                            @php
                                $jumlahLaporanPetugas = $jumlahLaporan[
                                    mb_strtolower($petugas->nama) . '|' . mb_strtolower($petugas->kecamatan)
                                ] ?? 0;
                            @endphp

                            <tr class="baris-master"
                                data-cari="{{ strtolower($petugas->nama . ' ' . $petugas->kecamatan) }}">
                                <td class="text-center no-master">
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    {{ $petugas->nama }}
                                </td>

                                <td>
                                    {{ $petugas->kecamatan }}
                                </td>

                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-sm btn-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalHapusMaster"
                                            data-url="{{ route('master-petugas.destroy', $petugas->id) }}"
                                            data-nama="{{ $petugas->nama }}"
                                            data-kecamatan="{{ $petugas->kecamatan }}"
                                            data-laporan="{{ $jumlahLaporanPetugas }}"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4"
                                    class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada data master petugas.
                                </td>
                            </tr>

                        @endforelse

                        {{-- Pesan hasil search kosong --}}
                        <tr id="kosongMaster" class="d-none">
                            <td colspan="4"
                                class="text-center text-muted py-4">
                                <i class="bi bi-search fs-3 d-block mb-2"></i>
                                Data tidak ditemukan.
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            {{-- Info & halaman --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <small class="text-muted" id="infoMaster"></small>
                <nav>
                    <ul class="pagination pagination-sm mb-0" id="daftarHalamanMaster"></ul>
                </nav>
            </div>

        </div>
    </div>

</div>


{{-- Modal Konfirmasi Hapus (dipakai bersama oleh semua baris) --}}
<div class="modal fade" id="modalHapusMaster" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 50px;"></i>
                <h5 class="mt-3">Apakah Anda yakin?</h5>

                <p class="text-muted mb-0">
                    Data master <strong id="hapusNama"></strong>
                    (kecamatan <strong id="hapusKecamatan"></strong>)
                    akan dihapus secara permanen.
                </p>

                <div id="hapusPeringatan" class="alert alert-warning small text-start mt-3 mb-0 d-none">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Petugas ini memiliki <strong id="hapusJumlah"></strong> laporan B-MAX.
                    Laporan tersebut <strong>tidak ikut terhapus</strong>, tetapi petugas
                    tidak bisa dipilih lagi untuk laporan baru.
                </div>
            </div>

            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>

                <form id="formHapusMaster" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>
                        Ya, Hapus
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
{{-- Modal Konfirmasi Hapus Semua Master Petugas --}}
<div class="modal fade" id="modalHapusSemuaMaster" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold text-danger">
                    Konfirmasi Hapus Semua Data
                </h5>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('master-petugas.destroyAll') }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-body text-center">

                    <i class="bi bi-exclamation-triangle-fill text-danger"
                       style="font-size: 50px;"></i>

                    <h5 class="mt-3">Apakah Anda yakin?</h5>

                    <p class="text-muted">
                        Seluruh <strong>{{ $masterPetugas->count() }} data Master Petugas</strong>
                        akan dihapus secara permanen.
                    </p>

                    <label class="form-label fw-semibold">
                        Ketik <span class="text-danger">HAPUS</span> untuk melanjutkan
                    </label>

                    <input type="text"
                           name="konfirmasi"
                           id="konfirmasiHapusSemua"
                           class="form-control text-center"
                           placeholder="Ketik HAPUS"
                           autocomplete="off"
                           required>
                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-danger"
                            id="btnHapusSemua"
                            disabled>
                        <i class="bi bi-trash me-1"></i>
                        Hapus Semua Data
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- Notifikasi SweetAlert2 --}}
@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                confirmButtonColor: '#198754'
            });
        });
    </script>
@endif

@if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'error',
                title: 'Upload Gagal!',
                text: @json(session('error')),
                confirmButtonColor: '#dc3545'
            });
        });
    </script>
@endif
@endsection