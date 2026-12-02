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
        $validator = \Illuminate\Support\Facades\Validator::make(
            $request->all(),
            [
                'file' => 'required|file|mimes:xlsx,xls,csv|max:102400',
            ],
            [
                'file.required' => 'Silakan pilih file Excel terlebih dahulu.',
                'file.file' => 'File yang diunggah tidak valid.',
                'file.mimes' => 'Format file harus XLSX, XLS, atau CSV.',
                'file.max' => 'Ukuran file terlalu besar. Maksimal 100 MB.',
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->route('master-petugas.index')
                ->with('error', $validator->errors()->first('file'));
        }

        try {
            Excel::import(
                new MasterPetugasImport,
                $request->file('file')
            );

            return redirect()
                ->route('master-petugas.index')
                ->with('success', 'Data master petugas berhasil diimpor.');

        } catch (\Throwable $e) {

            return redirect()
                ->route('master-petugas.index')
                ->with('error', 'Gagal mengimpor data: ' . $e->getMessage());
        }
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
