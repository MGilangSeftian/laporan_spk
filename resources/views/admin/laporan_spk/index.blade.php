@extends('layouts.master')

@section('title', 'Data Laporan SPK')

@section('content')

<div class="container-fluid">

    {{-- Header halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Laporan SPK</h4>
            <p class="text-muted mb-0">
                Kelola data laporan Surat Perintah Kerja.
            </p>
        </div>
        <div class="d-flex gap-2">
            <button type="button"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambahSPK">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Laporan SPK
            </button>
        </div>
    </div>


{{-- Tabel data --}}
@php
    $batas = 3400000; // batas warna merah/hijau (khusus tab Per Nama)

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
            'otherLabel' => 'Nama',
        ],
    ];
@endphp

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">Daftar Laporan SPK</h5>

            <span class="badge bg-primary">
                Total: {{ $laporanSpks->count() }} Data
            </span>
        </div>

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
                           placeholder="Cari nama, kegiatan, atau nomor SPK..."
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
                            $grouped = $laporanSpks->groupBy($field);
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
                                    <strong>{{ $groupName }}</strong>
                                    <span class="badge bg-secondary ms-1">{{ $items->count() }} data</span>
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
                                    <table class="table table-sm table-bordered mb-0">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th>Nomor SPK</th>
                                                <th>Tanggal</th>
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
                                                <td>{{ $laporan->nomor_spk ?? '-' }}</td>
                                                <td class="text-center">
                                                    {{ $laporan->tanggal_spk
                                                        ? \Carbon\Carbon::parse($laporan->tanggal_spk)->format('d-m-Y')
                                                        : '-' }}
                                                </td>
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


