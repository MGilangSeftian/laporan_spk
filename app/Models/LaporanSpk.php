<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanSpk extends Model
{
    protected $table = 'laporan_spks';

    protected $fillable = [
        'nomor_spk',
        'tanggal_spk',
        'nama',
        'kegiatan',
        'volume',
        'harga_satuan',
        'satuan',
    ];
}
