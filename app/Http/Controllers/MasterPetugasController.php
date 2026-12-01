<?php

namespace App\Http\Controllers;

use App\Imports\MasterPetugasImport;
use App\Models\MasterPetugas;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class MasterPetugasController extends Controller
{
     // Menampilkan data master petugas
    public function index()
    {
        $masterPetugas = MasterPetugas::orderBy('nama')->get();

        return view('admin.master_petugas.index', compact('masterPetugas'));
    }

    // Upload Excel master petugas
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:102400',
        ]);

        Excel::import(
            new MasterPetugasImport,
            $request->file('file')
        );

        return redirect()
            ->route('master-petugas.index')
            ->with('success', 'Data master petugas berhasil diimpor.');
    }


    // Hapus data master petugas
    public function destroy(MasterPetugas $masterPetugas)
    {
        $nama = $masterPetugas->nama;

        $masterPetugas->delete();

        return redirect()
            ->route('master-petugas.index')
            ->with('success', "Data master {$nama} berhasil dihapus.");
    }

    // Hapus seluruh data master petugas
    public function destroyAll(Request $request)
    {
        if ($request->konfirmasi !== 'HAPUS') {
            return redirect()
                ->route('master-petugas.index')
                ->with('error', 'Penghapusan dibatalkan. Ketik HAPUS dengan huruf besar untuk mengonfirmasi.');
        }

        $jumlah = MasterPetugas::count();

        MasterPetugas::query()->delete();

        return redirect()
            ->route('master-petugas.index')
            ->with('success', "{$jumlah} data master petugas berhasil dihapus.");
    }

}