{{-- ================= Modal Edit & Hapus (di luar tabel) ================= --}}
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
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold">Edit Laporan SPK</h5>
                        <small class="text-muted">Perbarui informasi laporan SPK.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('laporan-spk.update', $laporan->id) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="modal-body">

                        <h6 class="text-primary fw-bold mb-3">Informasi SPK</h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor SPK</label>
                                <input type="text"
                                       name="nomor_spk"
                                       class="form-control"
                                       value="{{ $laporan->nomor_spk }}"
                                       placeholder="Masukkan nomor SPK">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal SPK</label>
                                <input type="date"
                                       name="tanggal_spk"
                                       class="form-control"
                                       value="{{ $laporan->tanggal_spk }}">
                            </div>
                        </div>

                        <hr>

                        <h6 class="text-primary fw-bold mb-3">Data Pekerjaan</h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Nama <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="nama"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       value="{{ old('nama', $laporan->nama) }}"
                                       required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Kegiatan <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="kegiatan"
                                       class="form-control @error('kegiatan') is-invalid @enderror"
                                       value="{{ old('kegiatan', $laporan->kegiatan) }}"
                                       required>
                                @error('kegiatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">
                                    Volume <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                       name="volume"
                                       class="form-control @error('volume') is-invalid @enderror"
                                       value="{{ old('volume', $laporan->volume) }}"
                                       min="0"
                                       step="1"
                                       required>
                                @error('volume')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">
                                    Harga Satuan <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="harga_satuan"
                                       class="form-control format-rupiah @error('harga_satuan') is-invalid @enderror"
                                       value="{{ number_format($laporan->harga_satuan, 0, ',', '.') }}"
                                       placeholder="Contoh: 100.000"
                                       required>
                                @error('harga_satuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">
                                    Satuan <span class="text-danger">*</span>
                                </label>
                                <select name="satuan"
                                        class="form-select @error('satuan') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Satuan --</option>
                                    <option value="Ruta"
                                        {{ old('satuan', $laporan->satuan) == 'Ruta' ? 'selected' : '' }}>
                                        Ruta
                                    </option>
                                    <option value="Dokumen"
                                        {{ old('satuan', $laporan->satuan) == 'Dokumen' ? 'selected' : '' }}>
                                        Dokumen
                                    </option>
                                </select>
                                @error('satuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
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


{{-- ================= Modal Tambah Laporan SPK ================= --}}
<div class="modal fade" id="modalTambahSPK" tabindex="-1"
     aria-labelledby="modalTambahSPKLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="modalTambahSPKLabel">
                        Tambah Laporan SPK
                    </h5>
                    <small class="text-muted">
                        Silakan isi informasi laporan SPK berikut.
                    </small>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('laporan-spk.store') }}" method="POST" novalidate>
                @csrf

                <div class="modal-body">

                    <h6 class="text-primary fw-bold mb-3">Informasi SPK</h6>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor SPK</label>
                            <input type="text" name="nomor_spk"
                                   class="form-control"
                                   value="{{ old('nomor_spk') }}"
                                   placeholder="Masukkan nomor SPK">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal SPK</label>
                            <input type="date" name="tanggal_spk"
                                   class="form-control"
                                   value="{{ old('tanggal_spk') }}">
                        </div>
                    </div>

                    <hr>

                    <h6 class="text-primary fw-bold mb-3">Data Pekerjaan</h6>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Nama <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama') }}"
                                   placeholder="Masukkan nama"
                                   required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Kegiatan <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="kegiatan"
                                   class="form-control @error('kegiatan') is-invalid @enderror"
                                   value="{{ old('kegiatan') }}"
                                   placeholder="Masukkan kegiatan"
                                   required>
                            @error('kegiatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                Volume <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   name="volume"
                                   class="form-control @error('volume') is-invalid @enderror"
                                   value="{{ old('volume') }}"
                                   min="0"
                                   step="1"
                                   placeholder="Contoh: 10"
                                   required>
                            @error('volume')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                Harga Satuan <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="harga_satuan"
                                   class="form-control format-rupiah @error('harga_satuan') is-invalid @enderror"
                                   value="{{ old('harga_satuan') !== null ? number_format((float) str_replace('.', '', old('harga_satuan')), 0, ',', '.') : '' }}"
                                   placeholder="Contoh: 100.000"
                                   required>
                            @error('harga_satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                Satuan <span class="text-danger">*</span>
                            </label>
                            <select name="satuan"
                                    class="form-select @error('satuan') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Satuan --</option>
                                <option value="Ruta" {{ old('satuan') == 'Ruta' ? 'selected' : '' }}>Ruta</option>
                                <option value="Dokumen" {{ old('satuan') == 'Dokumen' ? 'selected' : '' }}>Dokumen</option>
                            </select>
                            @error('satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Data
                    </button>
                </div>

            </form>

            {{-- Konfirmasi jika total nama melebihi batas --}}
            <div id="konfirmasiBatasSPK"
                 class="position-absolute top-0 start-0 w-100 h-100 align-items-center justify-content-center p-3"
                 style="display: none; background: rgba(0, 0, 0, .5); z-index: 5;">
                <div class="bg-white rounded shadow p-4 text-center" style="max-width: 440px;">
                    <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 48px;"></i>
                    <h5 class="fw-bold mt-2">Total melebihi batas</h5>
                    <p class="text-muted mb-3">
                        <strong id="konfNama"></strong> sudah memiliki total
                        <strong id="konfSekarang"></strong>.
                        Jika data ini disimpan, totalnya menjadi
                        <strong class="text-danger" id="konfBaru"></strong>,
                        melebihi batas <strong id="konfBatas"></strong>.
                        <br>Tetap simpan data ini?
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-secondary" id="konfBatal">Batal</button>
                        <button type="button" class="btn btn-warning" id="konfYa">Ya, Simpan</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script> window.validasiSPKGagal = {{ $errors->any() ? 'true' : 'false' }};</script>

<script>
    window.batasSPK = {{ $batas }};
    window.totalPerNama = @json(
        $laporanSpks
            ->groupBy(fn ($l) => mb_strtolower(trim($l->nama)))
            ->map(fn ($g) => $g->sum(fn ($i) => $i->volume * $i->harga_satuan))
    );
</script>

@endsection