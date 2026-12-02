@extends('layouts.master')

@section('title', 'Data Laporan SPK')

@section('content')

<div class="container-fluid" id="bmaxDashboard">

    {{-- Header halaman --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div class="dashboard-heading">
            <h4 class="mb-1">Monitoring B-MAX BPS</h4>
            <p class="mb-0">
                Sistem Monitoring dan Pengendalian Batas Maksimal Biaya.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('master-petugas.index') }}"
                class="btn btn-success">
                    <i class="bi bi-people me-1"></i>
                    Upload Master Petugas
                </a>
            @endif
            @if(auth()->user()->role === 'petugas')
                <button type="button"
                        class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambahSPK">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Laporan B-MAX
                </button>
            @endif
        </div>

    </div>


    {{-- Tabel data --}}
    @php
        $batas = 3405000; // batas warna merah/hijau (khusus tab Per Nama)

        $tabs = [
            'nama' => [
                'label' => 'Per Nama',
                'icon' => 'bi-people',
                'heading' => 'Nama',
                'other' => 'kegiatan',
                'otherLabel' => 'Kegiatan',
            ],
            'kegiatan' => [
                'label' => 'Per Kegiatan',
                'icon' => 'bi-clipboard-data',
                'heading' => 'Kegiatan',
                'other' => 'nama',
                'otherLabel' => 'Nama / Kecamatan' ,
            ],
        ];
    @endphp

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

                <div>
                    <h5 class="list-heading mb-1">Daftar Laporan B-MAX BPS</h5>
                    <small class="text-muted">
                        Data laporan berdasarkan nama petugas dan kegiatan.
                    </small>
                </div>

                <span class="badge bg-primary total-data">
                    <i class="bi bi-database me-1"></i>
                    {{ $laporanSpks->count() }} Data
                </span>

            </div>
            {{-- Filter Bulan dan Tahun --}}
            <form action="{{ route('laporan-spk.index') }}" method="GET"
                class="row g-2 align-items-end mb-3 filter-panel">

                <div class="col-md-3">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select">
                        <option value="">Semua Bulan</option>

                        @foreach ([
                            'Januari', 'Februari', 'Maret', 'April',
                            'Mei', 'Juni', 'Juli', 'Agustus',
                            'September', 'Oktober', 'November', 'Desember'
                        ] as $bulan)
                            <option value="{{ $bulan }}"
                                {{ ($bulanTerpilih ?? '') == $bulan ? 'selected' : '' }}>
                                {{ $bulan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tahun</label>
                    <select name="tahun" class="form-select">
                        <option value="">Semua Tahun</option>

                        @for ($tahun = now()->year - 2; $tahun <= now()->year; $tahun++)
                            <option value="{{ $tahun }}"
                                {{ ($tahunTerpilih ?? '') == $tahun ? 'selected' : '' }}>
                                {{ $tahun }}
                            </option>
                        @endfor
                    </select>
                </div>


            <div class="col-md-auto d-flex flex-wrap gap-2">

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i>
                    Filter
                </button>

                <a href="{{ route('laporan-spk.index') }}"
                class="btn btn-secondary">
                    Kembali ke Bulan Ini
                </a>

                @if(in_array(auth()->user()->role, ['admin']))
                    @if(!empty($bulanTerpilih) && !empty($tahunTerpilih))
                        <a href="{{ route('laporan-spk.export-pdf', [
                            'bulan' => $bulanTerpilih,
                            'tahun' => $tahunTerpilih
                        ]) }}"
                        class="btn btn-danger">
                            <i class="bi bi-file-earmark-pdf me-1"></i>
                            Export PDF
                        </a>
                    @endif
                @endif

            </div>

            </form>

            {{-- Pilih jumlah data & search --}}
            <div class="row g-2 mb-3">
                <div class="col-sm-4 col-md-3">
                    <div class="input-group">
                        <span class="input-group-text">Tampilkan</span>
                        <select id="perPageSPK" class="form-select">
                            <option value="5" selected>5</option>
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-8 col-md-9">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text"
                            id="searchSPK"
                            class="form-control"
                            placeholder="Cari nama, kegiatan..."
                            autocomplete="off">
                    </div>
                </div>
            </div>

            {{-- Tab navigasi --}}
            <ul class="nav nav-tabs mb-3" role="tablist">
                @foreach($tabs as $field => $cfg)
                    <li class="nav-item" role="presentation">
                        <button type="button"
                                class="nav-link {{ $loop->first ? 'active' : '' }}"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-{{ $field }}"
                                role="tab">
                            <i class="bi {{ $cfg['icon'] }} me-1"></i>
                            {{ $cfg['label'] }}
                        </button>
                    </li>
                @endforeach
            </ul>

            <div class="tab-content">
            @foreach($tabs as $field => $cfg)
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                    id="tab-{{ $field }}" role="tabpanel">

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-light">
                                <tr class="text-center">
                                    <th width="5%">No</th>
                                    <th colspan="2">{{ $cfg['heading'] }}</th>
                                    <th>Total Volume</th>
                                    <th>Total Keseluruhan</th>
                                </tr>
                            </thead>

                            <tbody>
                            @php
                                $grouped = $field === 'nama'
                                    ? $laporanSpks->groupBy(function ($item) {

                                        $nama = mb_strtolower(trim($item->nama));
                                        $kecamatan = mb_strtolower(trim($item->kecamatan));

                                        return $nama . '|' . $kecamatan;

                                    })
                                    : $laporanSpks->groupBy(function ($item) {

                                        return mb_strtolower(trim($item->kegiatan));

                                    });
                                $no = 1;
                            @endphp

                            @forelse($grouped as $groupName => $items)
                                @php
                                    $key = 'grp-' . $field . '-' . $loop->index;
                                    $totalVolume = $items->sum('volume');
                                    $totalNilai  = $items->sum(fn ($i) => $i->volume * $i->harga_satuan);

                                    $warna = '';
                                    if ($field === 'nama') {
                                        $warna = $totalNilai > $batas ? 'text-danger' : 'text-success';
                                    }
                                @endphp

                                {{-- Baris ringkasan --}}
                                <tr class="row-ringkasan table-light" style="cursor:pointer"
                                    data-cari="{{ strtolower($groupName) }}"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#{{ $key }}">
                                    <td class="text-center">{{ $no++ }}</td>
                                    <td colspan="2">
                                        <i class="bi bi-chevron-right me-1"></i>
                                        @if($field === 'nama')
                                            @php
                                                $petugas = $items->first();
                                            @endphp

                                            <strong>{{ $petugas->nama }}</strong>
                                            <span class="text-muted">
                                                ({{ $petugas->kecamatan }})
                                            </span>
                                        @else
                                            <strong>{{ $items->first()->kegiatan }}</strong>
                                        @endif

                                        <span class="badge bg-secondary ms-1">
                                            {{ $items->count() }} data
                                        </span>
                                    </td>
                                    <td class="text-end">{{ number_format($totalVolume, 0, ',', '.') }}</td>
                                    <td class="text-end fw-semibold {{ $warna }}">
                                        Rp {{ number_format($totalNilai, 0, ',', '.') }}
                                    </td>
                                </tr>

                                {{-- Baris detail --}}
                                <tr class="row-detail collapse" id="{{ $key }}">
                                    <td></td>
                                    <td colspan="4" class="p-0">
                                        <div class="table-responsive">
                                        <table class="table table-sm table-bordered mb-0">
                                            <thead class="table-light text-center">
                                                <tr>
                                                    <th>{{ $cfg['otherLabel'] }}</th>
                                                    <th>Volume</th>
                                                    <th>Harga Satuan</th>
                                                    <th>Satuan</th>
                                                    <th>Total</th>
                                                    <th width="12%">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($items as $laporan)
                                                <tr class="item-detail">
                                                    <td>{{ $laporan->{$cfg['other']} }}</td>
                                                    <td class="text-end">{{ number_format($laporan->volume, 0, ',', '.') }}</td>
                                                    <td class="text-end">Rp {{ number_format($laporan->harga_satuan, 0, ',', '.') }}</td>
                                                    <td class="text-center">{{ $laporan->satuan }}</td>
                                                    <td class="text-end fw-semibold">
                                                        Rp {{ number_format($laporan->volume * $laporan->harga_satuan, 0, ',', '.') }}
                                                    </td>
                                                    <td>
                                                        <div class="d-flex justify-content-center gap-1">
                                                            <button type="button" class="btn btn-sm btn-warning"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#modalEditSPK{{ $laporan->id }}"
                                                                    title="Edit">
                                                                <i class="bi bi-pencil-square"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-danger"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#modalHapusSPK{{ $laporan->id }}"
                                                                    title="Hapus">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        Belum ada data Laporan SPK.
                                    </td>
                                </tr>
                            @endforelse

                                {{-- Pesan hasil search kosong --}}
                                <tr class="row-kosong d-none">
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        Data tidak ditemukan.
                                    </td>
                                </tr>
                            </tbody>

                        </table>
                    </div>

                    {{-- Info & halaman --}}
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2">
                        <small class="text-muted info-halaman"></small>
                        <nav>
                            <ul class="pagination pagination-sm mb-0 daftar-halaman"></ul>
                        </nav>
                    </div>

                </div>
            @endforeach
            </div>

        </div>
    </div>

