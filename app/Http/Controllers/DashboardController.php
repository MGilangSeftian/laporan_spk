<?php

namespace App\Http\Controllers;

use App\Models\LaporanSpk;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin(Request $request)
    {
        $batas = 3405000;

        // Filter bulan dan tahun
        $bulanTerpilih = $request->bulan
            ?? now()->locale('id')->translatedFormat('F');

        $tahunTerpilih = $request->tahun ?? now()->year;

        // Ambil laporan sesuai periode
        $laporan = LaporanSpk::query()
            ->where('bulan', $bulanTerpilih)
            ->where('tahun', $tahunTerpilih)
            ->get();

        // Rekap per nama dan kecamatan
        $perNama = $laporan->groupBy(function ($item) {
            $nama = mb_strtolower(trim($item->nama));
            $kecamatan = mb_strtolower(trim($item->kecamatan));

            return $nama . '|' . $kecamatan;
        })->map(function ($group) {
            return [
                'nama' => $group->first()->nama,
                'kecamatan' => $group->first()->kecamatan,
                'jumlah' => $group->count(),
                'total' => $group->sum(
                    fn ($item) => $item->volume * $item->harga_satuan
                ),
            ];
        })->sortByDesc('total');

        // Rekap per kegiatan, tidak dibedakan berdasarkan kecamatan
        $perKegiatan = $laporan->groupBy(function ($item) {
            $kegiatan = str_replace("\xc2\xa0", ' ', (string) $item->kegiatan);
            $kegiatan = preg_replace('/\s+/u', ' ', trim($kegiatan));

            return mb_strtolower($kegiatan);
        })->map(function ($group) {
            return [
                'kegiatan' => $group->first()->kegiatan,
                'jumlah' => $group->count(),
                'volume' => $group->sum('volume'),
                'total' => $group->sum(
                    fn ($item) => $item->volume * $item->harga_satuan
                ),
            ];
        })->sortByDesc('total');

        return view('admin.dashboard', [
            'batas' => $batas,

            // Ringkasan
            'totalPengguna' => User::count(),
            'totalPetugas' => User::where('role', 'petugas')->count(),
            'totalLaporan' => $laporan->count(),

            'totalNilai' => $laporan->sum(
                fn ($item) => $item->volume * $item->harga_satuan
            ),

            'melebihiBatas' => $perNama
                ->filter(fn ($item) => $item['total'] > $batas)
                ->count(),

            // Data grafik dan tabel
            'topNama' => $perNama->take(5),
            'topKegiatan' => $perKegiatan->take(5),
            'laporanTerbaru' => $laporan->sortByDesc('created_at')->take(5),

            // Filter periode
            'bulanTerpilih' => $bulanTerpilih,
            'tahunTerpilih' => $tahunTerpilih,
        ]);
    }


public function petugas(Request $request)
{
    $batas = 3405000;

    // Daftar nama bulan
    $daftarBulan = [
        'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    ];

    // Default bulan dan tahun saat ini
    $bulanSekarang = now()->locale('id')->translatedFormat('F');
    $tahunSekarang = now()->year;

    $bulanTerpilih = $request->input('bulan', $bulanSekarang);
    $tahunTerpilih = $request->input('tahun', $tahunSekarang);

    // Ambil data hanya berdasarkan bulan dan tahun terpilih
    $laporan = LaporanSpk::where('bulan', $bulanTerpilih)
        ->where('tahun', $tahunTerpilih)
        ->get();

    // Kelompokkan berdasarkan nama dan kecamatan
    $perNama = $laporan->groupBy(function ($item) {
        return mb_strtolower(trim($item->nama))
            . '|'
            . mb_strtolower(trim($item->kecamatan));
    })->map(function ($group) {
        return [
            'nama' => $group->first()->nama,
            'kecamatan' => $group->first()->kecamatan,
            'jumlah' => $group->count(),
            'total' => $group->sum(function ($item) {
                return $item->volume * $item->harga_satuan;
            }),
        ];
    })->sortByDesc('total');

    return view('petugas.dashboard', [
        'batas' => $batas,
        'totalLaporan' => $laporan->count(),

        'totalNilai' => $laporan->sum(function ($item) {
            return $item->volume * $item->harga_satuan;
        }),

        'melebihiBatas' => $perNama->filter(function ($row) use ($batas) {
            return $row['total'] > $batas;
        })->count(),

        'topNama' => $perNama->take(5),

        'laporanTerbaru' => $laporan
            ->sortByDesc('created_at')
            ->take(5),

        'bulanTerpilih' => $bulanTerpilih,
        'tahunTerpilih' => $tahunTerpilih,
        'daftarBulan' => $daftarBulan,
    ]);
}

}
