<?php

namespace App\Http\Controllers;

use App\Models\LaporanSpk;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
     public function admin()
    {
        $batas = 3405000; // samakan dengan $batas di index.blade.php

        $laporan = LaporanSpk::all();

        // Rekap total per nama (diurutkan dari terbesar)
        $perNama = $laporan->groupBy('nama')->map(fn ($g) => [
            'jumlah' => $g->count(),
            'total'  => $g->sum(fn ($i) => $i->volume * $i->harga_satuan),
        ])->sortByDesc('total');

        // Rekap total per kegiatan (diurutkan dari terbesar)
        $perKegiatan = $laporan->groupBy('kegiatan')->map(fn ($g) => [
            'jumlah' => $g->count(),
            'volume' => $g->sum('volume'),
            'total'  => $g->sum(fn ($i) => $i->volume * $i->harga_satuan),
        ])->sortByDesc('total');

        return view('admin.dashboard', [
            'batas'          => $batas,
            'totalPengguna'  => User::count(),
            'totalLaporan'   => $laporan->count(),
            'totalNilai'     => $laporan->sum(fn ($i) => $i->volume * $i->harga_satuan),
            'melebihiBatas'  => $perNama->filter(fn ($n) => $n['total'] > $batas)->count(),
            'topNama'        => $perNama->take(5),
            'topKegiatan'    => $perKegiatan->take(5),
            'laporanTerbaru' => LaporanSpk::latest()->take(5)->get(),
        ]);
    }

        public function petugas()
    {
        $batas = 3405000; 
        $laporan = LaporanSpk::all();

        // Rekap total per nama (diurutkan dari terbesar)
        $perNama = $laporan->groupBy('nama')->map(fn ($g) => [
            'jumlah' => $g->count(),
            'total'  => $g->sum(fn ($i) => $i->volume * $i->harga_satuan),
        ])->sortByDesc('total');

        return view('petugas.dashboard', [
            'batas'          => $batas,
            'totalLaporan'   => $laporan->count(),
            'totalNilai'     => $laporan->sum(fn ($i) => $i->volume * $i->harga_satuan),
            'melebihiBatas'  => $perNama->filter(fn ($n) => $n['total'] > $batas)->count(),
            'topNama'        => $perNama->take(5),
            'laporanTerbaru' => LaporanSpk::latest()->take(5)->get(),
        ]);
    }
}
