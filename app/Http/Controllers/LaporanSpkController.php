<?php

namespace App\Http\Controllers;

use App\Models\LaporanSpk;
use Illuminate\Http\Request;

class LaporanSpkController extends Controller
{
    // Menampilkan seluruh data laporan SPK
    public function index()
    {
        $laporanSpks = LaporanSpk::latest()->get();

        return view('admin.laporan_spk.index', compact('laporanSpks'));
    }

    // Menampilkan halaman tambah data
    public function create()
    {
        return view('admin.laporan_spk.create');
    }

    // Menyimpan data laporan SPK
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_spk' => ['nullable', 'string', 'max:255'],
            'tanggal_spk' => ['nullable', 'date'],
            'nama' => ['required', 'string', 'max:255'],
            'kegiatan' => ['required', 'string', 'max:255'],
            'volume' => ['required', 'integer', 'min:0'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:100'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'kegiatan.required' => 'Kegiatan wajib diisi.',
            'volume.required' => 'Volume wajib diisi.',
            'volume.integer' => 'Volume harus berupa bilangan bulat.',
            'harga_satuan.required' => 'Harga satuan wajib diisi.',
            'harga_satuan.numeric' => 'Harga satuan harus berupa angka.',
            'satuan.required' => 'Satuan wajib dipilih.',
        ]);

        LaporanSpk::create($validated);

        return redirect()->route('laporan-spk.index')
            ->with('success', 'Data laporan SPK berhasil ditambahkan.');
    }


    // Menampilkan halaman edit data
    public function edit(LaporanSpk $laporanSpk)
    {
        return view('admin.laporan_spk.edit', compact('laporanSpk'));
    }

    // Memperbarui data laporan SPK
    public function update(Request $request, LaporanSpk $laporanSpk)
    {
        $request->merge([
            'harga_satuan' => str_replace('.', '', $request->harga_satuan),
        ]);
        $validated = $request->validate([
            'nomor_spk' => ['nullable', 'string', 'max:255'],
            'tanggal_spk' => ['nullable', 'date'],
            'nama' => ['required', 'string', 'max:255'],
            'kegiatan' => ['required', 'string', 'max:255'],
            'volume' => ['required', 'integer', 'min:0'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:100'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'kegiatan.required' => 'Kegiatan wajib diisi.',
            'volume.required' => 'Volume wajib diisi.',
            'volume.integer' => 'Volume harus berupa bilangan bulat.',
            'harga_satuan.required' => 'Harga satuan wajib diisi.',
            'harga_satuan.numeric' => 'Harga satuan harus berupa angka.',
            'satuan.required' => 'Satuan wajib dipilih.',
        ]);

        $laporanSpk->update($validated);

        return redirect()->route('laporan-spk.index')
            ->with('success', 'Data laporan SPK berhasil diperbarui.');
    }

    // Menghapus data laporan SPK
    public function destroy(LaporanSpk $laporanSpk)
    {
        $laporanSpk->delete();

        return redirect()->route('laporan-spk.index')
            ->with('success', 'Data laporan SPK berhasil dihapus.');
    }

    // REKAP BY NAMA
    public function rekapNama(Request $request)
    {
        $daftarNama = LaporanSpk::select('nama')
            ->distinct()
            ->orderBy('nama')
            ->pluck('nama');

        $namaTerpilih = $request->nama;

        $laporanSpks = collect();

        if ($namaTerpilih) {
            $laporanSpks = LaporanSpk::where('nama', $namaTerpilih)
                ->orderBy('kegiatan')
                ->get();
        }

        $totalKeseluruhan = $laporanSpks->sum(function ($laporan) {
            return $laporan->volume * $laporan->harga_satuan;
        });

        // Batas maksimal nilai pekerjaan petugas
        $batasMaksimal = 3400000;

        // Menentukan apakah total sudah melebihi batas
        $melebihiBatas = $totalKeseluruhan > $batasMaksimal;

        return view('admin.laporan_spk.rekap_nama', compact(
            'daftarNama',
            'namaTerpilih',
            'laporanSpks',
            'totalKeseluruhan',
            'batasMaksimal',
            'melebihiBatas'
        ));
    }


    // Rekap Laporan SPK berdasarkan Kegiatan
    public function rekapKegiatan(Request $request)
    {
        // Mengambil daftar kegiatan yang tersedia
        $daftarKegiatan = LaporanSpk::select('kegiatan')
            ->distinct()
            ->orderBy('kegiatan')
            ->pluck('kegiatan');

        // Mengambil kegiatan yang dipilih
        $kegiatanTerpilih = $request->kegiatan;

        // Menyiapkan data laporan
        $laporanSpks = collect();

        // Jika kegiatan dipilih, tampilkan data berdasarkan kegiatan tersebut
        if ($kegiatanTerpilih) {
            $laporanSpks = LaporanSpk::where('kegiatan', $kegiatanTerpilih)
                ->orderBy('nama')
                ->get();
        }

        // Menghitung total keseluruhan
        $totalKeseluruhan = $laporanSpks->sum(function ($laporan) {
            return $laporan->volume * $laporan->harga_satuan;
        });

        return view('admin.laporan_spk.rekap_kegiatan', compact(
            'daftarKegiatan',
            'kegiatanTerpilih',
            'laporanSpks',
            'totalKeseluruhan'
        ));
    }

}
