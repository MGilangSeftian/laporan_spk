<?php

namespace App\Imports;

use App\Models\MasterPetugas;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;

class MasterPetugasImport implements ToCollection
{
    public function collection(Collection $rows):void
    {
        DB::beginTransaction();

        try {
            // Menyimpan data nama dan kecamatan yang sudah diproses
            $dataDiproses = [];

            // Lewati baris pertama karena merupakan header Excel
            foreach ($rows->skip(1) as $row) {

                $nama = trim((string) ($row[0] ?? ''));
                $kecamatan = trim((string) ($row[1] ?? ''));

                // Lewati jika nama atau kecamatan kosong
                if ($nama === '' || $kecamatan === '') {
                    continue;
                }

                // Normalisasi agar perbedaan huruf besar/kecil tidak dianggap berbeda
                $namaNormal = mb_strtolower($nama);
                $kecamatanNormal = mb_strtolower($kecamatan);

                $kunci = $namaNormal . '|' . $kecamatanNormal;

                // Lewati jika data yang sama sudah diproses dari file Excel
                if (isset($dataDiproses[$kunci])) {
                    continue;
                }

                $dataDiproses[$kunci] = true;

                // Lewati jika nama dan kecamatan sudah ada di database
                $sudahAda = MasterPetugas::whereRaw(
                    'LOWER(TRIM(nama)) = ?',
                    [$namaNormal]
                )->whereRaw(
                    'LOWER(TRIM(kecamatan)) = ?',
                    [$kecamatanNormal]
                )->exists();

                if ($sudahAda) {
                    continue;
                }

                // Simpan hanya data yang belum ada
                MasterPetugas::create([
                    'nama' => $nama,
                    'kecamatan' => $kecamatan,
                ]);
            }

            DB::commit();

        } catch (\Throwable $e) {
            DB::rollBack();

            throw $e;
        }
    }
}