</div>


{{-- ================= Modal Edit & Hapus  ================= --}}
@foreach($laporanSpks as $laporan)

    {{-- Modal Konfirmasi Hapus --}}
    <div class="modal fade" id="modalHapusSPK{{ $laporan->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 50px;"></i>
                    <h5 class="mt-3">Apakah Anda yakin?</h5>
                    <p class="text-muted mb-0">
                        Data laporan SPK atas nama
                        <strong>{{ $laporan->nama }}</strong>
                        untuk kegiatan
                        <strong>{{ $laporan->kegiatan }}</strong>
                        akan dihapus secara permanen.
                    </p>
                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>

                    <form action="{{ route('laporan-spk.destroy', $laporan->id) }}" method="POST">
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


    {{-- Modal Edit Laporan SPK --}}
    <div class="modal fade" id="modalEditSPK{{ $laporan->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable modal-edit-spk">
            <div class="modal-content border-0 shadow">

                <div class="modal-header bg-light">
                    <div>
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-pencil-square text-primary me-2"></i>
                            Edit Laporan SPK
                        </h5>
                        <small class="text-muted">
                            Perbarui informasi data laporan.
                        </small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('laporan-spk.update', $laporan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-body p-4">

                        {{-- Identitas Petugas --}}
                        <h6 class="fw-bold text-primary mb-3">
                            <i class="bi bi-person-badge me-2"></i>
                            Identitas Petugas
                        </h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Petugas</label>
                                <input type="text"
                                    name="nama"
                                    class="form-control"
                                    value="{{ $laporan->nama }}"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kecamatan</label>
                                <input type="text"
                                    name="kecamatan"
                                    class="form-control"
                                    value="{{ $laporan->kecamatan }}"
                                    required>
                            </div>
                        </div>

                        <hr class="my-3">

                        {{-- Informasi Pekerjaan --}}
                        <h6 class="fw-bold text-primary mb-3">
                            <i class="bi bi-clipboard-data me-2"></i>
                            Informasi Pekerjaan
                        </h6>

                        <div class="mb-3">
                            <label class="form-label">Kegiatan</label>
                            <input type="text"
                                name="kegiatan"
                                class="form-control"
                                value="{{ $laporan->kegiatan }}"
                                required>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Volume</label>
                                <input type="number"
                                    name="volume"
                                    class="form-control"
                                    value="{{ $laporan->volume }}"
                                    min="0"
                                    step="1"
                                    required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Harga Satuan</label>
                                <input type="text"
                                    name="harga_satuan"
                                    class="form-control format-rupiah"
                                    value="{{ number_format($laporan->harga_satuan, 0, ',', '.') }}"
                                    placeholder="Contoh: 100.000"
                                    required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Satuan</label>
                                <select name="satuan" class="form-select" required>
                                    <option value="">Pilih Satuan</option>
                                    <option value="Ruta"
                                        {{ $laporan->satuan == 'Ruta' ? 'selected' : '' }}>
                                        Ruta
                                    </option>
                                    <option value="Dokumen"
                                        {{ $laporan->satuan == 'Dokumen' ? 'selected' : '' }}>
                                        Dokumen
                                    </option>
                                </select>
                            </div>
                        </div>

                        <hr class="my-3">

                        {{-- Periode Laporan --}}
                        <h6 class="fw-bold text-primary mb-3">
                            <i class="bi bi-calendar-event me-2"></i>
                            Periode Laporan
                        </h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Bulan</label>
                                <select name="bulan" class="form-select" required>
                                    @foreach([
                                        'Januari', 'Februari', 'Maret',
                                        'April', 'Mei', 'Juni',
                                        'Juli', 'Agustus', 'September',
                                        'Oktober', 'November', 'Desember'
                                    ] as $bulan)
                                        <option value="{{ $bulan }}"
                                            {{ $laporan->bulan == $bulan ? 'selected' : '' }}>
                                            {{ $bulan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tahun</label>
                                <select name="tahun" class="form-select" required>
                                    @for(
                                        $tahun = min(now()->year - 2, $laporan->tahun);
                                        $tahun <= max(now()->year + 5, $laporan->tahun);
                                        $tahun++
                                    )
                                        <option value="{{ $tahun }}"
                                            {{ $laporan->tahun == $tahun ? 'selected' : '' }}>
                                            {{ $tahun }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="alert alert-info border-0 small mb-0">
                            <i class="bi bi-info-circle me-1"></i>
                            Total penggunaan biaya akan diperiksa kembali berdasarkan
                            nama petugas, kecamatan, bulan, dan tahun.
                            Batas maksimal adalah <strong>Rp3.405.000</strong>.
                        </div>

                    </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endforeach


{{-- ================= Modal Tambah Laporan B-MAX ================= --}}
<div class="modal fade" id="modalTambahSPK" tabindex="-1"
     aria-labelledby="modalTambahSPKLabel" aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">

            {{-- HEADER --}}
            <div class="modal-header">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-white text-primary px-2 py-1">
                            B-MAX BPS
                        </span>
                        <span class="small text-white-50">
                            BPS Maximum Monitoring Sistem
                        </span>
                    </div>

                    <h5 class="modal-title fw-bold" id="modalTambahSPKLabel">
                        Tambah Laporan
                    </h5>

                    <small class="text-muted">
                        Unggah dan periksa laporan sebelum disimpan ke sistem.
                    </small>
                </div>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">

                {{-- PETUNJUK --}}
                <div class="info-guide mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-info-circle-fill text-primary fs-5"></i>
                        <div class="fw-bold text-primary">
                            Petunjuk Pengisian Laporan
                        </div>
                    </div>

                    <ol class="guide-list small ps-3 mb-3">
                        <li>
                            Unduh template Excel, kemudian isi sesuai kolom yang tersedia.
                        </li>
                        <li>
                            Unggah file Excel dan tentukan bulan serta tahun laporan.
                        </li>
                        <li>
                            Klik <strong>Periksa File Excel</strong> untuk memvalidasi data.
                        </li>
                        <li>
                            Pastikan seluruh data berstatus <span class="text-success fw-bold">Valid</span>.
                        </li>
                        <li>
                            Klik <strong>Simpan Data</strong> jika seluruh data sudah memenuhi ketentuan.
                        </li>
                    </ol>

                    <button class="btn btn-sm btn-outline-primary"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#aturanPemeriksaanSPK"
                            aria-expanded="false"
                            aria-controls="aturanPemeriksaanSPK">
                        <i class="bi bi-list-check me-1"></i>
                        Lihat Aturan Pemeriksaan
                        <i class="bi bi-chevron-down ms-1"></i>
                    </button>

                    <div class="collapse mt-3" id="aturanPemeriksaanSPK">
                        <div class="bg-white rounded-3 p-3 small">
                            <div class="fw-bold mb-2 text-dark">
                                <i class="bi bi-exclamation-circle text-danger me-1"></i>
                                Data akan ditolak jika:
                            </div>

                            <ul class="ps-3 mb-3">
                                <li>
                                    Nama dan kecamatan tidak sesuai dengan Master Petugas.
                                    Perbedaan huruf besar/kecil dan spasi berlebih tidak masalah,
                                    tetapi ejaan harus sama.
                                </li>
                                <li>
                                    Volume bukan bilangan bulat lebih dari 0 atau harga satuan
                                    kosong dan bukan angka.
                                </li>
                                <li>
                                    Nama, kecamatan, kegiatan, atau satuan tidak diisi.
                                </li>
                                <li>
                                    Data yang persis sama sudah tersimpan pada periode yang dipilih.
                                </li>
                                <li>
                                    Total biaya seorang petugas dalam satu bulan melebihi
                                    <strong>Rp3.405.000</strong>, termasuk data yang sudah tersimpan.
                                </li>
                            </ul>

                            <div class="fw-bold mb-2 text-dark">
                                <i class="bi bi-lightbulb text-warning me-1"></i>
                                Hal yang perlu diperhatikan:
                            </div>

                            <ul class="ps-3 mb-0">
                                <li>Bulan dan tahun berlaku untuk seluruh baris dalam file Excel.</li>
                                <li>Jika satu baris tidak valid, seluruh data tidak dapat disimpan.</li>
                                <li>Jika file atau periode diganti, lakukan pemeriksaan ulang.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- LANGKAH 1: TEMPLATE --}}
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="section-title">
                            <span class="step-number">1</span>
                            Download Template Excel
                        </div>

                        <p class="text-muted small mb-3 ms-1">
                            Gunakan template resmi agar format data sesuai dengan sistem.
                        </p>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-file-earmark-excel-fill text-success fs-2"></i>
                                <div>
                                    <div class="fw-semibold">Template Laporan B-MAX</div>
                                    <small class="text-muted">
                                        Kolom: nama, kecamatan, kegiatan, volume, harga_satuan, satuan
                                    </small>
                                </div>
                            </div>

                            <a href="{{ route('laporan-spk.download-template') }}"
                               class="btn btn-success">
                                <i class="bi bi-download me-1"></i>
                                Download Template
                            </a>
                        </div>
                    </div>
                </div>

                {{-- LANGKAH 2: UPLOAD DAN PERIODE --}}
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="section-title">
                            <span class="step-number">2</span>
                            Upload File dan Tentukan Periode
                        </div>

                        <p class="text-muted small mb-3 ms-1">
                            Pilih file Excel yang telah diisi, kemudian tentukan periode laporan.
                        </p>

                        <div class="mb-3">
                            <label for="fileExcelSPK" class="form-label fw-semibold">
                                <i class="bi bi-file-earmark-arrow-up me-1 text-primary"></i>
                                Pilih File Excel
                            </label>

                            <input type="file"
                                   id="fileExcelSPK"
                                   class="form-control"
                                   accept=".xlsx,.xls,.csv">

                            <small class="text-muted">
                                Format yang didukung: XLSX, XLS, dan CSV.
                            </small>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="bulanSPK" class="form-label fw-semibold">
                                    <i class="bi bi-calendar-month me-1 text-primary"></i>
                                    Bulan Laporan
                                </label>

                                <select id="bulanSPK" class="form-select">
                                    @foreach([
                                        'Januari', 'Februari', 'Maret',
                                        'April', 'Mei', 'Juni',
                                        'Juli', 'Agustus', 'September',
                                        'Oktober', 'November', 'Desember'
                                    ] as $bulan)
                                        <option value="{{ $bulan }}"
                                            {{ $bulan === now()->locale('id')->translatedFormat('F') ? 'selected' : '' }}>
                                            {{ $bulan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="tahunSPK" class="form-label fw-semibold">
                                    <i class="bi bi-calendar-event me-1 text-primary"></i>
                                    Tahun Laporan
                                </label>

                                <select id="tahunSPK" class="form-select">
                                    @for($tahun = now()->year - 2; $tahun <= now()->year; $tahun++)
                                        <option value="{{ $tahun }}"
                                            {{ $tahun == now()->year ? 'selected' : '' }}>
                                            {{ $tahun }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-4">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Periode diterapkan ke seluruh data Excel.
                            </small>

                            <button type="button"
                                    class="btn btn-primary px-4"
                                    id="btnPreviewSPK">
                                <i class="bi bi-search me-1"></i>
                                Periksa File Excel
                            </button>
                        </div>
                    </div>
                </div>

                {{-- LANGKAH 3: REVIEW DATA --}}
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="section-title">
                            <span class="step-number">3</span>
                            Review Data Laporan
                        </div>

                        <p class="text-muted small mb-3 ms-1">
                            Periksa hasil pembacaan Excel dan pastikan tidak ada data yang bermasalah.
                        </p>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm align-middle">
                                <thead class="text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Kecamatan</th>
                                        <th>Kegiatan</th>
                                        <th>Volume</th>
                                        <th>Harga Satuan</th>
                                        <th>Satuan</th>
                                        <th>Bulan</th>
                                        <th>Tahun</th>
                                        <th>Total</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>

                                <tbody id="bodyReviewSPK">
                                    <tr>
                                        <td colspan="11"
                                            class="text-center text-muted py-4">
                                            <i class="bi bi-file-earmark-spreadsheet fs-3 d-block mb-2"></i>
                                            Belum ada data. Silakan periksa file Excel terlebih dahulu.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- LANGKAH 4: RINGKASAN --}}
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="section-title">
                            <span class="step-number">4</span>
                            Ringkasan Total per Petugas
                        </div>

                        <p class="text-muted small mb-3 ms-1">
                            Ringkasan total biaya setiap petugas pada periode yang dipilih.
                        </p>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm align-middle">
                                <thead class="text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Kecamatan</th>
                                        <th>Total Keseluruhan</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>

                                <tbody id="bodyRingkasanSPK">
                                    <tr>
                                        <td colspan="5"
                                            class="text-center text-muted py-4">
                                            <i class="bi bi-calculator fs-3 d-block mb-2"></i>
                                            Ringkasan akan muncul setelah file Excel diperiksa.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex flex-wrap gap-3 mt-3 small">
                            <div>
                                <span class="badge bg-success me-1">Valid</span>
                                Data memenuhi ketentuan.
                            </div>
                            <div>
                                <span class="badge bg-danger me-1">Tidak Valid</span>
                                Data perlu diperbaiki.
                            </div>
                            <div>
                                <span class="badge bg-warning text-dark me-1">Batas Biaya</span>
                                Total biaya melewati Rp3.405.000.
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="modal-footer">
                <button type="button"
                        class="btn btn-light border"
                        data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>
                    Batal
                </button>

                <button type="button"
                        class="btn btn-primary px-4"
                        id="btnSimpanReviewSPK"
                        disabled>
                    <i class="bi bi-save me-1"></i>
                    Simpan Data
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    window.laporanSpkConfig = {
        previewUrl: "{{ route('laporan-spk.preview') }}",
        storeUrl: "{{ route('laporan-spk.store-excel') }}"
    };
</script>
@push('scripts')
<script>
    window.validasiSPKGagal = {{ $errors->any() && !session('editSPKGagal') ? 'true' : 'false' }};

    window.editSPKGagal = @json(session('editSPKGagal'));

    window.batasSPK = {{ $batas }};
    window.totalPerNama = @json(
        $laporanSpks
            ->groupBy(fn ($l) => mb_strtolower(trim($l->nama)))
            ->map(fn ($g) => $g->sum(fn ($i) => $i->volume * $i->harga_satuan))
    );
</script>
@endpush

@endsection