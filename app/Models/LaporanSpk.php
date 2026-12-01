<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanSpk extends Model
{
    protected $table = 'laporan_spks';

    protected $fillable = [
        'nama',
        'kecamatan',
        'kegiatan',
        'volume',
        'harga_satuan',
        'satuan',
        'bulan',
        'tahun',
    ];
}
