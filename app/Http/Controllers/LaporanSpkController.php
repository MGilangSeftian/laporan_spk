<?php

namespace App\Http\Controllers;

use App\Exports\LaporanSpkTemplateExport;
use App\Imports\LaporanSpkPreviewImport;
use App\Models\LaporanSpk;
use App\Models\MasterPetugas;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class LaporanSpkController extends Controller
{
    // Menampilkan seluruh data laporan SPK
    public function index(Request $request)
    {
        // Default menggunakan bulan dan tahun sekarang
        $bulanTerpilih = $request->bulan ?? now()->locale('id')->translatedFormat('F');
        $tahunTerpilih = $request->tahun ?? now()->year;

        $query = LaporanSpk::query();

        // Filter bulan
        if ($bulanTerpilih) {
            $query->where('bulan', $bulanTerpilih);
        }

        // Filter tahun
        if ($tahunTerpilih) {
            $query->where('tahun', $tahunTerpilih);
        }

        $laporanSpks = $query->latest()->get();

        return view('admin.laporan_spk.index', compact(
            'laporanSpks',
            'bulanTerpilih',
            'tahunTerpilih'
        ));
    }

    // Menampilkan halaman tambah data
    public function create()
    {
        return view('admin.laporan_spk.create');
    }

    // Menyimpan data laporan SPK
    public function store(Request $request)
    {
        $request->merge([
            'harga_satuan' => str_replace('.', '', $request->harga_satuan),
        ]);
        $validated = $request->validate([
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
            'nama' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'kegiatan' => ['required', 'string', 'max:255'],
            'volume' => ['required', 'integer', 'min:0'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:100'],
            'bulan' => ['required', 'string'],
            'tahun' => ['required', 'integer'],
        ], [
            'nama.required' => 'Nama petugas wajib diisi.',
            'kecamatan.required' => 'Kecamatan wajib diisi.',
            'kegiatan.required' => 'Kegiatan wajib diisi.',
            'volume.required' => 'Volume wajib diisi.',
            'volume.integer' => 'Volume harus berupa bilangan bulat.',
            'harga_satuan.required' => 'Harga satuan wajib diisi.',
            'harga_satuan.numeric' => 'Harga satuan harus berupa angka.',
            'satuan.required' => 'Satuan wajib dipilih.',
            'bulan.required' => 'Bulan wajib dipilih.',
            'tahun.required' => 'Tahun wajib dipilih.',
        ]);

        $laporanSpk->update($validated);

        return redirect()->route('laporan-spk.index', [
            'bulan' => $laporanSpk->bulan,
            'tahun' => $laporanSpk->tahun,
        ])->with('success', 'Data laporan SPK berhasil diperbarui.');
    }

    // Menghapus data laporan SPK
    public function destroy(LaporanSpk $laporanSpk)
    {
        $laporanSpk->delete();

        return redirect()->route('laporan-spk.index')
            ->with('success', 'Data laporan SPK berhasil dihapus.');
    }

    // Download Template Excel Laporan SPK
    public function downloadTemplate()
    {
        return Excel::download(
            new LaporanSpkTemplateExport,
            'Template_Laporan_SPK.xlsx'
        );
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:102400',
            'bulan' => 'required|string|in:Januari,Februari,Maret,April,Mei,Juni,Juli,Agustus,September,Oktober,November,Desember',
            'tahun' => 'required|integer|min:2020|max:2100',
        ]);

        try {
            $bulan = $request->bulan;
            $tahun = $request->tahun;
            $batas = 3405000;

            $normalisasi = function ($value) {
                $value = trim((string) $value);
                $value = preg_replace('/\s+/u', ' ', $value);

                return mb_strtolower($value, 'UTF-8');
            };

            // Identitas unik satu laporan
            $buatKunci = function ($nama, $kecamatan, $kegiatan, $volume, $harga, $satuan, $bulan, $tahun) use ($normalisasi) {
                return implode('|', [
                    $normalisasi($nama),
                    $normalisasi($kecamatan),
                    $normalisasi($kegiatan),
                    number_format((float) $volume, 6, '.', ''),
                    number_format((float) $harga, 6, '.', ''),
                    $normalisasi($satuan),
                    $normalisasi($bulan),
                    $normalisasi($tahun),
                ]);
            };

            $data = Excel::toArray(
                new LaporanSpkPreviewImport,
                $request->file('file')
            );

            $rows = $data[0] ?? [];

            if (empty($rows)) {
                throw new \Exception('File Excel tidak memiliki data.');
            }

            $headerWajib = [
                'nama',
                'kecamatan',
                'kegiatan',
                'volume',
                'harga_satuan',
                'satuan',
            ];

            $headerExcel = array_map(
                fn ($value) => $normalisasi(
                    str_replace("\xEF\xBB\xBF", '', (string) $value)
                ),
                array_slice($rows[0], 0, 6)
            );

            if ($headerExcel !== $headerWajib) {
                throw new \Exception('Format kolom Excel tidak sesuai template.');
            }

            // Membaca data Excel
            $dataExcel = [];

            foreach (array_slice($rows, 1) as $row) {
                $row = array_pad(array_slice($row, 0, 6), 6, null);

                if (count(array_filter($row, fn ($value) =>
                    trim((string) $value) !== ''
                )) === 0) {
                    continue;
                }

                $dataExcel[] = $row;
            }

            if (empty($dataExcel)) {
                throw new \Exception('Tidak ditemukan data pada file Excel.');
            }

            // Mengambil master petugas
            $daftarMaster = [];

            foreach (MasterPetugas::all() as $petugas) {
                $key = $normalisasi($petugas->nama) . '|' .
                    $normalisasi($petugas->kecamatan);

                $daftarMaster[$key] = true;
            }

            // Mengambil laporan lama dari database
            $laporanLama = LaporanSpk::all();

            $daftarLaporanLama = [];
            $totalLama = [];

            foreach ($laporanLama as $laporan) {
                $keyLaporan = $buatKunci(
                    $laporan->nama,
                    $laporan->kecamatan,
                    $laporan->kegiatan,
                    $laporan->volume,
                    $laporan->harga_satuan,
                    $laporan->satuan,
                    $laporan->bulan,
                    $laporan->tahun
                );

                $daftarLaporanLama[$keyLaporan] = true;

                $keyPetugas = implode('|', [
                    $normalisasi($laporan->nama),
                    $normalisasi($laporan->kecamatan),
                    $normalisasi($laporan->bulan),
                    $normalisasi($laporan->tahun),
                ]);

                $totalLama[$keyPetugas] = ($totalLama[$keyPetugas] ?? 0)
                    + ((float) $laporan->volume * (float) $laporan->harga_satuan);
            }

            // Menghitung hanya laporan baru
            $totalUpload = [];
            $statusBaris = [];
            $dataBaruDalamFile = [];

            foreach ($dataExcel as $index => $row) {
                $nama = trim((string) $row[0]);
                $kecamatan = trim((string) $row[1]);
                $kegiatan = trim((string) $row[2]);
                $volume = (float) $row[3];
                $harga = (float) $row[4];
                $satuan = trim((string) $row[5]);

                $keyLaporan = $buatKunci(
                    $nama, $kecamatan, $kegiatan,
                    $volume, $harga, $satuan, $bulan, $tahun
                );

                $keyPetugas = implode('|', [
                    $normalisasi($nama),
                    $normalisasi($kecamatan),
                    $normalisasi($bulan),
                    $normalisasi($tahun),
                ]);

                $keyMaster = $normalisasi($nama) . '|' .
                            $normalisasi($kecamatan);

                if (!isset($daftarMaster[$keyMaster])) {
                    $status = 'Nama dan kecamatan tidak terdaftar';
                } elseif (isset($daftarLaporanLama[$keyLaporan])) {
                    $status = 'Sudah ada - dilewati';
                } elseif (isset($dataBaruDalamFile[$keyLaporan])) {
                    $status = 'Duplikat dalam file - dilewati';
                } else {
                    $status = 'Baru';

                    $dataBaruDalamFile[$keyLaporan] = true;

                    $totalUpload[$keyPetugas] =
                        ($totalUpload[$keyPetugas] ?? 0) +
                        ($volume * $harga);
                }

                $statusBaris[$index] = [
                    'status' => $status,
                    'key_petugas' => $keyPetugas,
                ];
            }

            // Ringkasan per petugas
            $ringkasan = [];

            foreach ($dataExcel as $index => $row) {
                $nama = trim((string) $row[0]);
                $kecamatan = trim((string) $row[1]);
                $keyPetugas = $statusBaris[$index]['key_petugas'];

                if (isset($ringkasan[$keyPetugas])) {
                    continue;
                }

                $keyMaster = $normalisasi($nama) . '|' .
                            $normalisasi($kecamatan);

                $totalDatabase = $totalLama[$keyPetugas] ?? 0;
                $totalBaru = $totalUpload[$keyPetugas] ?? 0;
                $totalKeseluruhan = $totalDatabase + $totalBaru;

                if (!isset($daftarMaster[$keyMaster])) {
                    $keterangan = 'Nama dan kecamatan tidak terdaftar';
                } elseif ($totalKeseluruhan > $batas) {
                    $keterangan = 'Melebihi batas Rp3.405.000';
                } else {
                    $keterangan = 'Valid';
                }

                $ringkasan[$keyPetugas] = [
                    'nama' => $nama,
                    'kecamatan' => $kecamatan,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'total_database' => $totalDatabase,
                    'total_upload' => $totalBaru,
                    'total_keseluruhan' => $totalKeseluruhan,
                    'keterangan' => $keterangan,
                ];
            }

            // Hasil review setiap baris
            $hasilReview = [];

            foreach ($dataExcel as $index => $row) {
                $keyPetugas = $statusBaris[$index]['key_petugas'];
                $status = $statusBaris[$index]['status'];

                // Hanya data baru yang terkena validasi batas tambahan
                if ($status === 'Baru') {
                    $status = $ringkasan[$keyPetugas]['keterangan'];
                }

                $row[] = $bulan;
                $row[] = $tahun;
                $row[] = (float) $row[3] * (float) $row[4];
                $row[] = $status;

                $hasilReview[] = $row;
            }

            return response()->json([
                'success' => true,
                'message' => 'Data Excel berhasil diperiksa.',
                'data' => $hasilReview,
                'ringkasan' => array_values($ringkasan),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membaca file Excel: ' . $e->getMessage(),
            ], 422);
        }
    }
    public function storeExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:102400',
            'bulan' => 'required|string|in:Januari,Februari,Maret,April,Mei,Juni,Juli,Agustus,September,Oktober,November,Desember',
            'tahun' => 'required|integer|min:2020|max:2100',
        ]);

        $normalisasi = function ($value) {
            $value = trim((string) $value);
            $value = preg_replace('/\s+/u', ' ', $value);

            return mb_strtolower($value, 'UTF-8');
        };

        $buatKunci = function ($nama, $kecamatan, $kegiatan, $volume, $harga, $satuan, $bulan, $tahun) use ($normalisasi) {
            return implode('|', [
                $normalisasi($nama),
                $normalisasi($kecamatan),
                $normalisasi($kegiatan),
                number_format((float) $volume, 6, '.', ''),
                number_format((float) $harga, 6, '.', ''),
                $normalisasi($satuan),
                $normalisasi($bulan),
                $normalisasi($tahun),
            ]);
        };

        $batas = 3405000;
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        try {
            $data = Excel::toArray(
                new LaporanSpkPreviewImport,
                $request->file('file')
            );

            $rows = $data[0] ?? [];

            if (empty($rows)) {
                throw new \Exception('File Excel tidak memiliki data.');
            }

            // Memeriksa header
            $headerWajib = [
                'nama',
                'kecamatan',
                'kegiatan',
                'volume',
                'harga_satuan',
                'satuan',
            ];

            $headerExcel = array_map(
                fn ($value) => $normalisasi(
                    str_replace("\xEF\xBB\xBF", '', (string) $value)
                ),
                array_slice($rows[0], 0, 6)
            );

            if ($headerExcel !== $headerWajib) {
                throw new \Exception('Format kolom Excel tidak sesuai template.');
            }

            // Membaca data Excel
            $dataExcel = [];

            foreach (array_slice($rows, 1) as $row) {
                $row = array_pad(array_slice($row, 0, 6), 6, null);

                if (count(array_filter($row, fn ($value) =>
                    trim((string) $value) !== ''
                )) === 0) {
                    continue;
                }

                $nama = trim((string) $row[0]);
                $kecamatan = trim((string) $row[1]);
                $kegiatan = trim((string) $row[2]);
                $volume = $row[3];
                $harga = $row[4];
                $satuan = trim((string) $row[5]);

                if (
                    $nama === '' ||
                    $kecamatan === '' ||
                    $kegiatan === '' ||
                    $satuan === '' ||
                    !is_numeric($volume) ||
                    !is_numeric($harga) ||
                    (float) $volume <= 0 ||
                    (float) $harga < 0
                ) {
                    throw new \Exception(
                        'Terdapat data yang tidak lengkap atau tidak valid.'
                    );
                }

                $dataExcel[] = [
                    'nama' => $nama,
                    'kecamatan' => $kecamatan,
                    'kegiatan' => $kegiatan,
                    'volume' => (float) $volume,
                    'harga_satuan' => (float) $harga,
                    'satuan' => $satuan,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                ];
            }

            if (empty($dataExcel)) {
                throw new \Exception('Tidak ada data pada file Excel.');
            }

            DB::beginTransaction();

            // Memeriksa master petugas
            $daftarMaster = [];

            foreach (MasterPetugas::all() as $petugas) {
                $key = $normalisasi($petugas->nama) . '|' .
                    $normalisasi($petugas->kecamatan);

                $daftarMaster[$key] = true;
            }

            // Mengambil seluruh laporan lama
            $laporanLama = LaporanSpk::all();

            $daftarLaporanLama = [];
            $totalLama = [];

            foreach ($laporanLama as $laporan) {
                $keyLaporan = $buatKunci(
                    $laporan->nama,
                    $laporan->kecamatan,
                    $laporan->kegiatan,
                    $laporan->volume,
                    $laporan->harga_satuan,
                    $laporan->satuan,
                    $laporan->bulan,
                    $laporan->tahun
                );

                $daftarLaporanLama[$keyLaporan] = true;

                $keyPetugas = implode('|', [
                    $normalisasi($laporan->nama),
                    $normalisasi($laporan->kecamatan),
                    $normalisasi($laporan->bulan),
                    $normalisasi($laporan->tahun),
                ]);

                $totalLama[$keyPetugas] = ($totalLama[$keyPetugas] ?? 0)
                    + (
                        (float) $laporan->volume *
                        (float) $laporan->harga_satuan
                    );
            }

            // Memilih hanya data baru
            $dataBaru = [];
            $dataDalamFile = [];
            $totalUpload = [];

            foreach ($dataExcel as $item) {
                $keyMaster = $normalisasi($item['nama']) . '|' .
                            $normalisasi($item['kecamatan']);

                if (!isset($daftarMaster[$keyMaster])) {
                    throw new \Exception(
                        "Petugas {$item['nama']} dengan kecamatan {$item['kecamatan']} tidak terdaftar."
                    );
                }

                $keyLaporan = $buatKunci(
                    $item['nama'],
                    $item['kecamatan'],
                    $item['kegiatan'],
                    $item['volume'],
                    $item['harga_satuan'],
                    $item['satuan'],
                    $item['bulan'],
                    $item['tahun']
                );

                // Lewati jika sudah ada di database
                if (isset($daftarLaporanLama[$keyLaporan])) {
                    continue;
                }

                // Lewati jika duplikat dalam file yang sama
                if (isset($dataDalamFile[$keyLaporan])) {
                    continue;
                }

                $dataDalamFile[$keyLaporan] = true;
                $dataBaru[] = $item;

                $keyPetugas = implode('|', [
                    $normalisasi($item['nama']),
                    $normalisasi($item['kecamatan']),
                    $normalisasi($item['bulan']),
                    $normalisasi($item['tahun']),
                ]);

                $totalUpload[$keyPetugas] =
                    ($totalUpload[$keyPetugas] ?? 0) +
                    (
                        $item['volume'] *
                        $item['harga_satuan']
                    );
            }

            // Periksa batas biaya hanya dari tambahan data baru
            foreach ($totalUpload as $key => $total) {
                $totalKeseluruhan = ($totalLama[$key] ?? 0) + $total;

                if ($totalKeseluruhan > $batas) {
                    throw new \Exception(
                        'Total biaya petugas per bulan melebihi batas Rp3.405.000.'
                    );
                }
            }

            // Jika tidak ada data baru, tidak perlu menyimpan ulang
            if (empty($dataBaru)) {
                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Semua data sudah ada. Tidak ada data baru yang diimpor.',
                ]);
            }

            // Simpan hanya data baru
            foreach ($dataBaru as $item) {
                LaporanSpk::create($item);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($dataBaru) . ' data baru berhasil disimpan. Data yang sudah ada dilewati.',
            ]);

        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }


    // Export Semua Data Laporan SPK ke PDF
    public function exportPdf(Request $request)
    {
        // Validasi bulan dan tahun
        $request->validate([
            'bulan' => 'required|in:Januari,Februari,Maret,April,Mei,Juni,Juli,Agustus,September,Oktober,November,Desember',
            'tahun' => 'required|integer|min:2020|max:2100',
        ]);

        // Ambil data berdasarkan bulan dan tahun yang dipilih
        $laporan = LaporanSpk::where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->orderBy('nama')
            ->orderBy('kegiatan')
            ->get();

        // Hitung total biaya pada periode tersebut
        $totalNilai = $laporan->sum(function ($item) {
            return $item->volume * $item->harga_satuan;
        });

        // Buat PDF
        $pdf = Pdf::loadView('admin.laporan_spk.pdf', [
            'laporan' => $laporan,
            'totalNilai' => $totalNilai,
            'tanggalCetak' => now()->locale('id')->translatedFormat('d F Y'),
            'periode' => $request->bulan . ' ' . $request->tahun,
        ]);

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download(
            'Laporan_BMAX_' . $request->bulan . '_' . $request->tahun . '.pdf'
        );
    }


}
